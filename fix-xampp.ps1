# Script para Corrigir Configuração XAMPP
# Execute como Administrador

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Correção de Configuração XAMPP" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$projectPath = "C:\xampp\htdocs\venox"
$publicPath = "$projectPath\public"

# Verificar se o projeto existe
if (-not (Test-Path $projectPath)) {
    Write-Host "ERRO: Projeto não encontrado em $projectPath" -ForegroundColor Red
    Write-Host "Certifique-se de que o projeto foi copiado para o XAMPP." -ForegroundColor Yellow
    exit 1
}

Write-Host "✓ Projeto encontrado em $projectPath" -ForegroundColor Green

# Criar .htaccess na raiz se não existir
$rootHtaccess = "$projectPath\.htaccess"
if (-not (Test-Path $rootHtaccess)) {
    Write-Host "Criando .htaccess na raiz..." -ForegroundColor Yellow
    $htaccessContent = @"
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
"@
    $htaccessContent | Out-File -FilePath $rootHtaccess -Encoding ASCII -NoNewline
    Write-Host "✓ .htaccess criado na raiz" -ForegroundColor Green
} else {
    Write-Host "✓ .htaccess já existe na raiz" -ForegroundColor Green
}

# Verificar .htaccess no public
$publicHtaccess = "$publicPath\.htaccess"
if (-not (Test-Path $publicHtaccess)) {
    Write-Host "AVISO: .htaccess não encontrado em public/" -ForegroundColor Yellow
    Write-Host "Criando .htaccess em public/..." -ForegroundColor Yellow
    $publicHtaccessContent = @"
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
"@
    $publicHtaccessContent | Out-File -FilePath $publicHtaccess -Encoding ASCII -NoNewline
    Write-Host "✓ .htaccess criado em public/" -ForegroundColor Green
} else {
    Write-Host "✓ .htaccess existe em public/" -ForegroundColor Green
}

# Verificar se o .env existe
$envPath = "$projectPath\.env"
if (-not (Test-Path $envPath)) {
    Write-Host "AVISO: Arquivo .env não encontrado!" -ForegroundColor Yellow
    Write-Host "Execute: php artisan key:generate" -ForegroundColor Yellow
} else {
    Write-Host "✓ Arquivo .env encontrado" -ForegroundColor Green
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Próximos Passos:" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Certifique-se de que o módulo mod_rewrite está habilitado:" -ForegroundColor Yellow
Write-Host "   - Abra: C:\xampp\apache\conf\httpd.conf" -ForegroundColor White
Write-Host "   - Procure: #LoadModule rewrite_module" -ForegroundColor White
Write-Host "   - Remova o # para descomentar" -ForegroundColor White
Write-Host ""
Write-Host "2. Reinicie o Apache no XAMPP Control Panel" -ForegroundColor Yellow
Write-Host ""
Write-Host "3. Acesse no navegador:" -ForegroundColor Yellow
Write-Host "   http://localhost/venox" -ForegroundColor Cyan
Write-Host ""
Write-Host "4. Se ainda não funcionar, acesse:" -ForegroundColor Yellow
Write-Host "   http://localhost/venox/public" -ForegroundColor Cyan
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan

