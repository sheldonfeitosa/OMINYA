# 🚀 Início Rápido

## Passos para Começar

### 1. Instalar PHP e Composer

Se ainda não tiver instalado:

**Opção mais fácil (Windows):**
- Baixe e instale o [XAMPP](https://www.apachefriends.org/)
- Adicione `C:\xampp\php` ao PATH do sistema
- Baixe e instale o [Composer](https://getcomposer.org/download/)

### 2. Instalar Dependências

Abra o PowerShell na pasta do projeto e execute:

```powershell
composer install
```

### 3. Configurar Ambiente

```powershell
copy .env.example .env
php artisan key:generate
```

### 4. Configurar Banco de Dados

**Opção A - MySQL (com XAMPP):**
1. Inicie o MySQL no XAMPP Control Panel
2. Acesse http://localhost/phpmyadmin
3. Crie o banco: `jornada_colaborador`
4. O arquivo `.env` já está configurado para MySQL

**Opção B - SQLite (mais simples):**
1. Edite o `.env` e mude para:
   ```env
   DB_CONNECTION=sqlite
   ```
2. Crie o arquivo:
   ```powershell
   New-Item -Path "database\database.sqlite" -ItemType File
   ```

### 5. Executar Migrações

```powershell
php artisan migrate
```

### 6. Iniciar o Servidor

```powershell
php artisan serve
```

Acesse: **http://localhost:8000**

## ✅ Pronto!

Sua aplicação Laravel está rodando em localhost!

## 📚 Próximos Passos

- Criar controllers: `php artisan make:controller NomeController`
- Criar models: `php artisan make:model NomeModel`
- Criar migrations: `php artisan make:migration criar_tabela_nome`
- Ver rotas: `php artisan route:list`

## 📖 Documentação

- [Laravel Docs](https://laravel.com/docs)
- [Laravel PT-BR](https://laravel.com.br)

