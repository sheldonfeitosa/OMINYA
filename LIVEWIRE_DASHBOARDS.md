# Dashboards com Livewire

## ✅ Implementação Completa

Sistema de dashboards interativos implementado com Livewire para os três perfis de usuários.

## 📋 Funcionalidades Implementadas

### Dashboard RH (Admin)
- ✅ Criar novas tarefas
- ✅ Editar tarefas existentes
- ✅ Excluir tarefas
- ✅ Visualizar todas as tarefas do sistema
- ✅ Designar tarefas para Colaboradores ou Gestores
- ✅ Estatísticas gerais (Total, Pendentes, Em Andamento, Concluídas)
- ✅ Modal de formulário para criar/editar tarefas
- ✅ Tabela com todas as tarefas e informações detalhadas

### Dashboard Gestor
- ✅ Visualizar apenas suas tarefas designadas
- ✅ Filtrar tarefas por status
- ✅ Atualizar status das tarefas (Iniciar, Concluir)
- ✅ Estatísticas pessoais
- ✅ Visualização em cards com informações completas

### Dashboard Colaborador
- ✅ Visualizar apenas suas tarefas designadas
- ✅ Filtrar tarefas por status
- ✅ Atualizar status das tarefas (Iniciar, Concluir)
- ✅ Estatísticas pessoais
- ✅ Visualização em cards com informações completas

## 🗄️ Estrutura de Dados

### Tabela: tarefas
- `id` - ID da tarefa
- `titulo` - Título da tarefa
- `descricao` - Descrição detalhada
- `status` - Status (pendente, em_andamento, concluida, cancelada)
- `prioridade` - Prioridade (baixa, media, alta, urgente)
- `data_vencimento` - Data limite para conclusão
- `criado_por` - ID do usuário RH que criou
- `designado_para` - ID do usuário designado (Colaborador ou Gestor)
- `observacoes` - Observações adicionais
- `created_at` / `updated_at` - Timestamps

## 🚀 Como Usar

### 1. Instalar Dependências

```bash
composer install
npm install
```

### 2. Executar Migrações

```bash
php artisan migrate
```

### 3. Compilar Assets (Opcional)

```bash
npm run dev
# ou para produção
npm run build
```

### 4. Iniciar o Servidor

```bash
php artisan serve
```

## 📁 Estrutura de Arquivos

### Componentes Livewire
- `app/Livewire/DashboardRh.php` - Componente do dashboard RH
- `app/Livewire/DashboardGestor.php` - Componente do dashboard Gestor
- `app/Livewire/DashboardColaborador.php` - Componente do dashboard Colaborador

### Views Livewire
- `resources/views/livewire/dashboard-rh.blade.php` - View do dashboard RH
- `resources/views/livewire/dashboard-gestor.blade.php` - View do dashboard Gestor
- `resources/views/livewire/dashboard-colaborador.blade.php` - View do dashboard Colaborador

### Models
- `app/Models/Tarefa.php` - Model da tarefa com relacionamentos e métodos auxiliares
- `app/Models/User.php` - Model do usuário com relacionamentos de tarefas

### Migrations
- `database/migrations/2024_01_01_000001_create_tarefas_table.php` - Migration da tabela de tarefas

## 🎯 Funcionalidades Detalhadas

### RH - Criar Tarefa
1. Clicar em "Nova Tarefa"
2. Preencher formulário:
   - Título (obrigatório)
   - Descrição (opcional)
   - Prioridade (Baixa, Média, Alta, Urgente)
   - Data de Vencimento (opcional)
   - Designar para (Colaborador ou Gestor)
   - Observações (opcional)
3. Salvar tarefa

### RH - Editar Tarefa
1. Clicar em "Editar" na tarefa desejada
2. Modal abre com dados preenchidos
3. Modificar campos necessários
4. Salvar alterações

### RH - Excluir Tarefa
1. Clicar em "Excluir" na tarefa
2. Confirmar exclusão
3. Tarefa é removida do sistema

### Gestor/Colaborador - Gerenciar Tarefas
1. Visualizar tarefas designadas
2. Filtrar por status (opcional)
3. Atualizar status:
   - "Iniciar" - Muda status para "Em Andamento"
   - "Concluir" - Muda status para "Concluída"

## 🎨 Recursos Visuais

- **Cores de Prioridade:**
  - Baixa: Verde
  - Média: Amarelo
  - Alta: Laranja
  - Urgente: Vermelho

- **Cores de Status:**
  - Pendente: Cinza
  - Em Andamento: Azul
  - Concluída: Verde
  - Cancelada: Vermelho

- **Indicadores:**
  - Tarefas vencidas aparecem com fundo vermelho claro
  - Badges coloridos para prioridade e status
  - Ícones SVG para estatísticas

## 📊 Estatísticas

### RH
- Total de tarefas no sistema
- Tarefas pendentes
- Tarefas em andamento
- Tarefas concluídas

### Gestor/Colaborador
- Total de minhas tarefas
- Tarefas pendentes
- Tarefas em andamento
- Tarefas concluídas

## 🔒 Permissões

- **RH:** Pode criar, editar e excluir qualquer tarefa
- **Gestor:** Pode visualizar e atualizar apenas suas tarefas designadas
- **Colaborador:** Pode visualizar e atualizar apenas suas tarefas designadas

## 🛠️ Próximas Melhorias Possíveis

1. Sistema de notificações
2. Comentários nas tarefas
3. Anexos de arquivos
4. Histórico de alterações
5. Relatórios em PDF
6. Gráficos e métricas avançadas
7. Busca e filtros avançados
8. Exportação de dados

