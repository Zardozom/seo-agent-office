# Установка

## 1. Клонировать репозиторий

```bash
git clone https://github.com/skorohodovromaclaude920-jpg/seo-agent-office.git
cd seo-agent-office
```

Нужны Python 3.9+ и Cursor.

## 2. Ответить на вопросы

```bash
python3 scripts/setup.py
```

Скрипт спрашивает:

- бренд;
- нишу;
- публичный URL сайта (можно пропустить);
- путь блога;
- язык;
- основной цвет;
- текст и ссылку главной кнопки;
- вторую кнопку;
- доступы WordPress, если публикация нужна сразу.

Повторный опрос: `python3 scripts/setup.py --force`.

## 3. Проверить

```bash
python3 scripts/check-config.py --local
```

Без хостинга проверка проходит, если заполнены бренд и ниша. Сеть и FTP проверяются отдельно:

```bash
python3 scripts/check-config.py --local --network
```

## 4. Подключить к Cursor

Скопируйте репозиторий в `~/.cursor/plugins/local/seo-agent-office` или откройте папку как проект. После этого перезагрузите окно Cursor.

## 5. Запустить офис

В чате Cursor попросите собрать SEO-лонгрид по своей нише. Директор читает `AGENTS.md` и `agents/director.md`.
