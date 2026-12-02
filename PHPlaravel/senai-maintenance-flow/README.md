
# SENAI Maintenance Flow

## Sobre o projeto

O SENAI Maintenance Flow é um sistema web desenvolvido durante as atividades de Programação Back-End do SENAI. O objetivo do projeto é facilitar o gerenciamento de equipamentos industriais e ordens de serviço de manutenção.

O sistema foi desenvolvido utilizando Laravel 11, PHP, Blade e PostgreSQL, aplicando os conhecimentos trabalhados durante as aulas.

## Desenvolvimento do projeto

O desenvolvimento começou com a criação de um projeto Laravel 11, seguido pela configuração da conexão com o banco de dados PostgreSQL.

Após a configuração inicial, foram criadas as migrations responsáveis pela estrutura das tabelas de equipamentos e ordens de serviço.

Também foram desenvolvidos os Models para representar os dados e estabelecer o relacionamento entre equipamentos e ordens de serviço.

Em seguida, foram criados os Controllers responsáveis pelas operações do sistema e configuradas as rotas para conectar as funcionalidades às páginas.

## Banco de dados

Foi utilizado o PostgreSQL para armazenar as informações do sistema.

Foram criadas duas tabelas principais:

- **equipamentos:** armazena TAG, nome, setor, criticidade e status dos equipamentos.
- **ordens_servico:** armazena código, título, equipamento relacionado, tipo, prioridade, status, técnico responsável, data de abertura e prazo limite.

A tabela de ordens de serviço possui relacionamento com equipamentos por meio do campo `equipamento_id`.

## Funcionalidades desenvolvidas

### Dashboard

Foi criada uma página principal com indicadores que apresentam informações sobre os equipamentos e as ordens de serviço.

Também foi implementada uma tabela com as ordens mais recentes.

### Gerenciamento de equipamentos

Foram desenvolvidas as funcionalidades de:

- Cadastro de equipamentos.
- Listagem dos equipamentos.
- Edição das informações.
- Exclusão de equipamentos.
- Identificação por TAG.
- Definição de criticidade e status.

### Gerenciamento de ordens de serviço

Foram implementadas as seguintes funcionalidades:

- Cadastro de ordens de serviço.
- Geração automática de códigos.
- Associação de ordens aos equipamentos.
- Definição de tipo e prioridade.
- Controle de status.
- Identificação do técnico responsável.
- Definição de datas de abertura e prazo.
- Visualização dos detalhes da ordem.
- Edição e exclusão de registros.
- Busca por código ou título.
- Filtro por status.
- Botão para limpar os filtros.

## Estrutura e recursos do Blade

Durante o desenvolvimento, foram utilizados recursos do Blade para organizar e reutilizar partes das páginas.

Foram criados:

- Layout mestre compartilhado entre as páginas.
- Componente de alertas.
- Componente de prioridade.
- Componente de status.
- Componente de cartões de indicadores.
- Partial para a barra de filtros.

Também foram utilizados recursos como:

- `@extends` e `@section` para organização das páginas.
- `@include` para reutilização de partes das views.
- `@props` para receber propriedades nos componentes.
- `@forelse` e `@empty` para tratamento de listagens vazias.
- `$loop` para identificação e alternância das linhas das tabelas.
- `@push` e `@stack` para organização de scripts.
- Escape automático do Blade para proteção contra execução de conteúdo HTML e JavaScript inserido nos campos.

## Validações e testes realizados

Durante a finalização do projeto, foram executados oito testes de validação técnica:

**Teste 1 - Renderização do painel principal**

Foi verificado o redirecionamento da página inicial para o Dashboard e a apresentação dos cartões de indicadores.

**Teste 2 - Layout mestre compartilhado**

Foi testada a navegação entre Dashboard, Equipamentos e Ordens de Serviço, verificando a utilização do layout compartilhado e a identificação da rota atual.

**Teste 3 - Laço e alternância de linhas com $loop**

Foi verificada a alternância das cores das linhas na tabela de equipamentos e a identificação do primeiro registro.

**Teste 4 - Tratamento de lista vazia**

Foi testado o filtro com um status inexistente para verificar a apresentação da mensagem definida no bloco `@empty`.

**Teste 5 - Proteção contra XSS**

Foi testada a inserção de conteúdo semelhante a uma tag `<script>` no título de uma ordem de serviço. O conteúdo foi tratado como texto, sem execução do script no navegador.

**Teste 6 - Inspeção das views compiladas**

Foi verificado o diretório `storage/framework/views`, onde ficam armazenados os arquivos PHP compilados pelo Blade.

**Teste 7 - Limpeza do cache**

Foi executado o comando `php artisan view:clear` para limpar as views compiladas e verificar sua geração novamente ao acessar o sistema.

**Teste 8 - Injeção dinâmica de scripts**

Foi verificada a utilização de `@push` e `@stack` na ficha técnica da ordem de serviço, incluindo o posicionamento do script de impressão no layout.

## Registros do desenvolvimento

As imagens abaixo registram algumas das funcionalidades implementadas e testadas durante o desenvolvimento.

### Listagem de ordens de serviço

![alt text](docs/imagens/ordens-listagem.webp)

### Exclusão de ordem de serviço

![alt text](docs/imagens/ordem-excluida.webp)

### Edição de equipamento

![alt text](docs/imagens/equipamento-editado.webp)

## Considerações finais

O desenvolvimento do SENAI Maintenance Flow permitiu aplicar na prática os conhecimentos de Laravel 11, PHP, PostgreSQL, Models, Controllers, rotas, migrations e Blade.

Durante a atividade, foram trabalhados conceitos de organização de código, relacionamento entre tabelas, operações CRUD, reutilização de componentes, validação de dados e segurança.

Ao final, foi desenvolvido um sistema funcional para gerenciamento de equipamentos e ordens de serviço, com as funcionalidades implementadas e os testes de validação técnica realizados.

