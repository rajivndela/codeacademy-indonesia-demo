$ErrorActionPreference = 'Stop'

$docker = Get-Command docker -ErrorAction SilentlyContinue
if (-not $docker) {
    Write-Host 'Docker tidak ditemukan. Instal Docker Desktop, aktifkan engine, lalu jalankan ulang script ini.' -ForegroundColor Yellow
    exit 1
}

docker info | Out-Null
if ($LASTEXITCODE -ne 0) {
    Write-Host 'Docker engine belum aktif. Nyalakan Docker Desktop lalu jalankan ulang.' -ForegroundColor Yellow
    exit 1
}

docker pull php:8.3-cli
docker pull python:3.12-slim

docker run --rm --network none --memory 128m --cpus 0.5 --pids-limit 32 php:8.3-cli php -r 'echo "PHP runner OK";'
docker run --rm --network none --memory 128m --cpus 0.5 --pids-limit 32 python:3.12-slim python -c 'print("Python runner OK")'

Write-Host 'Runner PHP dan Python siap. Uji melalui editor CodeAcademy.' -ForegroundColor Green
