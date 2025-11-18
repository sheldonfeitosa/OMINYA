# Sistema de Dashboards com Livewire

## 🎯 Visão Geral

Sistema completo de gerenciamento de tarefas implementado com **Livewire** para criar dashboards interativos e dinâmicos para três perfis de usuários.

## ✨ Funcionalidades Principais

### 👔 Dashboard RH (Administrador)
- **Criar Tarefas:** Formulário modal para criar novas tarefas
- **Editar Tarefas:** Edição completa de tarefas existentes
- **Excluir Tarefas:** Remoção de tarefas com confirmação
- **Visualizar Todas:** Lista completa de todas as tarefas do sistema
- **Designar Tarefas:** Atribuir tarefas para Colaboradores ou Gestores
- **Estatísticas:** Painel com métricas gerais do sistema
- **Filtros:** Visualização organizada em tabela

### 👨‍💼 Dashboard Gestor
- **Minhas Tarefas:** Visualização apenas das tarefas designadas
- **Filtros por Status:** Filtrar tarefas pendentes, em andamento, concluídas
- **Atualizar Status:** Botões para iniciar e concluir tarefas
- **Estatísticas Pessoais:** Métricas individuais
- **Cards Informativos:** Visualização em cards com todas as informações

### 👤 Dashboard Colaborador
- **Minhas Tarefas:** Visualização apenas das tarefas designadas
- **Filtros por Status:** Filtrar tarefas por status
- **Atualizar Status:** Botões para iniciar e concluir tarefas
- **Estatísticas Pessoais:** Métricas individuais
- **Cards Informativos:** Visualização em cards com todas as informações

## 🚀 Instalação e Configuração

### 1. Instalar Dependências

```bash
# Instalar dependências PHP
composer install

# Instalar dependências Node.js
npm install
```

### 2. Configurar Banco de Dados

Edite o arquivo `.env` com suas credenciais de banco de dados.

### 3. Executar Migrações

```bash
php artisan migrate
```

### 4. Compilar Assets (Opcional)

```bash
# Desenvolvimento
npm run dev

# Produção
npm run build
```

### 5. Iniciar Servidor

```bash
php artisan serve
```

## 📊 Estrutura de Dados

### Model: Tarefa

```php
- id
- titulo (string, obrigatório)
- descricao (text, opcional)
- status (enum: pendente, em_andamento, concluida, cancelada)
- prioridade (enum: baixa, media, alta, urgente)
- data_vencimento (date, opcional)
- criado_por (foreign key -> users.id)
- designado_para (foreign key -> users.id)
- observacoes (text, opcional)
- timestamps
```

### Relacionamentos

- `Tarefa::criador()` - Usuário RH que criou a tarefa
- `Tarefa::designado()` - Usuário designado para a tarefa
- `User::tarefasCriadas()` - Tarefas criadas pelo RH
- `User::tarefasDesignadas()` - Tarefas designadas para o usuário

## 🎨 Interface do Usuário

### Recursos Visuais

- **Cores de Prioridade:**
  - 🟢 Baixa: Verde claro
  - 🟡 Média: Amarelo
  - 🟠 Alta: Laranja
  - 🔴 Urgente: Vermelho

- **Cores de Status:**
  - ⚪ Pendente: Cinza
  - 🔵 Em Andamento: Azul
  - 🟢 Concluída: Verde
  - 🔴 Cancelada: Vermelho

- **Indicadores Especiais:**
  - Tarefas vencidas aparecem com fundo vermelho claro
  - Badges coloridos para identificação rápida
  - Ícones SVG para melhor visualização

## 🔐 Permissões e Segurança

### RH (Administrador)
- ✅ Criar qualquer tarefa
- ✅ Editar qualquer tarefa
- ✅ Excluir qualquer tarefa
- ✅ Visualizar todas as tarefas

### Gestor
- ✅ Visualizar apenas suas tarefas
- ✅ Atualizar status de suas tarefas
- ❌ Não pode criar, editar ou excluir tarefas

