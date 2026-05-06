$ErrorActionPreference = "Stop"

Write-Host "========================================="
Write-Host "   Mereset Password MySQL menjadi 'root' "
Write-Host "========================================="

# 1. Hentikan service MySQL
Write-Host "1. Menghentikan service MYSQL80..."
Stop-Service -Name MYSQL80 -Force -ErrorAction SilentlyContinue

# Hentikan mysqld jika masih ada yang menggantung
Get-Process -Name mysqld -ErrorAction SilentlyContinue | Stop-Process -Force

# 2. Buat file SQL untuk reset
Write-Host "2. Membuat file reset.sql..."
$resetFile = "C:\Users\haggi\ci4-todo\reset.sql"
"ALTER USER 'root'@'localhost' IDENTIFIED BY 'root';" | Out-File -FilePath $resetFile -Encoding ASCII

# 3. Jalankan mysqld dengan init-file
Write-Host "3. Memproses reset password (tunggu 10 detik)..."
$mysqlExe = "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysqld.exe"
$process = Start-Process -FilePath $mysqlExe -ArgumentList "--defaults-file=`"C:\ProgramData\MySQL\MySQL Server 8.0\my.ini`"", "--init-file=`"$resetFile`"", "--console" -PassThru -WindowStyle Hidden

Start-Sleep -Seconds 10

# 4. Hentikan proses mysqld tadi
Write-Host "4. Menghentikan proses background..."
$process | Stop-Process -Force
Get-Process -Name mysqld -ErrorAction SilentlyContinue | Stop-Process -Force

# 5. Jalankan service normal
Write-Host "5. Menjalankan kembali MYSQL80 normal..."
Start-Service -Name MYSQL80

# 6. Bersihkan file
Remove-Item -Path $resetFile -Force

Write-Host "========================================="
Write-Host "   Selesai! Password sekarang adalah: root "
Write-Host "========================================="
