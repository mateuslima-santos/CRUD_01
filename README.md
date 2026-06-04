# CRUD_01 - Sistema de Login Simples

## Objetivo da aplicação

Este projeto apresenta um sistema web simples em PHP com autenticação por sessão, cadastro de novos usuários, listagem dos registros salvos no banco de dados e exclusão de usuários cadastrados.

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
- `public/home.php`: área interna acessível após o login, com cadastro de novos usuários e mensagens de retorno da exclusão.
- `public/logout.php`: encerramento da sessão e retorno para a tela de login.
- `public/delete_user.php`: rotina responsável por excluir um usuário existente.
- `public/components/table.php`: componente responsável por listar os usuários cadastrados e oferecer a ação de exclusão.

## Funcionamento geral do código

O fluxo começa em `index.php`, onde o usuário informa `usuario` e `senha`. Os dados são comparados com os registros da tabela `usuarios` por meio de uma consulta SQL. Quando a autenticação é bem-sucedida, a aplicação grava o nome do usuário na sessão e redireciona para `public/home.php`.

Na página `home.php`, o usuário autenticado pode cadastrar novos registros, que são inseridos na mesma tabela do banco. Em seguida, o componente `public/components/table.php` executa uma consulta para exibir todos os usuários cadastrados em forma de tabela.

A exclusão foi adicionada diretamente na listagem. Cada linha da tabela agora exibe um formulário com o identificador do usuário. Ao clicar em "Excluir", o sistema envia uma requisição `POST` para `public/delete_user.php`, valida a sessão, confirma o identificador recebido e executa o comando `DELETE` no banco de dados. Depois disso, o usuário é redirecionado de volta para `home.php` com uma mensagem de retorno.

O arquivo `logout.php` encerra a sessão atual e devolve o usuário para a tela de login.

## Como a exclusão foi implementada

A exclusão foi construída em três partes:

1. A tabela passou a exibir uma coluna de ações com um formulário por linha.
2. A página `public/delete_user.php` recebe o `id` do usuário, valida o valor e executa a remoção.
3. A página `public/home.php` exibe a mensagem de retorno enviada pela rotina de exclusão.

Trecho principal da ação na tabela:

```php
<form method="POST" action="delete_user.php" onsubmit="return confirm('Tem certeza de que deseja excluir este usuário?');">
    <input type="hidden" name="id" value="<?php echo $linha['id']; ?>">
    <button type="submit">Excluir</button>
</form>
```

Trecho principal da rotina de exclusão:

```php
$idUsuario = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if($idUsuario){
    $sql = "DELETE FROM usuarios WHERE id = $idUsuario";
    $conn->query($sql);
}
```

## Arquivos alterados durante o desenvolvimento

- `public/delete_user.php`
- `public/components/table.php`
- `public/home.php`
- `infra/db/connect.php`
- `README.md`

## Trechos importantes do código utilizados

- `session_start()` para manter o controle de autenticação.
- `filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT)` para validar o identificador recebido.
- `DELETE FROM usuarios WHERE id = $idUsuario` para remover o registro desejado.
- `header("Location: home.php")` para devolver o usuário à listagem após a exclusão.
- `onsubmit="return confirm(...)"` para reduzir exclusões acidentais.

## Dificuldades encontradas e soluções adotadas

- O arquivo de conexão imprimia uma saída de depuração (`console.log`) após conectar ao banco. Isso podia interferir no uso de `header()` na rota de exclusão. A solução foi remover essa saída e deixar a conexão silenciosa.
- A exclusão precisava preservar a proteção por sessão. Por isso, a nova rota foi protegida com a mesma verificação usada na área interna.
- Foi necessário usar `POST` em vez de link direto para tornar a ação mais controlada e reduzir exclusões involuntárias.

## Como a funcionalidade poderia ser implementada

Se a exclusão precisasse ser recriada em outro ponto da aplicação, a mesma abordagem poderia ser reaproveitada:

- adicionar um botão ou formulário de exclusão na listagem;
- criar uma rota PHP dedicada para remover o registro;
- validar a sessão antes de executar a ação;
- validar o `id` recebido antes de montar a consulta SQL;
- redirecionar para a área principal após a operação.

## Quais arquivos precisariam ser modificados

- `public/components/table.php`
- `public/delete_user.php`
- `public/home.php`
- `infra/db/connect.php`, caso houvesse qualquer saída antes de `header()`
- `README.md`, para registrar a nova funcionalidade

## Qual seria a lógica necessária para realizar a exclusão

1. O usuário clica no botão de exclusão na tabela.
2. O formulário envia o `id` do registro por `POST`.
3. A página de exclusão confirma se o usuário está autenticado.
4. O `id` é validado como número inteiro.
5. O comando `DELETE` é executado no banco.
6. O sistema salva uma mensagem de retorno e redireciona para a listagem.

## Pesquisas, testes e tentativas realizadas

- Foi feita a análise da estrutura existente para localizar o melhor ponto de integração da nova ação.
- Foi testada a ideia de reutilizar o componente de tabela para incluir a coluna de ações.
- Foi criada uma rota dedicada para evitar misturar a lógica de exclusão com o cadastro.
- Foram executadas verificações de sintaxe com `C:\xampp\php\php.exe -l` nos arquivos alterados.
- Durante a implementação, identificou-se que qualquer saída anterior ao `header()` poderia prejudicar o redirecionamento. Isso levou ao ajuste do arquivo de conexão.

## Principais aprendizados obtidos durante a análise

- Uso de sessões para controlar acesso a páginas restritas.
- Estrutura básica de um fluxo de login com PHP e MySQL.
- Reutilização de arquivos de conexão para centralizar o acesso ao banco.
- Separação de responsabilidades entre página principal, componentes e infraestrutura.
- Entendimento do papel de consultas SQL em operações de inserção, listagem e exclusão.
- Importância de manter comentários e documentação em português claro e correto.

## Observação

Este projeto é intencionalmente simples e didático. Ele serve como base de estudo para entender autenticação, cadastro, listagem e exclusão de dados, sem incluir camadas adicionais de segurança ou validação avançada.
