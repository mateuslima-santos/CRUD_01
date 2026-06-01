# CRUD_01 - Sistema de Login Simples

## Objetivo da aplicação

Este projeto apresenta um sistema web simples em PHP com autenticação por sessão, cadastro de novos usuários e listagem dos registros salvos no banco de dados.

## Tecnologias utilizadas

- PHP
- MySQL
- HTML
- SQL
- MySQLi
- Sessões do PHP

## Estrutura básica dos arquivos

- `index.php`: tela de login e validação inicial do usuário.
- `infra/db/connect.php`: configuração e abertura da conexão com o banco de dados.
- `infra/db/script.sql`: criação do banco, da tabela `usuarios` e inserção do usuário inicial.
- `public/home.php`: área interna acessível após o login, com cadastro de novos usuários.
- `public/logout.php`: encerramento da sessão e retorno para a tela de login.
- `public/components/table.php`: componente responsável por listar os usuários cadastrados.

## Funcionamento geral do código

O fluxo começa em `index.php`, onde o usuário informa `usuario` e `senha`. Os dados são comparados com os registros da tabela `usuarios` por meio de uma consulta SQL. Quando a autenticação é bem-sucedida, a aplicação grava o nome do usuário na sessão e redireciona para `public/home.php`.

Na página `home.php`, o usuário autenticado pode cadastrar novos registros, que são inseridos na mesma tabela do banco. Em seguida, o componente `public/components/table.php` executa uma consulta para exibir todos os usuários cadastrados em forma de tabela.

O arquivo `logout.php` encerra a sessão atual e devolve o usuário para a tela de login.

## Principais aprendizados obtidos durante a análise

- Uso de sessões para controlar acesso a páginas restritas.
- Estrutura básica de um fluxo de login com PHP e MySQL.
- Reutilização de arquivos de conexão para centralizar o acesso ao banco.
- Separação de responsabilidades entre página principal, componentes e infraestrutura.
- Entendimento do papel de consultas SQL em operações de inserção e listagem.
- Importância de manter comentários e documentação em português claro e correto.

## Observação

Este projeto é intencionalmente simples e didático. Ele serve como base de estudo para entender autenticação, cadastro e listagem de dados, sem incluir camadas adicionais de segurança ou validação avançada.
