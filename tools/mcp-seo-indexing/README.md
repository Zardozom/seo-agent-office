# MCP-сервер: Яндекс Вебмастер + Bing Webmaster

Лёгкий self-hosted MCP-сервер (Python / FastMCP) для ручной проверки индексации и переобхода URL из Perplexity / Cursor.

## Переменные окружения
- `YANDEX_WEBMASTER_TOKEN` — OAuth-токен Яндекс Вебмастера
- `BING_WEBMASTER_API_KEY` — API-ключ Bing Webmaster Tools
- `MCP_HOST` (по умолчанию `0.0.0.0`)
- `MCP_PORT` (по умолчанию `8080`)

## Запуск в Docker
```bash
cd tools/mcp-seo-indexing
docker build -t mcp-seo-indexing .
docker run -d --name mcp-seo-indexing --restart unless-stopped \
  -p 8080:8080 \
  -e YANDEX_WEBMASTER_TOKEN="..." \
  -e BING_WEBMASTER_API_KEY="..." \
  mcp-seo-indexing
```

## Запуск через systemd (VPS)
```ini
[Unit]
Description=MCP SEO Indexing Server
After=network.target

[Service]
WorkingDirectory=/opt/seo-agent-office/tools/mcp-seo-indexing
EnvironmentFile=/etc/mcp-seo-indexing.env
ExecStart=/opt/seo-agent-office/.venv/bin/python server.py
Restart=always

[Install]
WantedBy=multi-user.target
```

## Подключение к Perplexity / Cursor
Укажите URL MCP-сервера (через reverse proxy с HTTPS и Bearer-авторизацией):
`https://<your-vps-domain>/mcp`
