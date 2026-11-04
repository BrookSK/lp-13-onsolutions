# Extrai favicon, logo da ON e logos de clientes (data URIs base64) do HTML original da LP13
# para lp/otimizacao-de-performance/assets/.
# Uso: .\tools\extract-assets.ps1 -Source "C:\caminho\13-lp-otimizacao-de-performance.html"
param([Parameter(Mandatory = $true)][string]$Source)

$ErrorActionPreference = "Stop"
$root = Split-Path -Parent $PSScriptRoot
$out = Join-Path $root "lp\otimizacao-de-performance\assets"
New-Item -ItemType Directory -Force -Path (Join-Path $out "clientes") | Out-Null

$html = Get-Content -Raw -Encoding UTF8 $Source
$rx = [regex]'data:image/png;base64,([A-Za-z0-9+/=]+)'
$matches = $rx.Matches($html)

# Ordem de ocorrência no HTML original: favicon, logo (header), logo (chat), 6 logos de clientes
$names = @(
  "favicon-48.png", "logo-on.png", $null,
  "clientes\braziliana.png", "clientes\quatri-automacao.png", "clientes\brooks-construtora.png",
  "clientes\crosshr.png", "clientes\multilife-care.png", "clientes\mafedo-engenharia.png"
)
if ($matches.Count -ne $names.Count) { throw "Esperava $($names.Count) imagens, encontrei $($matches.Count)." }

for ($i = 0; $i -lt $names.Count; $i++) {
  if (-not $names[$i]) { continue }  # logo do chat reutiliza logo-on.png
  [IO.File]::WriteAllBytes((Join-Path $out $names[$i]), [Convert]::FromBase64String($matches[$i].Groups[1].Value))
  Write-Host "OK  $($names[$i])"
}
