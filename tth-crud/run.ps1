$ErrorActionPreference = 'Stop'

function Resolve-PhpExe {
  $phpCmd = Get-Command php -ErrorAction SilentlyContinue
  if ($phpCmd) { return $phpCmd.Source }

  $candidates = @()
  $winGetRoot = Join-Path $env:LOCALAPPDATA 'Microsoft\WinGet\Packages'
  if (Test-Path $winGetRoot) {
    $candidates += Get-ChildItem -Path $winGetRoot -Filter php.exe -Recurse -ErrorAction SilentlyContinue |
      Where-Object { $_.FullName -match 'PHP\.PHP\.' } |
      Sort-Object LastWriteTime -Descending
  }

  if ($candidates.Count -gt 0) { return $candidates[0].FullName }

  throw "php.exe not found. Install PHP or add it to PATH."
}

$php = Resolve-PhpExe

Write-Host "Using PHP: $php"

& $php artisan migrate:fresh --seed
& $php artisan serve --host=127.0.0.1 --port=8000

