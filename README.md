# CRUD_01 - Sistema de Login Simples

## Nome do projeto

CRUD_01 - Sistema de Login Simples

## Objetivo do sistema

O objetivo deste projeto é demonstrar um fluxo didático de autenticação, cadastro, pesquisa, edição e exclusão de usuários em PHP com MySQL, utilizando componentes reutilizáveis para tornar o código mais organizado e fácil de manter.

## Tecnologias utilizadas

- PHP
- MySQL
- MySQLi
- HTML
- CSS
- SQL
- Sessões do PHP

## Estrutura das pastas

- `index.php`: tela de login e validação inicial do acesso.
- `infra/db/connect.php`: configuração e abertura da conexão com o banco.
- `infra/db/script.sql`: criação do banco, da tabela `usuarios` e do usuário inicial.
- `public/home.php`: área interna com cadastro, pesquisa e listagem de usuários.
- `public/editar.php`: tela de edição de usuário.
- `public/excluir.php`: tela de confirmação em duas etapas para exclusão.
- `public/delete_user.php`: execução da exclusão após confirmação.
- `public/logout.php`: encerramento da sessão.
- `public/components/bootstrap.php`: inicialização da sessão, conexão com o banco e helpers.
- `public/components/auth_guard.php`: verificação de acesso autenticado.
- `public/components/flash.php`: mensagens temporárias de sucesso e erro.
- `public/components/page-header.php`: cabeçalho padronizado das páginas.
- `public/components/page-footer.php`: rodapé padronizado das páginas.
- `public/components/table.php`: listagem dos usuários com ações.
- `public/assets/css/style.css`: estilização visual do sistema.

## Funcionalidades do sistema

- Login com validação de credenciais.
- Controle de acesso por sessão nas páginas internas.
- Cadastro de novos usuários.
- Validação de campos obrigatórios.
- Confirmação de senha no cadastro.
- Verificação de usuário duplicado.
- Senhas armazenadas com `password_hash`.
- Listagem de usuários com senha oculta.
- Pesquisa de usuários por nome.
- Ordenação automática da listagem.
- Edição de usuários.
- Exclusão em duas etapas:
  - clique em `Excluir`;
  - tela de confirmação;
  - remoção definitiva apenas após o POST de confirmação.
- Mensagens amigáveis de sucesso e erro.
- Interface com CSS para melhorar a leitura e a organização visual.

## Melhorias implementadas

- Modularização da sessão, conexão, cabeçalho, rodapé e mensagens.
- Padronização visual com layout mais limpo e responsivo.
- Proteção das rotas internas por sessão.
- Validação de campos obrigatórios no login, cadastro e edição.
- Confirmação de senha ao cadastrar e editar.
- Bloqueio de usuário duplicado no cadastro e na edição.
- Ocultação da senha na listagem.
- Pesquisa de usuários por nome.
- Confirmação em duas etapas para exclusão.
- Uso de consultas preparadas para reduzir riscos de injeção de SQL.

## Explicação geral do funcionamento

O fluxo começa em `index.php`, onde o usuário informa seu nome e senha. Se os dados forem válidos, a sessão é iniciada e o sistema redireciona para `public/home.php`.

Na área interna, `home.php` permite cadastrar novos usuários e pesquisar os registros já existentes. A listagem é exibida pelo componente `public/components/table.php`, que consulta o banco e apresenta os dados em uma tabela organizada.

Ao clicar em `Excluir`, o sistema abre `public/excluir.php`, que mostra uma tela de confirmação. Apenas depois da confirmação explícita o arquivo `public/delete_user.php` executa a remoção no banco.

O arquivo `public/editar.php` permite alterar o nome do usuário e, se desejado, atualizar a senha também.

## Como a exclusão foi implementada

A exclusão foi dividida em duas etapas para evitar remoções acidentais:

1. A listagem envia o usuário selecionado para `public/excluir.php`.
2. Essa página carrega os dados do registro e apresenta uma confirmação visual.
3. Somente após o POST de confirmação `public/delete_user.php` executa o `DELETE`.

Trechos importantes usados na implementação:

```php
$idUsuario = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
```

```php
<form method="POST" action="delete_user.php" class="actions-row">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $usuario['id'], ENT_QUOTES, 'UTF-8'); ?>">
    <button class="button button-danger" type="submit">Confirmar exclusão</button>
</form>
```

```php
$stmtExclusao = $conn->prepare('DELETE FROM usuarios WHERE id = ?');
```

## Arquivos alterados durante o desenvolvimento

- `index.php`
- `infra/db/connect.php`
- `infra/db/script.sql`
- `public/home.php`
- `public/delete_user.php`
- `public/excluir.php`
- `public/editar.php`
- `public/logout.php`
- `public/components/bootstrap.php`
- `public/components/auth_guard.php`
- `public/components/flash.php`
- `public/components/page-header.php`
- `public/components/page-footer.php`
- `public/components/table.php`
- `public/assets/css/style.css`

## Dificuldades encontradas e soluções adotadas

- Foi necessário substituir a antiga duplicação de `session_start()`, `include` do banco e cabeçalho HTML por componentes compartilhados.
- A exclusão não podia ocorrer diretamente ao clicar no botão. A solução foi usar uma tela intermediária de confirmação antes do `DELETE`.
- A saída de depuração da conexão poderia interferir em redirecionamentos. Ela foi removida e a conexão passou a ficar silenciosa.
- O cadastro precisava ficar mais seguro. A solução foi usar validação de campos, conferência de senha, verificação de duplicidade e hash de senha.

## Instruções para execução do sistema

1. Abra o XAMPP e inicie o serviço do MySQL.
2. Importe ou execute o arquivo `infra/db/script.sql` no banco `sistema_simples_m1`.
3. Confirme se o usuário e a senha do banco em `infra/db/connect.php` estão corretos para o seu ambiente local.
4. Acesse o projeto pelo navegador em `http://localhost/atividades/CRUD_01/index.php`.
5. Faça login com:
   - usuário: `admin`
   - senha: `123`

## Observação

Este projeto é didático e foi organizado para facilitar leitura, manutenção e estudo. Ele pode servir como base para evoluções futuras, como paginação, filtros mais avançados, proteção CSRF e tratamento de erros mais completo.
