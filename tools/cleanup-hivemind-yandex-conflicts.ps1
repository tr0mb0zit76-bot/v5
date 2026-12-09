# Remove Yandex Disk conflict copies of Hive Mind SQLite from Exchange/.hivemind.
# Safe after hivemind-mcp-start.mjs moved the live DB to %LOCALAPPDATA%\HiveMind\Exchange\.
param(
    [string]$ExchangeRoot = '',
    [switch]$KeepSyncedSqlite
)

$ErrorActionPreference = 'Stop'

function Resolve-ExchangeRoot {
    param([string]$Root)
    if ($Root) { return $Root }

    foreach ($candidate in @(
        'C:\Sync\Yandex.Disk\Exchange',
        'D:\YandexDisk\Exchange',
        (Join-Path $env:USERPROFILE 'Yandex.Disk\Exchange'),
        (Join-Path $env:USERPROFILE 'YandexDisk\Exchange')
    )) {
        if (Test-Path (Join-Path $candidate 'config.json')) {
            return $candidate
        }
    }

    throw 'Exchange vault not found. Pass -ExchangeRoot.'
}

$ExchangeRoot = Resolve-ExchangeRoot -Root $ExchangeRoot
$hivemind = Join-Path $ExchangeRoot '.hivemind'
if (-not (Test-Path $hivemind)) {
    Write-Host "No .hivemind at $hivemind"
    exit 0
}

$localDb = Join-Path $env:LOCALAPPDATA 'HiveMind\Exchange\vault.db'
if (-not (Test-Path $localDb)) {
    Write-Warning "Local DB missing at $localDb — start Cursor hive-mind MCP once before deleting synced sqlite."
}

$conflict = Get-ChildItem -LiteralPath $hivemind -Force -File | Where-Object {
    $_.Name -match 'копия|TR0MB0|TR0MBHONOR|conflict' -or
    $_.Name -match '^vault \(.*\)\.db(-wal|-shm)?$'
}

$removed = 0
foreach ($file in $conflict) {
    Remove-Item -LiteralPath $file.FullName -Force
    $removed++
}

if (-not $KeepSyncedSqlite.IsPresent) {
    foreach ($name in @('vault.db', 'vault.db-wal', 'vault.db-shm')) {
        $path = Join-Path $hivemind $name
        if (Test-Path -LiteralPath $path) {
            Remove-Item -LiteralPath $path -Force
            $removed++
            Write-Host "removed synced $name"
        }
    }
}

$readme = Join-Path $hivemind 'README-DO-NOT-PUT-SQLITE-HERE.md'
@'
# Hive Mind index — не класть SQLite сюда

Живая база: `%LOCALAPPDATA%\HiveMind\Exchange\vault.db`

Лаунчер: `v5.local/tools/hivemind-mcp-start.mjs` (канон для второго ПК: `Exchange/for_note/tools/hivemind-mcp-start.mjs`)

Если снова появятся `vault (копия с компьютера …).db-shm` — на том ПК старый лаунчер или MCP стартовал в обход него.

Очистка: `pwsh -File tools/cleanup-hivemind-yandex-conflicts.ps1`
'@ | Set-Content -LiteralPath $readme -Encoding utf8

Write-Host "Removed $removed conflict/synced sqlite file(s) from $hivemind"
Write-Host "Local DB: $localDb (exists=$(Test-Path $localDb))"
