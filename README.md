# Vault

Sistema web de controle financeiro pessoal com cadastro, login, receitas, despesas, saldo, histórico, organização e assistente de IA.

## Tecnologias

- PHP 8+
- MySQL
- HTML, CSS e JavaScript

## Recursos

- Dashboard com gráfico de receitas e despesas.
- Tela separada para novos lançamentos.
- Histórico com pesquisa, filtro, edição e exclusão.
- Central de organização com acesso às áreas do sistema.
- Central de ajuda com FAQ e assistente financeiro.

O assistente funciona localmente e usa os dados reais de saldo, receitas e despesas do usuário. Para conectar um provedor externo de IA no futuro, use uma variável de ambiente no servidor; nunca coloque chaves diretamente no JavaScript.

## Configuração

1. Crie o banco `vault_db` no MySQL.
2. Execute o arquivo `schema.sql` para criar as tabelas.
3. Ajuste host, usuário e senha em `config/db.php`.

## Executar localmente

Na raiz do projeto, use:

```powershell
php -d opcache.enable=0 -S 127.0.0.1:8091 -t .
```

Abra `http://127.0.0.1:8091/src/views/home.php` no navegador.

O parâmetro `opcache.enable=0` é necessário nesta instalação do PHP para evitar o erro de OPcache/ASLR durante o servidor de desenvolvimento.

## Login externo e recuperação

O checkbox **Lembrar-me** mantém a sessão por 30 dias usando token armazenado com hash no banco. O link de recuperação usa token de uso único com validade de uma hora; em ambiente local o link aparece na própria tela após informar o e-mail.

Para ativar Google e Apple, configure no ambiente do servidor `GOOGLE_CLIENT_ID`, `GOOGLE_REDIRECT_URI`, `APPLE_CLIENT_ID` e `APPLE_REDIRECT_URI`. Os callbacks devem apontar para `src/public/oauth.php`; as credenciais nunca devem ser colocadas no JavaScript ou no repositório.
