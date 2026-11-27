## Parte A: Questões Teóricas de Fixação

## 1. Semântica RESTful:

Porque o método GET deve ser usado apenas para consultar informações, e não para excluir dados. Se a exclusão fosse feita por GET, robôs de busca poderiam acessar o link automaticamente e acabar excluindo informações sem a intenção do usuário.

## 2. Idempotência:

Idempotência significa que executar a mesma requisição várias vezes produz o mesmo resultado final. O PUT é idempotente porque atualizar um registro várias vezes com os mesmos dados não altera o resultado. Já o POST pode criar vários registros iguais se for enviado mais de uma vez.

## 3. Resource Controllers:

O comando php artisan make:controller --resource gera sete ações:
- index: Exibe a lista de registros.
- create: Exibe o formulário de cadastro.
- store: Salva um novo registro.
- show: Exibe os detalhes de um registro.
- edit: Exibe o formulário de edição.
- update: Atualiza um registro existente.
- destroy: Exclui um registro.

## 4. Injeção de Dependências:

O Service Container do Laravel identifica que o método precisa de um objeto Request e cria essa instância automaticamente, entregando-a ao controller. Assim, não precisamos usar new Request() manualmente.

## 5. Method Spoofing:

Os formulários HTML convencionais aceitam apenas os métodos GET e POST. Para contornar isso, o Laravel utiliza o Method Spoofing, permitindo simular requisições PUT e DELETE através de campos ocultos, como @method('PUT') e @method('DELETE').

## 6. Ataques CSRF:

É um ataque em que um site malicioso tenta fazer o usuário executar uma ação em outro site sem perceber. A diretiva @csrf gera um token de segurança que o Laravel verifica para confirmar se a requisição é legítima.

## 7. Constraints de Rota:

Servem para limitar os formatos de valores que uma rota pode receber. Por exemplo, whereNumber('id') aceita apenas números e whereAlphaNumeric('codigo') aceita letras e números. Quando o formato não corresponde à restrição, o Laravel retorna erro 404 (página não encontrada).

## 8. Rotas Nomeadas:

Duas vantagens são:
- Facilidade de manutenção: Se o endereço da rota mudar, não precisamos alterar todos os links manualmente.
- Organização: O código fica mais fácil de entender e evita erros ao escrever endereços diretamente nas views.

## 9. Single Responsibility no Controller:

Porque o controller deve cuidar principalmente de receber as requisições e direcionar as ações. Manter a validação simples ajuda a deixar o código organizado, facilita a manutenção e evita funções muito grandes. Validações mais complexas podem ficar em Form Requests.

## 10. A Ferramenta route:list:

O comando php artisan route:list mostra todas as rotas cadastradas na aplicação, incluindo os métodos HTTP, endereços, nomes e controllers responsáveis. Isso ajuda a equipe a consultar, organizar, documentar e verificar os endpoints disponíveis no sistema.

## Parte B.

1. Rota de contratos por cliente e ano
Foi criada uma rota GET com os parâmetros cliente e ano. O identificador do cliente aceita apenas números e o ano exige exatamente quatro dígitos.
- URI: /clientes/{cliente}/contratos/{ano}
- Nome: clientes.contratos
- Controller: ClienteController@contratosPorAno
Teste realizado: /clientes/1/contratos/2026

Resposta observada:
{
  "cliente_id": 1,
  "ano": 2026,
  "mensagem": "Consulta de contratos realizada."
}
Observação: nesta atividade, a resposta é demonstrativa. Ela confirma o recebimento dos parâmetros, mas não consulta uma tabela real de contratos.
2. Resource de fornecedores
Foi registrada a rota de fornecedores somente com as ações index e show.
- GET /fornecedores
- GET /fornecedores/{fornecedore}
Testes realizados:

GET /fornecedores
{"mensagem":"Lista de fornecedores."}
GET /fornecedores/1
{"fornecedor_id":1}
3. Origem da requisição
Foi implementado o método origemRequisicao(Request $request), que retorna o IP e o User-Agent da requisição.
- URI: /clientes/origem
- Nome: clientes.origem
Resultado observado no ambiente local: IP 127.0.0.1 e informações do navegador no campo user_agent.
4. Grupo de rotas administrativas e auditoria
Foi criado um grupo com prefixo admin e nome admin.. A rota de auditoria retorna a quantidade de clientes com status ATIVO.
- URI: /admin/auditoria/clientes
- Nome: admin.auditoria.clientes
- Controller: ClienteController@auditoriaClientes
Resultado observado após excluir o cliente de teste:
{"total_ativos":0}
O total zero ocorreu porque o único cliente cadastrado para o teste foi excluído ao validar a funcionalidade DELETE.
5. Alteração do status do cliente
Foi criada uma rota PATCH para alternar o status do cliente entre ATIVO e SUSPENSO.
- URI: /clientes/{id}/status
- Nome: clientes.status
- Controller: ClienteController@alterarStatus
O método localiza o cliente, verifica o status atual e salva o status oposto.
CRUD de clientes
As operações de clientes foram testadas no navegador:
- Create: cadastro de cliente.
- Read: listagem e visualização da ficha técnica.
- Update: edição da razão social.
- Delete: exclusão do cliente.
- PATCH: alteração do status entre ATIVO e SUSPENSO.
Evidências dos testes
As imagens abaixo registram as telas observadas durante a execução da atividade.
1. Listagem inicial de clientes

2. Formulário de cadastro

3. Cliente cadastrado com sucesso

4. Status alterado para suspenso

5. Ficha técnica com dados atualizados

6. Cliente excluído com sucesso

7. Consulta da origem da requisição

Como executar o projeto
1. Abra o terminal na pasta do projeto Laravel.
2. Instale as dependências, caso ainda não estejam instaladas:
   composer install
3. Configure o arquivo .env com os dados do banco de dados utilizado no ambiente.
4. Gere a chave da aplicação, se necessário:
   php artisan key:generate
5. Execute as migrations, se o banco estiver configurado e as migrations da atividade estiverem prontas:
   php artisan migrate
6. Inicie o servidor local:
   php artisan serve
7. Consulte as rotas registradas:
   php artisan route:list
Considerações finais
A atividade permitiu praticar a definição de rotas, o uso de controllers resource, a passagem e validação de parâmetros, a injeção de dependência com Request, a proteção CSRF e o uso dos métodos HTTP adequados. Também foram realizados testes das operações CRUD e das rotas específicas propostas nos exercícios.