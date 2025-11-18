# 🚀 Sistema de Gestão de Jornada do Colaborador

[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=flat-square&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=flat-square&logo=php)](https://www.php.net/)
[![Livewire](https://img.shields.io/badge/Livewire-3.x-4E56A6?style=flat-square)](https://laravel-livewire.com/)
[![License](https://img.shields.io/badge/license-MIT-blue.svg?style=flat-square)](LICENSE)

## 📋 Índice

- [Visão Geral](#-visão-geral)
- [Características Principais](#-características-principais)
- [Arquitetura e Tecnologias](#-arquitetura-e-tecnologias)
- [Requisitos do Sistema](#-requisitos-do-sistema)
- [Instalação](#-instalação)
- [Configuração](#-configuração)
- [Estrutura do Projeto](#-estrutura-do-projeto)
- [Funcionalidades Detalhadas](#-funcionalidades-detalhadas)
- [Modelos de Dados](#-modelos-de-dados)
- [Segurança](#-segurança)
- [API e Rotas](#-api-e-rotas)
- [Desenvolvimento](#-desenvolvimento)
- [Deploy em Produção](#-deploy-em-produção)
- [Troubleshooting](#-troubleshooting)
- [Contribuindo](#-contribuindo)
- [Licença](#-licença)

---

## 🎯 Visão Geral

Sistema completo de gestão de processos de recursos humanos desenvolvido para o **Instituto de Medicina do Comportamento Euripedes Barsanulfo (INMCEB)**, focado na gestão da jornada do colaborador desde a integração até o acompanhamento do período de experiência.

A aplicação oferece uma plataforma web moderna e intuitiva para gerenciar processos administrativos de RH, incluindo checklists de integração, avaliações de experiência, gestão de tarefas e notificações em tempo real.

### Objetivos do Sistema

- ✅ **Digitalização de Processos**: Eliminação de processos manuais e papel
- ✅ **Rastreabilidade**: Histórico completo de todas as ações e movimentações
- ✅ **Workflow Automatizado**: Fluxo de aprovações e assinaturas eletrônicas
- ✅ **Notificações em Tempo Real**: Alertas automáticos para movimentações importantes
- ✅ **Controle de Acesso**: Sistema de permissões baseado em perfis (RH, Gestor, Colaborador)
- ✅ **Geração de Documentos**: Exportação de formulários em PDF

---

## ✨ Características Principais

### 🔐 Sistema de Autenticação e Autorização

- **Autenticação**: Laravel Breeze com Sanctum
- **Perfis de Usuário**: 
  - **RH**: Acesso administrativo completo
  - **Gestor**: Acesso a processos do seu setor
  - **Colaborador**: Acesso a seus próprios processos
- **Middleware de Proteção**: Rotas protegidas por perfil de usuário
- **Gestão de Usuários**: CRUD completo de usuários (apenas RH)

### 📝 Módulos Principais

#### 1. **Checklist de Integração do Colaborador**
- Formulário completo com 23 etapas padronizadas
- Workflow sequencial entre setores (RH → DP → SESMT → TI → Gestores → Direção)
- Assinatura eletrônica com PIN alfanumérico (simulação de token A3)
- Histórico completo de movimentações
- Notificações automáticas para RH sobre cada etapa
- Criação automática de tarefas para gestores responsáveis

#### 2. **Acompanhamento no Período de Experiência**
- Formulário de avaliação em duas etapas:
  - **Etapa 1**: Dados básicos do colaborador e criação da tarefa
  - **Etapa 2**: Avaliação completa com 14 fatores de desempenho
- Cálculo automático de prazo de devolução (2 dias úteis após término da experiência)
- Geração de PDF profissional do formulário completo
- Status de acompanhamento (pendente, preenchido, enviado, finalizado)

#### 3. **Sistema de Tarefas**
- CRUD completo de tarefas (RH)
- Designação de tarefas para colaboradores ou gestores
- Sistema de prioridades (baixa, média, alta, urgente)
- Filtros por status (pendente, em andamento, concluída, cancelada)
- Dashboards personalizados por perfil
- Estatísticas em tempo real

#### 4. **Sistema de Notificações**
- Notificações em tempo real para movimentações importantes
- Histórico de notificações por usuário
- Marcação de notificações como lidas/não lidas
- Integração com workflow de integração

---

## 🏗️ Arquitetura e Tecnologias

### Stack Tecnológico

#### Backend
- **Framework**: Laravel 10.x
- **PHP**: 8.1 ou superior
- **Padrão Arquitetural**: MVC (Model-View-Controller)
- **ORM**: Eloquent (Laravel)
- **Autenticação**: Laravel Breeze + Sanctum
- **Componentes Reativos**: Livewire 3.x

#### Frontend
- **CSS Framework**: Tailwind CSS 3.x
- **JavaScript**: Vanilla JS + Alpine.js (via Livewire)
- **Build Tool**: Vite 5.x
- **Formulários**: Componentes Blade reutilizáveis

#### Banco de Dados
- **SGBD Suportado**: SQLite (desenvolvimento) / MySQL/MariaDB (produção)
- **Migrations**: Controle de versão do schema
- **Relacionamentos**: Foreign keys e constraints

#### Bibliotecas e Pacotes

```json
{
  "laravel/framework": "^10.10",
  "livewire/livewire": "^3.0",
  "laravel/breeze": "^1.26",
  "laravel/sanctum": "^3.2",
  "dompdf/dompdf": "^3.1",
  "guzzlehttp/guzzle": "^7.2"
}
```

### Arquitetura de Camadas

```
┌─────────────────────────────────────────┐
│         Presentation Layer              │
│  (Blade Views + Livewire Components)    │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│         Application Layer               │
│  (Controllers + Services + Middleware) │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│         Domain Layer                    │
│  (Models + Business Logic)              │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│         Infrastructure Layer            │
│  (Database + File System + External APIs)│
└─────────────────────────────────────────┘
```

### Padrões de Design Implementados

- **Service Layer**: `WorkflowIntegracaoService`, `NotificacaoService`
- **Repository Pattern**: Uso de Models Eloquent como repositórios
- **Observer Pattern**: Eventos e notificações
- **Factory Pattern**: Migrations e Seeders
- **Strategy Pattern**: Diferentes estratégias de validação por perfil

---

## 💻 Requisitos do Sistema

### Requisitos Mínimos

#### Servidor
- **PHP**: 8.1 ou superior
- **Extensões PHP**:
  - BCMath
  - Ctype
  - cURL
  - DOM
  - Fileinfo
  - JSON
  - Mbstring
  - OpenSSL
  - PCRE
  - PDO
  - Tokenizer
  - XML
- **Composer**: 2.x ou superior
- **Node.js**: 18.x ou superior (para build de assets)
- **npm**: 9.x ou superior

#### Banco de Dados
- **SQLite**: 3.x (desenvolvimento)
- **MySQL**: 5.7+ / **MariaDB**: 10.3+ (produção)

#### Servidor Web
- **Apache**: 2.4+ (com mod_rewrite)
- **Nginx**: 1.18+ (recomendado para produção)

### Requisitos Recomendados para Produção

- **PHP**: 8.2+
- **Memória PHP**: 256MB ou superior
- **MySQL**: 8.0+ com InnoDB
- **SSL/TLS**: Certificado válido
- **Backup**: Estratégia de backup automatizada

---

## 🚀 Instalação

### Pré-requisitos

Certifique-se de ter instalado:
1. PHP 8.1+ com extensões necessárias
2. Composer
3. Node.js e npm
4. Banco de dados (SQLite ou MySQL)

### Instalação no Windows

#### Opção 1: XAMPP (Recomendado para Iniciantes)

1. **Baixar e Instalar XAMPP**
   ```powershell
   # Baixar de: https://www.apachefriends.org/
   # Instalar em: C:\xampp
   ```

2. **Adicionar PHP ao PATH**
   - Abra: Configurações do Sistema → Variáveis de Ambiente
   - Adicione: `C:\xampp\php` ao PATH
   - Reinicie o terminal

3. **Instalar Composer**
   ```powershell
   # Baixar de: https://getcomposer.org/download/
   # Ou usar Chocolatey:
   choco install composer
   ```

#### Opção 2: Chocolatey (Recomendado para Desenvolvedores)

```powershell
# Instalar PHP, Composer e Node.js
choco install php composer nodejs -y
```

#### Opção 3: Download Manual

- **PHP**: https://windows.php.net/download/
- **Composer**: https://getcomposer.org/download/
- **Node.js**: https://nodejs.org/

### Passo a Passo de Instalação

#### 1. Clonar o Repositório

```bash
git clone <repository-url> jornada-colaborador
cd jornada-colaborador
```

#### 2. Instalar Dependências PHP

```bash
composer install
```

#### 3. Instalar Dependências Node.js

```bash
npm install
```

#### 4. Configurar Ambiente

```bash
# Copiar arquivo de exemplo
copy .env.example .env

# Gerar chave da aplicação
php artisan key:generate
```

#### 5. Configurar Banco de Dados

Edite o arquivo `.env`:

**Para SQLite (Desenvolvimento):**
```env
DB_CONNECTION=sqlite
DB_DATABASE=database.sqlite
```

**Para MySQL (Produção):**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jornada_colaborador
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

#### 6. Criar Banco de Dados (MySQL)

```sql
CREATE DATABASE jornada_colaborador CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### 7. Executar Migrações

```bash
php artisan migrate
```

#### 8. Compilar Assets (Desenvolvimento)

```bash
npm run dev
```

**Ou para produção:**
```bash
npm run build
```

#### 9. Iniciar Servidor de Desenvolvimento

```bash
php artisan serve
```

A aplicação estará disponível em: **http://localhost:8000**

---

## ⚙️ Configuração

### Arquivo `.env`

Principais configurações:

```env
# Aplicação
APP_NAME="Jornada do Colaborador"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000

# Banco de Dados
DB_CONNECTION=sqlite
DB_DATABASE=database.sqlite

# Sessão
SESSION_DRIVER=file
SESSION_LIFETIME=120

# Cache
CACHE_DRIVER=file

# Fila (Opcional)
QUEUE_CONNECTION=sync

# Email (Configurar para produção)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@inmceb.med.br"
MAIL_FROM_NAME="${APP_NAME}"
```

### Configuração de Permissões (Linux/Mac)

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Configuração de Virtual Host (Apache)

```apache
<VirtualHost *:80>
    ServerName jornada.local
    DocumentRoot "C:/xampp/htdocs/jornada-colaborador/public"
    
    <Directory "C:/xampp/htdocs/jornada-colaborador/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### Configuração de Virtual Host (Nginx)

```nginx
server {
    listen 80;
    server_name jornada.local;
    root /var/www/jornada-colaborador/public;
    
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

---

## 📁 Estrutura do Projeto

```
jornada-colaborador/
├── app/                          # Código da aplicação
│   ├── Console/                  # Comandos Artisan
│   │   └── Kernel.php
│   ├── Exceptions/               # Tratamento de exceções
│   │   └── Handler.php
│   ├── Http/                     # Camada HTTP
│   │   ├── Controllers/          # Controllers
│   │   │   ├── Auth/             # Controllers de autenticação
│   │   │   ├── AcompanhamentoExperienciaController.php
│   │   │   ├── IntegracaoColaboradorController.php
│   │   │   ├── UserController.php
│   │   │   └── ProfileController.php
│   │   ├── Middleware/           # Middlewares
│   │   │   ├── EnsureUserRole.php
│   │   │   ├── Authenticate.php
│   │   │   └── ...
│   │   └── Kernel.php            # Kernel HTTP
│   ├── Livewire/                 # Componentes Livewire
│   │   ├── DashboardRh.php
│   │   ├── DashboardGestor.php
│   │   └── DashboardColaborador.php
│   ├── Models/                   # Models Eloquent
│   │   ├── User.php
│   │   ├── Tarefa.php
│   │   ├── AcompanhamentoExperiencia.php
│   │   ├── IntegracaoColaborador.php
│   │   ├── IntegracaoEtapa.php
│   │   └── Notificacao.php
│   ├── Notifications/            # Notificações
│   │   └── IntegracaoEtapaAssinada.php
│   ├── Providers/               # Service Providers
│   │   ├── AppServiceProvider.php
│   │   └── RouteServiceProvider.php
│   └── Services/                 # Services (Lógica de Negócio)
│       ├── WorkflowIntegracaoService.php
│       └── NotificacaoService.php
├── bootstrap/                    # Bootstrap da aplicação
│   ├── app.php
│   └── cache/
├── config/                       # Arquivos de configuração
│   ├── app.php
│   ├── auth.php
│   ├── database.php
│   └── ...
├── database/                     # Banco de dados
│   ├── migrations/               # Migrations
│   │   ├── 2014_10_12_000000_create_users_table.php
│   │   ├── 2024_01_01_000001_create_tarefas_table.php
│   │   ├── 2024_11_14_000001_create_acompanhamento_experiencia_table.php
│   │   ├── 2025_11_17_151907_create_integracao_colaborador_table.php
│   │   └── ...
│   ├── seeders/                  # Seeders
│   │   └── DatabaseSeeder.php
│   └── database.sqlite           # Banco SQLite (dev)
├── public/                       # Ponto de entrada público
│   ├── index.php
│   ├── .htaccess
│   └── ...
├── resources/                    # Recursos
│   ├── css/                      # Estilos
│   │   └── app.css
│   ├── js/                       # JavaScript
│   │   ├── app.js
│   │   └── bootstrap.js
│   └── views/                    # Views Blade
│       ├── layouts/               # Layouts
│       ├── components/            # Componentes
│       ├── livewire/              # Views Livewire
│       ├── acompanhamento-experiencia/
│       ├── integracao-colaborador/
│       └── users/
├── routes/                       # Rotas
│   ├── web.php                   # Rotas web
│   ├── api.php                   # Rotas API (futuro)
│   └── console.php               # Comandos console
├── storage/                      # Armazenamento
│   ├── app/                      # Arquivos da aplicação
│   ├── framework/                 # Cache e sessões
│   └── logs/                      # Logs
├── tests/                         # Testes
│   ├── Feature/
│   └── Unit/
├── vendor/                        # Dependências Composer
├── .env                          # Variáveis de ambiente
├── .env.example                  # Exemplo de .env
├── composer.json                 # Dependências PHP
├── package.json                  # Dependências Node.js
├── vite.config.js               # Configuração Vite
├── tailwind.config.js           # Configuração Tailwind
└── phpunit.xml                   # Configuração PHPUnit
```

---

## 🎯 Funcionalidades Detalhadas

### 1. Sistema de Autenticação

#### Login
- Formulário de login com validação
- Redirecionamento automático baseado em perfil
- "Lembrar-me" (remember me)
- Recuperação de senha via email

#### Perfis de Usuário

**RH (Recursos Humanos)**
- Acesso completo ao sistema
- Criar/editar/excluir usuários
- Criar checklists de integração
- Criar tarefas de acompanhamento de experiência
- Visualizar todos os processos
- Gerenciar notificações

**Gestor**
- Visualizar checklists do seu setor
- Assinar etapas do seu setor (com validação de PIN)
- Visualizar tarefas designadas
- Atualizar status de tarefas
- Visualizar acompanhamentos de experiência designados

**Colaborador**
- Visualizar seus próprios processos
- Assinar declaração de integração
- Visualizar tarefas designadas
- Atualizar status de tarefas

### 2. Checklist de Integração do Colaborador

#### Etapas Padronizadas (23 etapas)

1. **RH** - Recebimento e cadastro inicial
2. **DP** - Documentação pessoal
3. **SESMT** - Segurança do trabalho
4. **TI** - Acesso e equipamentos
5. **GESTORES SETORIAIS** - Apresentação setorial
6. **GESTOR IMEDIATO** - Orientação direta
7. **DIREÇÃO EQUIPE MULTI** - Apresentação institucional
... (e mais 16 etapas específicas)

#### Workflow Automatizado

```
RH cria checklist
    ↓
Etapa 1: RH assina → Envia para DP
    ↓
Etapa 2: DP assina → Envia para SESMT
    ↓
Etapa 3: SESMT assina → Envia para TI
    ↓
... (sequência automática)
    ↓
Última etapa: Colaborador assina declaração
    ↓
Checklist concluído
```

#### Assinatura Eletrônica

- **Método**: PIN alfanumérico (simulação de token A3)
- **Validação**: Formato 4-16 caracteres (letras e números)
- **Segurança**: Validação de permissão por setor
- **Histórico**: Registro completo de assinaturas com timestamp

### 3. Acompanhamento no Período de Experiência

#### Processo em Duas Etapas

**Etapa 1: Criação da Tarefa**
- Dados básicos do colaborador
- Informações do cargo e setor
- Data de término da experiência
- Criação automática da tarefa para o gestor

**Etapa 2: Avaliação Completa**
- 14 fatores de avaliação:
  1. Assiduidade
  2. Pontualidade
  3. Produtividade
  4. Conhecimento do Trabalho
  5. Adaptação ao Trabalho
  6. Adaptação às Normas do INMCEB
  7. Interesse
  8. Iniciativa
  9. Relacionamento com o Gestor
  10. Organização
  11. Senso de Responsabilidade
  12. Planejamento do Trabalho
  13. Liderança
  14. (outros fatores específicos)

- Conceitos: Ótimo (O), Bom (B), Regular (R), Insatisfatório (I)
- Parecer do Supervisor
- Geração de PDF profissional

#### Cálculo Automático de Prazos

- **Prazo de Devolução**: 2 dias úteis após término da experiência
- **Exclusão de Finais de Semana**: Cálculo automático
- **Exibição em Tempo Real**: Atualização dinâmica na interface

### 4. Sistema de Tarefas

#### Funcionalidades

- **CRUD Completo** (apenas RH)
- **Designação**: Para colaboradores ou gestores
- **Prioridades**: Baixa, Média, Alta, Urgente
- **Status**: Pendente, Em Andamento, Concluída, Cancelada
- **Filtros**: Por status, prioridade, data de vencimento
- **Estatísticas**: Dashboard com métricas em tempo real

#### Dashboards por Perfil

**Dashboard RH**
- Lista completa de todas as tarefas
- Modal para criar/editar tarefas
- Estatísticas gerais do sistema
- Filtros avançados

**Dashboard Gestor/Colaborador**
- Apenas tarefas designadas
- Cards informativos
- Filtros por status
- Botões de ação rápida

### 5. Sistema de Notificações

#### Tipos de Notificação

- **Etapa Assinada**: Quando uma etapa é assinada
- **Etapa Enviada**: Quando uma etapa é enviada para próximo setor
- **Movimentação**: Qualquer movimentação importante no workflow
- **Tarefa Criada**: Quando uma nova tarefa é designada

#### Funcionalidades

- Notificações em tempo real
- Marcação como lida/não lida
- Histórico completo
- Link direto para o processo relacionado

---

## 🗄️ Modelos de Dados

### Diagrama de Entidades

```
┌─────────────┐
│    User     │
│─────────────│
│ id          │
│ name        │◄────────┐
│ email       │         │
│ password    │         │
│ role        │         │
│ setor       │         │
└─────────────┘         │
                        │
┌───────────────────────┼──────────────┐
│  Tarefa              │              │
│──────────────────────│──────────────│
│ id                   │              │
│ titulo               │              │
│ descricao            │              │
│ status               │              │
│ prioridade           │              │
│ data_vencimento      │              │
│ criado_por ──────────┘              │
│ designado_para ──────────────────────┘
│ integracao_id ───────┐
└──────────────────────┼──────────────┐
                       │              │
┌──────────────────────┼──────────────┼──────────────┐
│ IntegracaoColaborador│              │              │
│──────────────────────│──────────────│──────────────│
│ id                   │              │              │
│ nome_colaborador     │              │              │
│ cargo                │              │              │
│ setor_lotacao        │              │              │
│ data_integracao      │              │              │
│ gestor_id ───────────┘              │              │
│ solicitante_id ─────────────────────┘              │
│ colaborador_id ────────────────────────────────────┘
│ status               │
└──────────────────────┼──────────────┐
                       │              │
┌──────────────────────┼──────────────┼──────────────┐
│ IntegracaoEtapa      │              │              │
│──────────────────────│──────────────│──────────────│
│ id                   │              │              │
│ integracao_id ───────┘              │              │
│ etapa_nome           │              │              │
│ setor_responsavel    │              │              │
│ realizado            │              │              │
│ responsavel_id ─────────────────────┘              │
│ setor_destino_id ──────────────────────────────────┘
│ status_workflow      │
│ historico_workflow   │
└──────────────────────┼──────────────┐
                       │              │
┌──────────────────────┼──────────────┼──────────────┐
│ AcompanhamentoExperiencia          │              │
│──────────────────────│──────────────│──────────────│
│ id                   │              │              │
│ nome_colaborador     │              │              │
│ gestor_id ───────────┘              │              │
│ solicitante_id ─────────────────────┘              │
│ colaborador_id ────────────────────────────────────┘
│ data_termino_experiencia            │
│ data_devolucao_rh    │              │
│ (14 fatores avaliação)              │
│ status               │              │
└──────────────────────┼──────────────┘
                       │
┌──────────────────────┼──────────────┐
│ Notificacao          │              │
│──────────────────────│──────────────│
│ id                   │              │
│ user_id ─────────────┘              │
│ titulo               │              │
│ mensagem             │              │
│ tipo                 │              │
│ lida                 │              │
│ integracao_id ──────────────────────┘
└──────────────────────┘
```

### Relacionamentos Principais

#### User (Usuário)
```php
// Relacionamentos
hasMany(Tarefa::class, 'criado_por')        // Tarefas criadas
hasMany(Tarefa::class, 'designado_para')    // Tarefas designadas
hasMany(Notificacao::class)                 // Notificações
belongsToMany(IntegracaoColaborador::class) // Integrações (gestor/solicitante)
```

#### Tarefa
```php
belongsTo(User::class, 'criado_por')        // Criador (RH)
belongsTo(User::class, 'designado_para')     // Designado
belongsTo(IntegracaoColaborador::class)      // Checklist relacionado
```

#### IntegracaoColaborador
```php
belongsTo(User::class, 'solicitante_id')    // RH solicitante
belongsTo(User::class, 'gestor_id')          // Gestor imediato
belongsTo(User::class, 'colaborador_id')     // Colaborador
hasMany(IntegracaoEtapa::class)             // Etapas do checklist
hasMany(Tarefa::class)                      // Tarefas relacionadas
```

#### IntegracaoEtapa
```php
belongsTo(IntegracaoColaborador::class)     // Checklist pai
belongsTo(User::class, 'responsavel_id')     // Responsável pela etapa
belongsTo(User::class, 'setor_anterior_id')  // Setor anterior (workflow)
belongsTo(User::class, 'setor_destino_id')   // Setor destino (workflow)
```

---

## 🔒 Segurança

### Medidas de Segurança Implementadas

#### 1. Autenticação e Autorização

- **Laravel Breeze**: Sistema de autenticação robusto
- **Sanctum**: API token authentication (preparado para futuro)
- **Middleware de Roles**: Proteção de rotas por perfil
- **Password Hashing**: Bcrypt com salt automático

#### 2. Validação de Entrada

- **Validação de Formulários**: Regras validadas no backend
- **Sanitização**: Limpeza automática de inputs
- **CSRF Protection**: Tokens em todos os formulários
- **SQL Injection Prevention**: Eloquent ORM com prepared statements

#### 3. Assinatura Eletrônica

- **Validação de PIN**: Formato alfanumérico (4-16 caracteres)
- **Validação de Permissão**: Apenas gestores do setor podem assinar
- **Histórico de Assinaturas**: Rastreabilidade completa
- **Timestamp**: Registro de data/hora de cada assinatura

#### 4. Proteção de Rotas

```php
// Exemplo de proteção
Route::middleware(['auth', 'role:rh'])->group(function () {
    Route::resource('users', UserController::class);
});
```

#### 5. Headers de Segurança

- **XSS Protection**: Headers automáticos do Laravel
- **Content Security Policy**: Configurável via middleware
- **HTTPS Enforcement**: Recomendado para produção

### Recomendações de Segurança para Produção

1. **HTTPS Obrigatório**: Configurar SSL/TLS
2. **Rate Limiting**: Implementar limites de requisições
3. **Logging de Auditoria**: Registrar todas as ações críticas
4. **Backup Regular**: Estratégia de backup automatizada
5. **Atualizações**: Manter dependências atualizadas
6. **Firewall**: Configurar firewall do servidor
7. **Tokens A3 Reais**: Integrar com hardware de token físico

---

## 🛣️ API e Rotas

### Rotas Principais

#### Autenticação
```
GET  /login                    - Formulário de login
POST /login                    - Processar login
POST /logout                   - Logout
GET  /forgot-password          - Recuperar senha
POST /reset-password           - Resetar senha
```

#### Dashboards
```
GET  /dashboard                - Redireciona por perfil
GET  /dashboard/rh            - Dashboard RH
GET  /dashboard/gestor         - Dashboard Gestor
GET  /dashboard/colaborador    - Dashboard Colaborador
```

#### Usuários (Apenas RH)
```
GET    /users                  - Listar usuários
GET    /users/create           - Formulário criar
POST   /users                  - Criar usuário
GET    /users/{id}/edit        - Formulário editar
PUT    /users/{id}             - Atualizar usuário
DELETE /users/{id}             - Excluir usuário
```

#### Checklist de Integração
```
GET    /integracao-colaborador              - Listar checklists
GET    /integracao-colaborador/create       - Formulário criar
POST   /integracao-colaborador              - Criar checklist
GET    /integracao-colaborador/{id}         - Ver checklist
PUT    /integracao-colaborador/{id}/etapa/{etapaId}/update - Assinar etapa
POST   /integracao-colaborador/{id}/assinar-colaborador    - Assinar declaração
POST   /integracao-colaborador/{id}/etapa/{etapaId}/receber - Receber etapa
```

#### Acompanhamento de Experiência
```
GET    /acompanhamento-experiencia                    - Listar
GET    /acompanhamento-experiencia/create-inicial     - Etapa 1
POST   /acompanhamento-experiencia/store-inicial      - Salvar etapa 1
GET    /acompanhamento-experiencia/{id}/preencher     - Etapa 2
POST   /acompanhamento-experiencia/{id}/save          - Salvar etapa 2
GET    /acompanhamento-experiencia/{id}               - Ver formulário
GET    /acompanhamento-experiencia/{id}/pdf           - Gerar PDF
```

#### Tarefas (via Livewire)
```
# Rotas gerenciadas pelo componente Livewire
# Ações disponíveis:
- Criar tarefa
- Editar tarefa
- Excluir tarefa
- Atualizar status
- Filtrar tarefas
```

### Listar Todas as Rotas

```bash
php artisan route:list
```

---

## 🧪 Desenvolvimento

### Comandos Úteis

#### Artisan Commands

```bash
# Servidor de desenvolvimento
php artisan serve

# Limpar cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Migrations
php artisan migrate                 # Executar migrations
php artisan migrate:rollback         # Reverter última migration
php artisan migrate:refresh          # Rollback + migrate
php artisan migrate:fresh            # Drop todas + migrate
php artisan migrate:status           # Status das migrations

# Criar arquivos
php artisan make:controller NomeController
php artisan make:model NomeModel
php artisan make:migration create_nome_table
php artisan make:livewire NomeComponent
php artisan make:middleware NomeMiddleware

# Listar rotas
php artisan route:list

# Tinker (Console interativo)
php artisan tinker

# Otimizar para produção
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### NPM Commands

```bash
# Desenvolvimento (watch mode)
npm run dev

# Produção (build otimizado)
npm run build

# Instalar dependências
npm install
```

### Estrutura de Desenvolvimento

#### Adicionar Nova Funcionalidade

1. **Criar Migration**
   ```bash
   php artisan make:migration create_nova_tabela_table
   ```

2. **Criar Model**
   ```bash
   php artisan make:model NovaTabela
   ```

3. **Criar Controller**
   ```bash
   php artisan make:controller NovaTabelaController
   ```

4. **Criar Views**
   ```bash
   # Criar diretório em resources/views/
   ```

5. **Adicionar Rotas**
   ```php
   // routes/web.php
   Route::resource('nova-tabela', NovaTabelaController::class);
   ```

6. **Executar Migration**
   ```bash
   php artisan migrate
   ```

### Debugging

#### Logs

```bash
# Ver logs em tempo real
tail -f storage/logs/laravel.log

# Windows PowerShell
Get-Content storage/logs/laravel.log -Wait -Tail 50
```

#### Tinker (Console Interativo)

```bash
php artisan tinker

# Exemplos:
User::count()
Tarefa::where('status', 'pendente')->get()
$user = User::find(1)
$user->tarefasDesignadas
```

### Testes

```bash
# Executar testes
php artisan test

# Com cobertura
php artisan test --coverage
```

---

## 🚢 Deploy em Produção

### Checklist de Deploy

#### 1. Preparação do Servidor

- [ ] PHP 8.1+ instalado
- [ ] Composer instalado
- [ ] Node.js instalado
- [ ] Banco de dados configurado
- [ ] Servidor web configurado (Apache/Nginx)
- [ ] SSL/TLS configurado
- [ ] Firewall configurado

#### 2. Configuração da Aplicação

```bash
# 1. Clonar repositório
git clone <repository-url> /var/www/jornada-colaborador
cd /var/www/jornada-colaborador

# 2. Instalar dependências
composer install --optimize-autoloader --no-dev
npm install
npm run build

# 3. Configurar ambiente
cp .env.example .env
php artisan key:generate

# 4. Configurar .env para produção
# APP_ENV=production
# APP_DEBUG=false
# DB_* (configurar banco de dados)

# 5. Executar migrations
php artisan migrate --force

# 6. Otimizar aplicação
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 7. Configurar permissões
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### 3. Configuração do Servidor Web

**Apache (.htaccess já incluído)**
```apache
# Verificar se mod_rewrite está habilitado
# Verificar se AllowOverride está configurado
```

**Nginx**
```nginx
server {
    listen 80;
    server_name jornada.inmceb.med.br;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name jornada.inmceb.med.br;
    
    ssl_certificate /path/to/cert.pem;
    ssl_certificate_key /path/to/key.pem;
    
    root /var/www/jornada-colaborador/public;
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

#### 4. Configuração de Backup

```bash
# Script de backup automático (cron)
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/jornada-colaborador"
mkdir -p $BACKUP_DIR

# Backup do banco de dados
mysqldump -u usuario -psenha jornada_colaborador > $BACKUP_DIR/db_$DATE.sql

# Backup dos arquivos
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/jornada-colaborador

# Manter apenas últimos 7 dias
find $BACKUP_DIR -type f -mtime +7 -delete
```

#### 5. Monitoramento

- **Logs**: Monitorar `storage/logs/laravel.log`
- **Performance**: Configurar APM (Application Performance Monitoring)
- **Uptime**: Monitorar disponibilidade do serviço
- **Backups**: Verificar execução regular dos backups

### Variáveis de Ambiente de Produção

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://jornada.inmceb.med.br

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jornada_colaborador
DB_USERNAME=usuario_producao
DB_PASSWORD=senha_forte_aqui

SESSION_DRIVER=database
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis

MAIL_MAILER=smtp
MAIL_HOST=smtp.inmceb.med.br
MAIL_PORT=587
MAIL_USERNAME=noreply@inmceb.med.br
MAIL_PASSWORD=senha_email
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@inmceb.med.br
MAIL_FROM_NAME="Jornada do Colaborador"
```

---

## 🔧 Troubleshooting

### Problemas Comuns

#### 1. Erro: "Class 'X' not found"

**Solução:**
```bash
composer dump-autoload
php artisan clear-compiled
php artisan optimize
```

#### 2. Erro: "SQLSTATE[HY000] [2002] No connection could be made"

**Solução:**
- Verificar se o banco de dados está rodando
- Verificar credenciais no `.env`
- Verificar se o arquivo SQLite existe (se usando SQLite)

#### 3. Erro: "419 Page Expired" (CSRF)

**Solução:**
```bash
php artisan config:clear
php artisan cache:clear
```

#### 4. Assets não carregam (CSS/JS)

**Solução:**
```bash
npm run build
php artisan view:clear
```

#### 5. Permissões negadas no storage

**Solução (Linux/Mac):**
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### 6. Migrations não executam

**Solução:**
```bash
php artisan migrate:fresh
# OU
php artisan migrate:rollback --step=1
php artisan migrate
```

### Logs e Debug

```bash
# Ver último erro
tail -n 100 storage/logs/laravel.log

# Limpar logs
> storage/logs/laravel.log

# Habilitar debug temporariamente
# .env: APP_DEBUG=true
```

---

## 🤝 Contribuindo

### Processo de Contribuição

1. **Fork** o repositório
2. **Crie** uma branch para sua feature (`git checkout -b feature/nova-funcionalidade`)
3. **Commit** suas mudanças (`git commit -m 'Adiciona nova funcionalidade'`)
4. **Push** para a branch (`git push origin feature/nova-funcionalidade`)
5. **Abra** um Pull Request

### Padrões de Código

- **PSR-12**: Seguir padrões PSR-12 para PHP
- **Nomenclatura**: 
  - Classes: PascalCase
  - Métodos/Variáveis: camelCase
  - Constantes: UPPER_SNAKE_CASE
- **Comentários**: Documentar métodos públicos
- **Testes**: Adicionar testes para novas funcionalidades

### Estrutura de Commits

```
tipo(escopo): descrição curta

Descrição detalhada (opcional)

Fixes #123
```

**Tipos:**
- `feat`: Nova funcionalidade
- `fix`: Correção de bug
- `docs`: Documentação
- `style`: Formatação
- `refactor`: Refatoração
- `test`: Testes
- `chore`: Manutenção

---

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

---

## 📞 Suporte

Para suporte, entre em contato:

- **Email**: ti@inmceb.med.br
- **Documentação**: Consulte os arquivos `.md` na raiz do projeto
- **Issues**: Abra uma issue no repositório para reportar bugs

---

## 🙏 Agradecimentos

- **Laravel Framework** - Framework PHP robusto e elegante
- **Livewire** - Componentes reativos sem JavaScript complexo
- **Tailwind CSS** - Framework CSS utilitário
- **DomPDF** - Geração de PDFs
- **Comunidade Laravel** - Suporte e recursos

---

**Desenvolvido com ❤️ para o INMCEB**

*Última atualização: 2025*
