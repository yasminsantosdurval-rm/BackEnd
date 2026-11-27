## Parte A: Questões Teóricas de Fixação

 ## 1. Evolução Arquitetural:

Na construção do MVC artesanal, aprendi a separar o código em Model, View e Controller. Isso facilitou o entendimento do Laravel, pois ele também utiliza essa organização, mas já possui várias ferramentas prontas.

## 2. A Nova Arquitetura do Laravel 11:

No Laravel 11, a estrutura foi simplificada, com menos arquivos de configuração. O novo ponto central de configuração fica no arquivo bootstrap/app.php.

 ## 3. Padrão 12-Factor App:

Porque deixar senhas diretamente no código pode expor informações importantes, principalmente quando o projeto é enviado para o Git. O arquivo .env guarda essas configurações separadas do código da aplicação.

## 4. O Papel da APP_KEY:

Alterar a APP_KEY pode fazer com que dados criptografados anteriormente não possam mais ser acessados. Isso pode causar problemas com sessões, cookies e informações dos usuários.

## 5. Isolamento de Diretórios:

Porque a pasta public/ contém os arquivos que podem ser acessados pelo navegador. Se o servidor apontar para a raiz do projeto, arquivos importantes, como configurações e informações sensíveis, podem ficar expostos.

## 6. Artisan CLI:

O comando php arquivo.php executa diretamente um arquivo PHP. Já o php artisan permite executar comandos próprios do Laravel, como criar controllers, gerar migrations e iniciar o servidor de desenvolvimento.

## 7. O Arquivo .env.example:

Porque ele serve como modelo para configurar o ambiente de cada desenvolvedor. Assim, todos conseguem saber quais variáveis precisam configurar sem compartilhar senhas ou dados privados.

## 8. Motor de Templates Blade:

A diretiva {{ $variavel }} protege contra XSS, pois transforma caracteres especiais em texto. Já {!! $variavel !!} exibe o conteúdo sem essa proteção, podendo permitir a execução de códigos maliciosos.

## 9. Responsabilidade do Controller:

Porque o Controller deve receber as requisições e organizar o fluxo da aplicação. Manter os métodos curtos facilita a leitura, a manutenção e evita misturar consultas SQL e regras de negócio no mesmo lugar.

## 10. A Ferramenta Tinker:

O comando php artisan tinker abre um ambiente interativo para testar códigos PHP e recursos do Laravel. Ele ajuda a testar consultas, criar objetos e verificar informações sem precisar criar um arquivo separado para cada teste.


## Parte B.

## exercicio 1
![alt text](image-1.png)
**Exercício 1 – Criação do método setores()**

Foi criado o método `setores()` no arquivo `AtivoController.php`, responsável por retornar informações dos três principais setores da fábrica: Usinagem, Estamparia e Montagem Robótica. Os dados incluem a quantidade de máquinas e a eficiência média de cada setor, sendo apresentados no formato JSON.

![alt text](image-2.png)
**Exercício 1 – Registro da rota de setores**

Foi registrada a rota GET `/setores` no arquivo `routes/web.php`, vinculando o endereço ao método `setores()` do `AtivoController`. A rota recebeu o nome `ativos.setores` e permite consultar os dados dos setores da fábrica em formato JSON.

![alt text](image-3.png)
**Exercício 1 – Teste da rota de setores**

Foi realizado o teste da rota `/setores` no navegador. A aplicação retornou corretamente os dados dos três setores da fábrica em formato JSON, incluindo a quantidade de máquinas e a eficiência média de cada setor.

## exercicio 2.
![alt text](image-4.png)
**Exercício 2 – Criação de comando Artisan personalizado**

Foi criado o comando personalizado `senai:status` no arquivo `routes/console.php`. Ele apresenta o nome da plataforma, o ambiente ativo da aplicação e a quantidade simulada de ativos operacionais diretamente no terminal.

## exercicio 3.
![alt text](image-5.png)
**Exercício 3 – Método de detalhamento de ativos**

Foi criado o método `detalhar()` no `AtivoController.php`, responsável por consultar um ativo através do código de patrimônio. O método valida o formato do código, retorna os detalhes técnicos dos ativos simulados e apresenta respostas HTTP 400 ou 404 quando necessário.

![alt text](image-6.png)
Teste da rota dinâmica /ativos/{codigo} utilizando o código PAT-001. A aplicação localizou o equipamento e retornou seus dados técnicos em formato JSON.

![alt text](image-7.png)
Teste da rota dinâmica /ativos/{codigo} utilizando o código PAT-999. Como o equipamento não foi encontrado, a aplicação retornou uma mensagem de erro em JSON com status HTTP 404.

## exercicio 4.
![alt text](image-8.png)
Utilização do Laravel Tinker para consultar o fuso horário da aplicação, instanciar o modelo Ativo e verificar sua conversão para array por meio do método toArray().

## exercicio 5.
![alt text](image-9.png)
Implementação e teste da rota /healthz, responsável por verificar o estado da aplicação e retornar informações sobre o tempo de atividade e o consumo de memória em formato JSON.