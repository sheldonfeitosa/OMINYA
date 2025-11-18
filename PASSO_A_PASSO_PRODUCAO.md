# 🚀 Passo a Passo - Configuração de Produção

## ✅ Configurações Aplicadas

O arquivo `.env` foi configurado com as seguintes informações:

### Banco de Dados
- **Nome do Banco:** `dados`
- **Usuário:** `root`
- **Senha:** (vazia)
- **Host:** `127.0.0.1`
- **Porta:** `3306`

### Ambiente
- **Modo:** Produção (`APP_ENV=production`)
- **Debug:** Desabilitado (`APP_DEBUG=false`)
- **URL:** `http://localhost/venox`

## 📋 Passos para Finalizar a Configuração

### Opção 1: Usar o Script Automático (Recomendado)

1. Abra o PowerShell na pasta do projeto:
   ```powershell
   cd "C:\xampp\htdocs\venox"
   ```

2. Execute o script:
   ```powershell
   .\configurar-producao.ps1
   ```

3. Siga as instruções que aparecerem no terminal.

### Opção 2: Configuração Manual

#### 1. Criar/Editar o arquivo `.env`

Crie um arquivo chamado `.env` na raiz do projeto com o seguinte conteúdo:

```env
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
```

#### 2. Adicionar PHP ao PATH (se necessário)

Se o comando `php` não funcionar:

1. Abra "Configurações do Sistema" > "Variáveis de Ambiente"
2. Em "Variáveis do sistema", encontre "Path" e clique em "Editar"
3. Clique em "Novo" e adicione: `C:\xampp\php`
4. Clique em "OK" em todas as janelas
5. Feche e abra novamente o PowerShell

#### 3. Gerar Chave da Aplicação

Abra o PowerShell na pasta do projeto e execute:

```powershell
php artisan key:generate
```

Isso irá gerar e adicionar a `APP_KEY` automaticamente no arquivo `.env`.

#### 4. Executar Migrações

Crie as tabelas no banco de dados:

```powershell
php artisan migrate
```

Isso criará as tabelas:
- `users`
- `tarefas`
- `password_reset_tokens`
- `sessions`

#### 5. Popular Dados Iniciais (Opcional)

Para criar usuários de exemplo:

```powershell
php artisan db:seed
```

Isso criará:
- **Colaborador:** `colaborador@example.com` / `password`
- **Gestor:** `gestor@example.com` / `password`
- **RH:** `rh@example.com` / `password`

#### 6. Otimizar para Produção

Execute os seguintes comandos para melhorar a performance:

```powershell
# Cache de configuração
php artisan config:cache

# Cache de rotas
php artisan route:cache

# Cache de views
php artisan view:cache
```

#### 7. Compilar Assets

Compile os arquivos CSS e JavaScript:

```powershell
npm run build
```

## ✅ Verificação Final

### 1. Verificar Conexão com Banco de Dados

Execute:

```powershell
php artisan tinker
```

No tinker, digite:

```php
DB::connection()->getPdo();
```

Se retornar informações sobre a conexão, está tudo certo! Digite `exit` para sair.

### 2. Testar a Aplicação

1. Certifique-se de que o Apache e MySQL estão rodando no XAMPP
2. Acesse no navegador: `http://localhost/venox`
3. Você deve ver a página inicial da aplicação

## 🔧 Solução de Problemas

### Erro: "APP_KEY não definida"

Execute:
```powershell
php artisan key:generate
```

### Erro: "SQLSTATE[HY000] [1045] Access denied"

Verifique:
1. Se o MySQL está rodando no XAMPP
2. Se o banco `dados` existe no phpMyAdmin
3. Se o usuário `root` não tem senha (ou ajuste a senha no `.env`)

### Erro: "Class 'PDO' not found"

1. Abra `C:\xampp\php\php.ini`
2. Procure por `;extension=pdo_mysql`
3. Remova o `;` para descomentar: `extension=pdo_mysql`
4. Reinicie o Apache no XAMPP

### Assets não carregam

Execute:
```powershell
npm install
npm run build
```

### Erro 404 ao acessar

Certifique-se de que:
1. O arquivo `.htaccess` existe em `public/.htaccess`
2. O módulo `mod_rewrite` está habilitado no Apache
3. A URL está correta: `http://localhost/venox` (sem `/public`)

## 📁 Estrutura de Diretórios

```
C:\xampp\htdocs\venox\
├── app\
├── bootstrap\
├── config\
├── database\
├── public\          ← Ponto de entrada (http://localhost/venox)
├── resources\
├── routes\
├── storage\
├── vendor\
└── .env            ← Arquivo de configuração (criar manualmente)
```

## 🌐 Acesso à Aplicação

Após configurar tudo, acesse:

- **URL Principal:** http://localhost/venox
- **Login:** http://localhost/venox/login
- **Registro:** http://localhost/venox/register

## 📝 Checklist Final

- [ ] Arquivo `.env` criado com as configurações corretas
- [ ] `APP_KEY` gerada (`php artisan key:generate`)
- [ ] Migrações executadas (`php artisan migrate`)
- [ ] Banco de dados `dados` existe no phpMyAdmin
- [ ] Apache e MySQL rodando no XAMPP
- [ ] Assets compilados (`npm run build`)
- [ ] Cache otimizado (`php artisan config:cache`)
- [ ] Aplicação acessível em `http://localhost/venox`

## 🎉 Pronto!

Sua aplicação está configurada para produção e pronta para uso!

