# Guia de Instalação - Passo a Passo

## 1. Instalar PHP e Composer

### Windows - Opção Recomendada: XAMPP

1. **Baixar XAMPP**
   - Acesse: https://www.apachefriends.org/
   - Baixe a versão mais recente
   - Instale normalmente

2. **Adicionar PHP ao PATH**
   - Abra "Configurações do Sistema" > "Variáveis de Ambiente"
   - Em "Variáveis do sistema", encontre "Path" e clique em "Editar"
   - Clique em "Novo" e adicione: `C:\xampp\php`
   - Clique em "OK" em todas as janelas

3. **Instalar Composer**
   - Acesse: https://getcomposer.org/download/
   - Baixe o instalador do Windows (Composer-Setup.exe)
   - Execute o instalador
   - Quando pedir o PHP, selecione: `C:\xampp\php\php.exe`

4. **Verificar Instalação**
   Abra um novo PowerShell e execute:
   ```powershell
   php --version
   composer --version
   ```

## 2. Configurar o Projeto

1. **Navegue até a pasta do projeto**
   ```powershell
   cd "C:\Users\sheld\jornada do colaborador"
   ```

2. **Instale as dependências**
   ```powershell
   composer install
   ```

3. **Copie o arquivo .env**
   ```powershell
   copy .env.example .env
   ```

4. **Gere a chave da aplicação**
   ```powershell
   php artisan key:generate
   ```

## 3. Configurar Banco de Dados

### Opção A: MySQL (Recomendado com XAMPP)

1. **Inicie o MySQL no XAMPP**
   - Abra o XAMPP Control Panel
   - Clique em "Start" ao lado do MySQL

2. **Crie o banco de dados**
   - Acesse: http://localhost/phpmyadmin
   - Crie um novo banco chamado: `jornada_colaborador`

3. **Configure o .env**
   Abra o arquivo `.env` e verifique:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=jornada_colaborador
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### Opção B: SQLite (Mais Simples)

1. **Configure o .env**
   ```env
   DB_CONNECTION=sqlite
   ```

2. **Crie o arquivo do banco**
   ```powershell
   New-Item -Path "database\database.sqlite" -ItemType File
   ```

## 4. Executar Migrações

```powershell
php artisan migrate
```

## 5. Iniciar o Servidor

```powershell
php artisan serve
```

A aplicação estará disponível em: **http://localhost:8000**

## Solução de Problemas

### Erro: "composer não é reconhecido"
- Certifique-se de que o Composer está instalado
- Feche e abra novamente o PowerShell
- Verifique se o Composer está no PATH

### Erro: "php não é reconhecido"
- Certifique-se de que o PHP está no PATH
- Reinicie o PowerShell após adicionar ao PATH

### Erro de conexão com banco de dados
- Verifique se o MySQL está rodando no XAMPP
- Confirme as credenciais no arquivo .env
- Para SQLite, certifique-se de que o arquivo database.sqlite existe

