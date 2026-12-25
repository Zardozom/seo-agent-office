# SEOROST — Grok Composer 2.5 по расписанию (11:00 МСК = 08:00 UTC)
# Применение: CURSOR_TOKEN=key_... terraform init && terraform apply
# Документация: projects/seorost/automation/README.md

terraform {
  required_providers {
    cursor = {
      source  = "cursor/cursor"
      version = "~> 0.8"
    }
  }
}

provider "cursor" {
  # token = var.cursor_token # или env CURSOR_TOKEN
}

locals {
  git_repo = "github.com/Zardozom/seo-agent-office"
  # Ежедневно 11:00 МСК (пользователь разрешил daily сразу; без active ready_for_grok — no-op в промпте)
  cron_schedule = "0 8 * * *"
}

resource "cursor_platform_workflow" "seorost_grok_composer" {
  name        = "SEOROST Grok — hero/интерактив/QA"
  description = "Composer 2.5: ready_for_grok → Алина/Борис/Макс → grok_done → main"
  enabled     = true
  scope       = "user"

  git_repo   = local.git_repo
  git_branch = "main"

  model = "composer-2.5"

  disabled_default_tools = ["open_git_pr"]

  prompt = file("${path.module}/../../projects/seorost/automation/seorost-grok-composer-prompt.md")

  trigger = [
    {
      cron = {
        schedule = local.cron_schedule
      }
    }
  ]
}