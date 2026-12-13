import argparse
import ftplib
import shlex
import subprocess
import sys
from pathlib import Path

import paramiko

from credentials import get_credential, require_credential

ROOT = Path(__file__).resolve().parents[1]


def parse_args() -> argparse.Namespace:
    parser = argparse.ArgumentParser(description="Deploy a Nero Network page template safely.")
    parser.add_argument("--slug", required=True)
    parser.add_argument("--title", required=True)
    parser.add_argument("--description", required=True)
    parser.add_argument("--local-path", required=True)
    parser.add_argument(
        "--preview-image",
        default="",
        help="Optional featured image for blog hub card",
    )
    return parser.parse_args()


args = parse_args()

HOST = require_credential("FTP_HOST")
USER = require_credential("FTP_USER")
PASS = require_credential("FTP_PASSWORD")
SSH_HOST = get_credential("SSH_HOST", HOST)
SSH_PORT = int(get_credential("SSH_PORT", "22") or "22")
SSH_USER = require_credential("SSH_USER")
SSH_PASSWORD = require_credential("SSH_PASSWORD")
REMOTE_SITE_ROOT = require_credential("REMOTE_SITE_ROOT")
REMOTE_WP_THEMES = get_credential("REMOTE_WP_THEMES", "wp-content/themes")
WP_CLI_BIN = get_credential("WP_CLI_BIN", "wp")
PHP_BIN = get_credential("PHP_BIN", "")
WP_THEME_SLUG = require_credential("WP_THEME_SLUG")

SLUG = args.slug
TITLE = args.title
DESCRIPTION = args.description
LOCAL_PATH = Path(args.local_path)
REMOTE_PATH = f"/{REMOTE_WP_THEMES.strip('/')}/{WP_THEME_SLUG}/page-{SLUG}.php"

if not LOCAL_PATH.exists():
    print(f"Local template not found: {LOCAL_PATH}")
    sys.exit(1)

print(f"Uploading via SFTP to {WP_THEME_SLUG}...")
PERF_SNIPPET = ROOT / "shared" / "snippets" / "longread-page-performance.php"
REMOTE_INC = f"/{REMOTE_WP_THEMES.strip('/')}/{WP_THEME_SLUG}/inc/longread-page-performance.php"
try:
    ssh_up = paramiko.SSHClient()
    ssh_up.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh_up.connect(SSH_HOST, port=SSH_PORT, username=SSH_USER, password=SSH_PASSWORD)
    sftp = ssh_up.open_sftp()
    if PERF_SNIPPET.is_file():
        inc_dir = f"/{REMOTE_WP_THEMES.strip('/')}/{WP_THEME_SLUG}/inc"
        try:
            sftp.stat(inc_dir)
        except FileNotFoundError:
            stdin, stdout, stderr = ssh_up.exec_command(f"mkdir -p {shlex.quote(inc_dir)}")
            stdout.channel.recv_exit_status()
        sftp.put(str(PERF_SNIPPET), REMOTE_INC)
    sftp.put(str(LOCAL_PATH), REMOTE_PATH)
    sftp.close()
    ssh_up.close()
    print("SFTP Upload successful.")
except Exception as e:
    print(f"SFTP Error: {e}")
    sys.exit(1)

print("Creating/Updating page via WP-CLI over SSH...")
try:
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(SSH_HOST, port=SSH_PORT, username=SSH_USER, password=SSH_PASSWORD)

    wp_cli = shlex.quote(WP_CLI_BIN)
    if PHP_BIN:
        wp_cli = f"{shlex.quote(PHP_BIN)} -d memory_limit=256M {wp_cli}"
    else:
        wp_cli = f"php -d memory_limit=256M {wp_cli}"
    WP_CMD = f"cd {shlex.quote(REMOTE_SITE_ROOT)} && {wp_cli} --skip-plugins --skip-themes"

    PARENT_ID = get_credential("WP_BLOG_PARENT_ID", "0")
    quoted_parent = shlex.quote(str(PARENT_ID))
    quoted_title = shlex.quote(TITLE)
    quoted_slug = shlex.quote(SLUG)
    quoted_excerpt = shlex.quote(DESCRIPTION)
    quoted_template = shlex.quote(f"page-{SLUG}.php")

    check_cmd = (
        f"{WP_CMD} post list --post_type=page --post_status=any "
        f"--post_parent={quoted_parent} --name={quoted_slug} --format=ids"
    )
    stdin, stdout, stderr = ssh.exec_command(check_cmd)

    existing_ids = [
        pid.strip()
        for pid in stdout.read().decode("utf-8", errors="ignore").split()
        if pid.strip().isdigit()
    ]
    existing_id = existing_ids[0] if len(existing_ids) == 1 else ""

    if existing_id:
        print(f"Page exists (ID: {existing_id}). Updating...")
        cmd = (
            f"{WP_CMD} post update {existing_id} "
            f"--post_title={quoted_title} "
            f"--post_excerpt={quoted_excerpt} "
            f"--page_template={quoted_template} "
            f"--post_parent={quoted_parent} "
            f"--post_status=publish"
        )
    else:
        print("Page does not exist. Creating...")
        cmd = (
            f"{WP_CMD} post create --post_type=page "
            f"--post_title={quoted_title} "
            f"--post_name={quoted_slug} "
            f"--post_excerpt={quoted_excerpt} "
            f"--post_parent={quoted_parent} "
            f"--post_status=publish "
            f"--page_template={quoted_template}"
        )

    stdin, stdout, stderr = ssh.exec_command(cmd)

    out = stdout.read().decode("utf-8", errors="ignore")
    err = stderr.read().decode("utf-8", errors="ignore")
    print("STDOUT:\n", out)
    print("STDERR:\n", err)

    preview = Path(args.preview_image) if args.preview_image else ROOT / "shared" / "blog-preview-assets" / f"{SLUG}.png"
    if preview.is_file():
        sync = ROOT / "scripts" / "sync-blog-hub-preview.py"
        print("Syncing blog hub preview...")
        result = subprocess.run(
            [
                sys.executable,
                str(sync),
                "--slug",
                SLUG,
                "--title",
                TITLE,
                "--description",
                DESCRIPTION,
                "--preview-image",
                str(preview),
                "--skip-brand",
            ],
            cwd=str(ROOT),
        )
        if result.returncode != 0:
            print("Blog hub preview sync failed.")
            sys.exit(1)

    plan_script = ROOT / "scripts" / "content-plan.py"
    if plan_script.is_file():
        print("Updating content plan registry...")
        subprocess.run(
            [sys.executable, str(plan_script), "mark-published", "--slug", SLUG],
            cwd=str(ROOT),
            check=False,
        )

    print("Deploy complete.")
    ssh.close()
except Exception as e:
    print(f"SSH/WP-CLI Error: {e}")
    sys.exit(1)
