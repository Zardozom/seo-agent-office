# Cursor Automation — SEOROST Grok (Composer 2.5)

## Расписание (11:00 Москва = 08:00 UTC)

| Период | Cron | Примечание |
|--------|------|------------|
| Разогрев 28.12.2026–10.01.2027 | `0 8 * * 1,3,5` | Пн, Ср, Пт |
| С 11.01.2027 | `0 8 * * 1-5` | Пн–Пт |
| С 25.01.2027 (и **сейчас по согласованию**) | `0 8 * * *` | Ежедневно; нет `ready_for_grok` → no-op |

**Terraform** по умолчанию: ежедневный `0 8 * * *`. Для фазы разогрева до 10.01 — смените `cron_schedule` в `infrastructure/cursor-automation-seorost-grok/main.tf` на `0 8 * * 1,3,5` и снова `terraform apply`.

## Создание в UI (если нет Terraform)

1. [Automations](https://cursor.com/automations) → New automation.
2. **Repository:** `Zardozom/seo-agent-office`, branch **`main`**.
3. **Model:** Composer 2.5.
4. **Trigger:** Cron `0 8 * * *` (или фазовый cron из таблицы).
5. **Instructions:** вставить целиком файл `seorost-grok-composer-prompt.md`.
6. **PR:** отключить / не создавать PR — коммит в `main` (в Terraform: `disabled_default_tools = ["open_git_pr"]`).
7. Save & enable.

## Terraform

```powershell
cd infrastructure/cursor-automation-seorost-grok
```

```powershell
$env:CURSOR_TOKEN = "key_ВАШ_КЛЮЧ"
```

```powershell
terraform init
```

```powershell
terraform apply
```

Ключ: Cursor Dashboard → API Keys (не коммитить).