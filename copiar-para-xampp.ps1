# Script para Copiar Projeto para XAMPP e Configurar
# Execute como Administrador

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Copiar Projeto para XAMPP" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$sourcePath = "C:\Users\sheld\jornada do colaborador"
$targetPath = "C:\xampp\htdocs\venox"

# Verificar se o projeto fonte existe
if (-not (Test-Path $sourcePath)) {
    Write-Host "ERRO: Projeto não encontrado em $sourcePath" -ForegroundColor Red
    exit 1
}

Write-Host "✓ Projeto fonte encontrado" -ForegroundColor Green

# Verificar se o XAMPP existe
if (-not (Test-Path "C:\xampp\htdocs")) {
    Write-Host "ERRO: XAMPP não encontrado em C:\xampp" -ForegroundColor Red
    Write-Host "Certifique-se de que o XAMPP está instalado." -ForegroundColor Yellow
    exit 1
}

Write-Host "✓ XAMPP encontrado" -ForegroundColor Green

# Remover destino se existir
if (Test-Path $targetPath) {
    Write-Host "Removendo diretório existente..." -ForegroundColor Yellow
    Remove-Item -Path $targetPath -Recurse -Force
}

# Copiar projeto
Write-Host "Copiando projeto para XAMPP..." -ForegroundColor Yellow
Copy-Item -Path $sourcePath -Destination $targetPath -Recurse -Force
Write-Host "✓ Projeto copiado com sucesso!" -ForegroundColor Green

# Criar .htaccess na raiz
Write-Host "Criando .htaccess na raiz..." -ForegroundColor Yellow
$rootHtaccess = @"
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
"@
$rootHtaccess | Out-File -FilePath "$targetPath\.htaccess" -Encoding ASCII -NoNewline
Write-Host "✓ .htaccess criado na raiz" -ForegroundColor Green

# Verificar .env
$envPath = "$targetPath\.env"
if (-not (Test-Path $envPath)) {
    Write-Host "Criando arquivo .env..." -ForegroundColor Yellow
    $envContent = @"
APP_NAME="Jornada do Colaborador"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_TIMEZONE=America/Sao_Paulo
APP_URL=http://localhost/venox

APP_LOCALE=pt_BR
APP_FALLBACK_LOCALE=pt_BR
APP_FAKER_LOCALE=pt_BR

APP_MAINTENANCE_DRIVER=file
APP_MAINTENANCE_STORE=database

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dados
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database
CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@venox.com"
MAIL_FROM_NAME="${APP_NAME}"
"@
    $envContent | Out-File -FilePath $envPath -Encoding UTF8 -NoNewline
    Write-Host "✓ Arquivo .env criado" -ForegroundColor Green
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Configuração Concluída!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Próximos passos:" -ForegroundColor Yellow
Write-Host ""
Write-Host "1. Abra o PowerShell na pasta do projeto:" -ForegroundColor White
Write-Host "   cd C:\xampp\htdocs\venox" -ForegroundColor Cyan
Write-Host ""
Write-Host "2. Gerar chave da aplicação:" -ForegroundColor White
Write-Host "   php artisan key:generate" -ForegroundColor Cyan
Write-Host ""
Write-Host "3. Executar migrações:" -ForegroundColor White
Write-Host "   php artisan migrate" -ForegroundColor Cyan
Write-Host ""
Write-Host "4. Certifique-se de que o módulo mod_rewrite está habilitado:" -ForegroundColor White
Write-Host "   - Abra: C:\xampp\apache\conf\httpd.conf" -ForegroundColor Cyan
Write-Host "   - Procure: #LoadModule rewrite_module" -ForegroundColor Cyan
Write-Host "   - Remova o # para descomentar" -ForegroundColor Cyan
Write-Host ""
Write-Host "5. Reinicie o Apache no XAMPP Control Panel" -ForegroundColor White
Write-Host ""
Write-Host "6. Acesse no navegador:" -ForegroundColor White
Write-Host "   http://localhost/venox" -ForegroundColor Green
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan

