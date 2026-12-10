# Hive Mind: SQLite вне Яндекс.Диска

**Обновлено:** 2026-12-10 midday · **ПК:** tr0mbHonor ОТДАТЬ → home PC (SQLite off Yandex; tools/sqlite не трогали)  
**Ранее:** 2026-12-09 evening · tr0mbHonor ОТДАТЬ · 2026-12-06 · TR0MB0C0MP (повторный фикс после регрессии)

## Симптом

В `Exchange/.hivemind` множатся файлы вида:

`vault (копия с компьютера TR0MB0C0MP) (N).db-shm`

Размер каждого ~32 КБ, номер растёт каждые ~1–2 минуты, пока Cursor держит Hive Mind открытым.

## Причина

1. Индекс Hive Mind — SQLite в режиме WAL → рядом `vault.db-wal` и `vault.db-shm`.
2. Пока файл открыт, Яндекс.Диск 4 **не заменяет** входящую версию, а сохраняет её как «копия с компьютера …».
3. Масок исключений у клиента нет → единственный устойчивый фикс: **не класть живую sqlite в синхронизируемую папку**.

## Канон (оба ПК)

| Что | Где |
| --- | --- |
| Markdown vault (Obsidian) | `…/Yandex.Disk/Exchange` (синк) |
| SQLite индекс | `%LOCALAPPDATA%\HiveMind\Exchange\vault.db` (**не** в Диске) |
| Лаунчер | `v5.local/tools/hivemind-mcp-start.mjs` |
| Копия лаунчера для второго ПК | `Exchange/for_note/tools/hivemind-mcp-start.mjs` |
| Очистка конфликтных копий | `pwsh -File tools/cleanup-hivemind-yandex-conflicts.ps1` |

В `Exchange/.hivemind` допустимы только `skipped-files.log` и `README-DO-NOT-PUT-SQLITE-HERE.md`.

## TR0MB0C0MP (сделано 2026-12-06)

1. Обновлён лаунчер (локальный DB + патч `server.js`).
2. База скопирована в `%LOCALAPPDATA%\HiveMind\Exchange\`.
3. В `~/.cursor/mcp.json` добавлен `HIVEMIND_DB_PATH`.
4. Удалены ~364 конфликтных/синкованных sqlite-файла из `.hivemind`.

## TR0MBHONOR / ноутбук (чеклист)

1. Дождаться синка `Exchange/for_note/tools/hivemind-mcp-start.mjs`.
2. Скопировать его в `v5.local/tools/hivemind-mcp-start.mjs` (или путь, который указан в mcp.json).
3. В mcp.json:
   - `HIVEMIND_VAULT_PATH` = локальный Exchange (`D:/YandexDisk/Exchange` и т.п.)
   - `HIVEMIND_DB_PATH` = `%LOCALAPPDATA%\HiveMind\Exchange\vault.db` (развернуть в абсолютный путь)
4. Перезапустить Cursor (MCP).
5. `pwsh -File tools/cleanup-hivemind-yandex-conflicts.ps1 -ExchangeRoot "D:\YandexDisk\Exchange"`
6. Убедиться, что в `.hivemind` снова нет `vault.db*`.

## Не делать

- Запускать `@hiveforge/hivemind-mcp` в обход лаунчера.
- Возвращать `vault.db` в папку Диска «для удобства синка индекса» — индекс машинный, markdown и так на Диске.
- Править только конфликты без смены пути БД — через час они вернутся.
