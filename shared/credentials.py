"""Credential loading for this repository only.

Secrets come from project files (.env, optional hosting-credentials.local).
Do NOT use Cursor Cloud Secrets / process os.environ — other projects may
pollute the Cloud Agent VM environment.
"""

from __future__ import annotations

from pathlib import Path

LOCAL_CREDENTIALS = Path(__file__).with_name("hosting-credentials.local")
ROOT_ENV = Path(__file__).resolve().parents[1] / ".env"


def _read_key_value_file(path: Path) -> dict[str, str]:
    if not path.is_file():
        return {}

    values: dict[str, str] = {}
    for raw_line in path.read_text(encoding="utf-8").splitlines():
        line = raw_line.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        key, value = line.split("=", 1)
        values[key.strip()] = value.strip().strip('"').strip("'")
    return values


def load_project_env() -> dict[str, str]:
    """Merge .env (primary) with hosting-credentials.local (local override)."""
    values = _read_key_value_file(ROOT_ENV)
    local = _read_key_value_file(LOCAL_CREDENTIALS)
    for key, value in local.items():
        if value:
            values[key] = value
    return values


_PROJECT_ENV = load_project_env()


def get_credential(name: str, default: str | None = None) -> str | None:
    return _PROJECT_ENV.get(name) or default


def require_credential(name: str) -> str:
    value = get_credential(name)
    if not value:
        raise RuntimeError(
            f"Missing required credential {name}. Set it in {ROOT_ENV.name} at the "
            "repository root (or shared/hosting-credentials.local for local runs only). "
            "Do not use Cursor Cloud Secrets."
        )
    return value


def public_site_url() -> str:
    return get_credential("PUBLIC_SITE_URL") or require_credential("WP_SITE_URL")
