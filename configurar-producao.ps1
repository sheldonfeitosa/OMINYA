# Script de Configuração para Produção - XAMPP
# Execute este script no PowerShell na pasta do projeto

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Configuração de Produção - Laravel" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Verificar se o arquivo .env existe
if (Test-Path ".env") {
    Write-Host "Arquivo .env já existe. Fazendo backup..." -ForegroundColor Yellow
    Copy-Item ".env" ".env.backup" -Force
    Write-Host "Backup criado: .env.backup" -ForegroundColor Green
}

# Criar arquivo .env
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

$envContent | Out-File -FilePath ".env" -Encoding UTF8 -NoNewline
Write-Host "Arquivo .env criado com sucesso!" -ForegroundColor Green
Write-Host ""

# Verificar se PHP está disponível
Write-Host "Verificando PHP..." -ForegroundColor Yellow
try {
    $phpVersion = php -v 2>&1 | Select-Object -First 1
    Write-Host "PHP encontrado: $phpVersion" -ForegroundColor Green
} catch {
    Write-Host "AVISO: PHP não encontrado no PATH. Certifique-se de que o XAMPP está instalado e o PHP está no PATH." -ForegroundColor Red
    Write-Host "Adicione C:\xampp\php ao PATH do sistema." -ForegroundColor Yellow
    exit 1
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Próximos Passos:" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Gerar chave da aplicação:" -ForegroundColor Yellow
Write-Host "   php artisan key:generate" -ForegroundColor White
Write-Host ""
Write-Host "2. Executar migrações:" -ForegroundColor Yellow
Write-Host "   php artisan migrate" -ForegroundColor White
Write-Host ""
Write-Host "3. (Opcional) Popular dados iniciais:" -ForegroundColor Yellow
Write-Host "   php artisan db:seed" -ForegroundColor White
Write-Host ""
Write-Host "4. Otimizar para produção:" -ForegroundColor Yellow
Write-Host "   php artisan config:cache" -ForegroundColor White
Write-Host "   php artisan route:cache" -ForegroundColor White
Write-Host "   php artisan view:cache" -ForegroundColor White
Write-Host ""
Write-Host "5. Compilar assets:" -ForegroundColor Yellow
Write-Host "   npm run build" -ForegroundColor White
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Configuração concluída!" -ForegroundColor Green
Write-Host "Acesse: http://localhost/venox" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

