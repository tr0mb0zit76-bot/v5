# Copy Hive Mind launcher + cleanup from Exchange/for_note into local v5.local/tools.
# Run on each PC after Yandex sync. Does not touch mcp.json secrets.
param(
    [string]$ExchangeRoot = '',
    [string]$V5Tools = ''
)

$ErrorActionPreference = 'Stop'

function Resolve-ExchangeRoot([string]$Root) {
    if ($Root) { return $Root }
    foreach ($c in @(
        'C:\Sync\Yandex.Disk\Exchange',
        'D:\YandexDisk\Exchange',
        (Join-Path $env:USERPROFILE 'Yandex.Disk\Exchange'),
        (Join-Path $env:USERPROFILE 'YandexDisk\Exchange')
    )) {
        if (Test-Path (Join-Path $c 'for_note\tools\hivemind-mcp-start.mjs')) { return $c }
    }
    throw 'Exchange/for_note/tools not found. Pass -ExchangeRoot.'
}

function Resolve-V5Tools([string]$Tools) {
    if ($Tools) { return $Tools }
    foreach ($c in @(
        'C:\OSPanel\home\v5.local\tools',
        (Join-Path $env:USERPROFILE 'OSPanel\home\v5.local\tools')
    )) {
        if (Test-Path $c) { return $c }
    }
    throw 'v5.local/tools not found. Pass -V5Tools.'
}

$ExchangeRoot = Resolve-ExchangeRoot $ExchangeRoot
$V5Tools = Resolve-V5Tools $V5Tools
$src = Join-Path $ExchangeRoot 'for_note\tools'

foreach ($name in @(
    'hivemind-mcp-start.mjs',
    'cleanup-hivemind-yandex-conflicts.ps1',
    'sync-hivemind-launcher-to-local.ps1'
)) {
    $from = Join-Path $src $name
    if (-not (Test-Path -LiteralPath $from)) { Write-Warning "skip missing $name"; continue }
    Copy-Item -LiteralPath $from -Destination (Join-Path $V5Tools $name) -Force
    Write-Host "copied $name -> $V5Tools"
}

Write-Host "Next: ensure mcp.json hive-mind args point to $V5Tools\hivemind-mcp-start.mjs"
Write-Host "Optional env: HIVEMIND_VAULT_PATH=$ExchangeRoot"
Write-Host "Optional env: HIVEMIND_DB_PATH=$env:LOCALAPPDATA\HiveMind\Exchange\vault.db"
Write-Host 'Then reload Cursor MCP and run cleanup-hivemind-yandex-conflicts.ps1'
