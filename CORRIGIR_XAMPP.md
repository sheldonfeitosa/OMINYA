# 🔧 Como Corrigir o Erro 404 no XAMPP

## ❌ Problema
Erro 404 ao acessar `http://localhost/venox/`

## ✅ Soluções

### Opção 1: Configurar Virtual Host (RECOMENDADO)

1. **Edite o arquivo de hosts do Windows:**
   - Abra o Bloco de Notas como Administrador
   - Abra o arquivo: `C:\Windows\System32\drivers\etc\hosts`
   - Adicione esta linha no final:
   ```
   127.0.0.1    venox.local
   ```
   - Salve o arquivo

2. **Configure o Virtual Host no Apache:**
   - Abra: `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
   - Adicione no final do arquivo:
   ```apache
   <VirtualHost *:80>
       ServerName venox.local
       DocumentRoot "C:/xampp/htdocs/venox/public"
       <Directory "C:/xampp/htdocs/venox/public">
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

3. **Habilite o módulo rewrite:**
   - Abra: `C:\xampp\apache\conf\httpd.conf`
   - Procure por: `#LoadModule rewrite_module modules/mod_rewrite.so`
   - Remova o `#` para descomentar:
   ```apache
   LoadModule rewrite_module modules/mod_rewrite.so
   ```

4. **Reinicie o Apache no XAMPP**

5. **Acesse:** `http://venox.local`

### Opção 2: Acessar Diretamente a Pasta Public

Se o projeto está em `C:\xampp\htdocs\venox`, acesse:

```
http://localhost/venox/public
```

### Opção 3: Criar Arquivo .htaccess na Raiz

Crie um arquivo `.htaccess` em `C:\xampp\htdocs\venox\.htaccess`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

Depois acesse: `http://localhost/venox`

## 🔍 Verificações

### 1. Verificar se o projeto está no lugar certo:
```powershell
Test-Path "C:\xampp\htdocs\venox\artisan"
```

### 2. Verificar se o .htaccess existe:
```powershell
Test-Path "C:\xampp\htdocs\venox\public\.htaccess"
```

### 3. Verificar se o módulo rewrite está habilitado:
- Abra: `C:\xampp\apache\conf\httpd.conf`
- Procure por `mod_rewrite`
- Deve estar sem `#` na frente

## 🚀 Solução Rápida

Execute este script PowerShell como Administrador:

```powershell
# Adicionar ao hosts
Add-Content -Path "C:\Windows\System32\drivers\etc\hosts" -Value "`n127.0.0.1    venox.local" -Force

# Criar .htaccess na raiz
$htaccess = @"
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
"@
$htaccess | Out-File -FilePath "C:\xampp\htdocs\venox\.htaccess" -Encoding ASCII

Write-Host "Configuração concluída!"
Write-Host "Acesse: http://localhost/venox"
```

## 📝 Checklist

- [ ] Projeto está em `C:\xampp\htdocs\venox`
- [ ] Arquivo `.htaccess` existe em `public/.htaccess`
- [ ] Módulo `mod_rewrite` está habilitado no Apache
- [ ] Apache foi reiniciado após as alterações
- [ ] Arquivo `.env` está configurado corretamente
- [ ] `APP_KEY` foi gerada (`php artisan key:generate`)

