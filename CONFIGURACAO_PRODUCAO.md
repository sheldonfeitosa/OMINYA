# Configuração de Produção - XAMPP

## ✅ Configurações Aplicadas

### Ambiente
- **APP_ENV:** `production`
- **APP_DEBUG:** `false`
- **APP_URL:** `http://localhost/venox`

### Banco de Dados
- **DB_CONNECTION:** `mysql`
- **DB_HOST:** `127.0.0.1`
- **DB_PORT:** `3306`
- **DB_DATABASE:** `dados`
- **DB_USERNAME:** `root`
- **DB_PASSWORD:** (vazio)

### Localização
- **APP_TIMEZONE:** `America/Sao_Paulo`
- **APP_LOCALE:** `pt_BR`

### Logs
- **LOG_LEVEL:** `error` (apenas erros em produção)
- **LOG_CHANNEL:** `stack`

## 🚀 Próximos Passos

### 1. Gerar Chave da Aplicação

Execute no terminal na pasta do projeto:

```bash
php artisan key:generate
```

Isso irá gerar e adicionar a `APP_KEY` no arquivo `.env`.

### 2. Executar Migrações

```bash
php artisan migrate
```

Isso criará todas as tabelas necessárias no banco de dados `dados`.

### 3. Popular Dados Iniciais (Opcional)

```bash
php artisan db:seed
```

Isso criará usuários de exemplo para teste.

### 4. Otimizar para Produção

Execute os seguintes comandos para otimizar a aplicação:

```bash
# Cache de configuração
php artisan config:cache

# Cache de rotas
php artisan route:cache

# Cache de views
php artisan view:cache

# Otimizar autoloader
composer install --optimize-autoloader --no-dev
```

### 5. Compilar Assets

```bash
npm run build
```

Isso compilará os assets CSS e JS para produção.

### 6. Configurar Permissões (se necessário)

No Windows, certifique-se de que as pastas têm permissões de escrita:
- `storage/`
- `bootstrap/cache/`

### 7. Acessar a Aplicação

Após configurar tudo, acesse:
```
http://localhost/venox
```

## ⚠️ Importante

### Segurança em Produção

1. **Nunca exponha o arquivo `.env`** - Ele está no `.gitignore`
2. **APP_DEBUG=false** - Desabilitado para não expor informações sensíveis
3. **LOG_LEVEL=error** - Apenas erros são logados
4. **Sessões** - Configuradas para usar banco de dados

### Verificações

1. ✅ Banco de dados `dados` criado no phpMyAdmin
2. ✅ Usuário `root` sem senha configurado
3. ✅ Aplicação em modo produção
4. ⏳ Gerar APP_KEY (próximo passo)
5. ⏳ Executar migrações (próximo passo)

## 🔧 Solução de Problemas

### Erro de Conexão com Banco de Dados

1. Verifique se o MySQL está rodando no XAMPP
2. Confirme que o banco `dados` existe
3. Teste a conexão no phpMyAdmin

### Erro 500 - APP_KEY não definida

Execute:
```bash
php artisan key:generate
```

### Assets não carregam

Execute:
```bash
npm run build
```

### Permissões de Escrita

No Windows, certifique-se de que:
- A pasta `storage/` tem permissões de escrita
- A pasta `bootstrap/cache/` tem permissões de escrita

## 📝 Estrutura de Diretórios XAMPP

```
C:\xampp\htdocs\venox\
  ├── app\
  ├── bootstrap\
  ├── config\
  ├── database\
  ├── public\          <- Ponto de entrada
  ├── resources\
  ├── routes\
  ├── storage\
  └── vendor\
```

## 🌐 Configuração do Virtual Host (Opcional)

Se quiser usar um domínio local, edite `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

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

E adicione no arquivo `C:\Windows\System32\drivers\etc\hosts`:
```
127.0.0.1    venox.local
```

Depois acesse: `http://venox.local`

