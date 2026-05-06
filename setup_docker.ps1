Write-Host "=========================================="
Write-Host "   Memulai Setup Aplikasi di Docker"
Write-Host "=========================================="

Write-Host "`n[1/4] Menjalankan Docker Compose (Mengunduh & Membangun Container)..."
docker-compose up -d --build

if ($LASTEXITCODE -ne 0) {
    Write-Host "`n[ERROR] Docker gagal berjalan. Pastikan Docker Desktop sudah menyala dan internet stabil." -ForegroundColor Red
    exit
}

Write-Host "`n[2/4] Menunggu Database MySQL siap (Mohon tunggu sekitar 20 detik)..."
Start-Sleep -Seconds 20

Write-Host "`n[3/4] Menginisialisasi Tabel Database..."
cmd.exe /c "docker exec -i ci4_mysql mysql -u root -proot todo_app < db_init.sql"

Write-Host "`n[4/4] Menjalankan Migrasi CodeIgniter..."
docker exec ci4_app php spark migrate

Write-Host "`n=========================================="
Write-Host "   SELESAI! Aplikasi Berhasil Dijadikan Docker!" -ForegroundColor Green
Write-Host "   - Akses Web: http://localhost:8082"
Write-Host "   - Akses Database: http://localhost:8081"
Write-Host "=========================================="
