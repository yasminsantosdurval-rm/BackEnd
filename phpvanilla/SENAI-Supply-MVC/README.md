# SENAI Supply MVC

## 1. Sobre o projeto

O SENAI Supply é um sistema de gerenciamento de estoque desenvolvido em PHP, utilizando o padrão MVC e banco de dados PostgreSQL.

O sistema permite consultar produtos, registrar entradas e saídas de estoque e controlar o acesso dos usuários de acordo com seus perfis.

## 2. Tecnologias utilizadas

- PHP
- PostgreSQL
- PDO
- Composer
- HTML
- Arquitetura MVC

## 3. Estrutura do projeto

```text
SENAI-Supply-MVC/
├── config/
│   └── database.ini
├── database/
│   └── schema.sql
├── logs/
│   └── app.log
├── public/
│   └── index.php
├── src/
│   ├── Controllers/
│   ├── Core/
│   ├── Models/
│   └── Views/
├── composer.json
└── README.md
```

## 4. Arquitetura MVC

O projeto utiliza MVC para organizar o código:

- **Models:** responsáveis pela comunicação com o banco de dados.
- **Views:** responsáveis pela apresentação das informações.
- **Controllers:** recebem as requisições e controlam as ações do sistema.
- **Core:** contém as classes principais de funcionamento.

## 5. Composer e PSR-4

O Composer é utilizado para carregar automaticamente as classes do projeto.

O padrão PSR-4 relaciona o namespace `App\` com a pasta `src/`.

Para atualizar o carregamento automático:

```bash
composer dump-autoload
```

## 6. Banco de dados

O projeto utiliza PostgreSQL.

O arquivo `config/database.ini` contém os dados de conexão.

As tabelas utilizadas são:

- `usuarios`
- `produtos`
- `movimentacoes`

A conexão é realizada utilizando PDO.

## 7. Controle de acesso

O sistema possui três perfis:

- **Administrador:** possui acesso administrativo.
- **Gestor:** pode consultar os produtos.
- **Almoxarife:** pode consultar produtos e registrar movimentações.

## 8. Segurança

Foram utilizadas medidas de segurança:

- Senhas armazenadas com hash.
- Verificação de senha com `password_verify()`.
- Proteção CSRF nos formulários POST.
- Regeneração do ID da sessão após o login.
- Cookies de sessão com `HttpOnly` e `SameSite`.
- Controle de acesso por perfil.
- Consultas preparadas com PDO.

## 9. Movimentações de estoque

O sistema permite registrar entradas e saídas.

As movimentações utilizam transações do banco de dados para manter a atualização do estoque e o registro da movimentação na mesma operação.

O sistema também impede que o estoque fique negativo.

## 10. Logs

Os registros do sistema são armazenados em:

```text
logs/app.log
```

O arquivo registra informações sobre operações e erros.

## 11. Como executar

1. Instale PHP e PostgreSQL.
2. Configure a conexão no arquivo `config/database.ini`.
3. Instale as dependências do Composer.
4. Gere o autoload:

```bash
composer dump-autoload
```

5. Inicie o servidor na pasta principal:

```bash
php -S localhost:8000 -t public
```

6. Acesse:

```text
http://localhost:8000/login
```

## 12. Testes realizados

- Login como administrador.
- Consulta de produtos.
- Registro de entrada no estoque.
- Registro de saída no estoque.
- Consulta de produtos pelo gestor.
- Bloqueio de movimentações para o gestor.
- Registro de movimentações pelo almoxarife.
- Bloqueio de acesso aos produtos sem login.
