# TaskFlow - Arquitetura de estudo

TaskFlow e um projeto pequeno para praticar Laravel 12 e Filament 4 com padroes usados em sistemas internos.

## Camadas

- Models Eloquent: `User`, `Project`, `Task`, `Comment`.
- Enums: centralizam valores fixos de status, prioridade e perfil.
- Policies: definem permissoes entre administrador e colaborador.
- Resources Filament: entregam CRUD, filtros, busca, ordenacao e relatorios operacionais.
- Widgets Filament: exibem indicadores e grafico de tarefas por status.
- Notifications: avisam atribuicao e vencimento proximo usando fila.
- Command: `taskflow:notify-due-soon` procura tarefas proximas do vencimento.
- Factories e Seeders: criam massa de dados para estudo.

## Decisoes

- Enums evitam strings soltas no codigo e deixam labels/cores em um unico lugar.
- Policies mantem regra de permissao fora dos resources.
- O painel usa Filament para reduzir boilerplate e destacar conceitos de CRUD profissional.
- Notificacoes implementam `ShouldQueue` para ensinar processamento assincrono.
- Comentarios ficam em tabela separada para preservar historico completo por tarefa.

## Relatorios

Os relatorios estao na tabela de tarefas por meio de filtros:

- tarefas por usuario: filtro Responsavel;
- tarefas por projeto: filtro Projeto;
- tarefas atrasadas: filtro Atrasadas.

## Acesso inicial

- Admin: `admin@taskflow.test`
- Senha: `password`
- Colaborador: `colaborador@taskflow.test`
- Senha: `password`

## Banco de dados

O `.env.example` esta configurado para MySQL com o banco `taskflow`. Para PostgreSQL, troque `DB_CONNECTION` para `pgsql`, ajuste a porta para `5432` e informe usuario/senha. O arquivo `.env` local ficou com SQLite apenas para permitir validacao imediata neste ambiente sem depender de um servidor MySQL rodando.