### Colaborador
- ✅ Visualizar apenas suas tarefas
- ✅ Atualizar status de suas tarefas
- ❌ Não pode criar, editar ou excluir tarefas

## 📝 Como Usar

### RH - Criar uma Nova Tarefa

1. Acesse o Dashboard RH
2. Clique no botão "+ Nova Tarefa"
3. Preencha o formulário:
   - **Título:** Nome da tarefa (obrigatório)
   - **Descrição:** Detalhes da tarefa (opcional)
   - **Prioridade:** Selecione a prioridade
   - **Data de Vencimento:** Data limite (opcional)
   - **Designar para:** Selecione Colaborador ou Gestor
   - **Observações:** Notas adicionais (opcional)
4. Clique em "Criar Tarefa"

### RH - Editar uma Tarefa

1. Na lista de tarefas, clique em "Editar"
2. O modal abre com os dados preenchidos
3. Modifique os campos desejados
4. Clique em "Atualizar Tarefa"

### RH - Excluir uma Tarefa

1. Na lista de tarefas, clique em "Excluir"
2. Confirme a exclusão
3. A tarefa será removida permanentemente

### Gestor/Colaborador - Gerenciar Tarefas

1. Acesse seu dashboard
2. Visualize suas tarefas designadas
3. Use o filtro para ver tarefas por status (opcional)
4. Para iniciar uma tarefa:
   - Clique no botão "Iniciar"
   - Status muda para "Em Andamento"
5. Para concluir uma tarefa:
   - Clique no botão "Concluir"
   - Status muda para "Concluída"

## 🛠️ Componentes Livewire

### DashboardRh
- Localização: `app/Livewire/DashboardRh.php`
- View: `resources/views/livewire/dashboard-rh.blade.php`
- Funcionalidades: CRUD completo de tarefas

### DashboardGestor
- Localização: `app/Livewire/DashboardGestor.php`
- View: `resources/views/livewire/dashboard-gestor.blade.php`
- Funcionalidades: Visualização e atualização de status

### DashboardColaborador
- Localização: `app/Livewire/DashboardColaborador.php`
- View: `resources/views/livewire/dashboard-colaborador.blade.php`
- Funcionalidades: Visualização e atualização de status

## 📈 Estatísticas Disponíveis

### RH (Sistema Completo)
- Total de tarefas
- Tarefas pendentes
- Tarefas em andamento
- Tarefas concluídas

### Gestor/Colaborador (Pessoais)
- Total de minhas tarefas
- Minhas tarefas pendentes
- Minhas tarefas em andamento
- Minhas tarefas concluídas

## 🎯 Próximas Melhorias Sugeridas

1. **Sistema de Notificações**
   - Notificar quando nova tarefa é designada
   - Alertas de tarefas próximas ao vencimento

2. **Comentários**
   - Adicionar comentários nas tarefas
   - Histórico de comunicação

3. **Anexos**
   - Upload de arquivos relacionados
   - Documentos de referência

4. **Relatórios**
   - Exportação em PDF
   - Gráficos e métricas avançadas

5. **Busca Avançada**
   - Buscar por título, descrição
   - Filtros múltiplos

6. **Histórico**
   - Log de alterações
   - Timeline de atividades

## 📚 Documentação Adicional

- [Laravel Livewire](https://laravel-livewire.com/docs)
- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS](https://tailwindcss.com/docs)

## 🐛 Solução de Problemas

### Livewire não está funcionando
- Certifique-se de que `@livewireStyles` está no `<head>`
- Certifique-se de que `@livewireScripts` está antes de `</body>`
- Execute `php artisan livewire:publish --config` se necessário

### Assets não compilam
- Execute `npm install` novamente
- Limpe o cache: `php artisan cache:clear`
- Verifique se o Vite está rodando: `npm run dev`

### Erro de permissão
- Verifique se o usuário está autenticado
- Confirme que o middleware `auth` está aplicado nas rotas
- Verifique os relacionamentos no model

## 📞 Suporte

Para dúvidas ou problemas, consulte a documentação oficial do Laravel e Livewire.

