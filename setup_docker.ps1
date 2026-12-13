$ErrorActionPreference = 'Stop'

if (-not (Get-Command docker -ErrorAction SilentlyContinue)) {
    throw 'Docker tidak ditemukan. Instal dan jalankan Docker Desktop, lalu coba lagi.'
}

docker compose version *> $null
if ($LASTEXITCODE -ne 0) {
    throw 'Docker Compose v2 tidak tersedia. Perbarui Docker Desktop.'
}

if (-not (Test-Path '.env')) {
    Copy-Item '.env.example' '.env'
}

$environment = [System.IO.File]::ReadAllText((Resolve-Path '.env'))
$environment = [regex]::Replace($environment, '(?m)^APP_BASE_URL=http://localhost:8080/$', 'APP_BASE_URL=http://localhost:8082/')
$randomGenerator = [System.Security.Cryptography.RandomNumberGenerator]::Create()

foreach ($key in @('MYSQL_ROOT_PASSWORD', 'MYSQL_PASSWORD', 'ENCRYPTION_KEY')) {
    if ($environment -match "(?m)^$key=REPLACE_WITH_.*$") {
        $bytes = New-Object byte[] 32
        $randomGenerator.GetBytes($bytes)
        $secret = -join ($bytes | ForEach-Object { $_.ToString('x2') })
        $environment = [regex]::Replace($environment, "(?m)^$key=.*$", "$key=$secret")
    }
}

$randomGenerator.Dispose()
$utf8WithoutBom = New-Object System.Text.UTF8Encoding($false)
[System.IO.File]::WriteAllText((Resolve-Path '.env'), $environment, $utf8WithoutBom)

Write-Host 'Membangun dan menjalankan Taskora...'
docker compose up -d --build
if ($LASTEXITCODE -ne 0) {
    throw 'Docker Compose gagal dijalankan. Periksa pesan error Docker.'
}

Write-Host 'Menjalankan migrasi database...'
docker compose exec -T app php spark migrate
if ($LASTEXITCODE -ne 0) {
    throw 'Migrasi database gagal. Periksa konfigurasi dan log dengan: docker compose logs app mysql'
}

Write-Host ''
Write-Host 'Taskora siap digunakan: http://localhost:8082' -ForegroundColor Green
Write-Host 'Rahasia database tersimpan di .env (jangan unggah file tersebut ke Git).'
