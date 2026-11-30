# Sistema Seguro de Chamados

Aplicacao web simples em PHP e MySQL desenvolvida como MVP da atividade final.

## Requisitos

- PHP 8 com extensoes PDO e PDO_MySQL
- MySQL ou MariaDB
- Servidor local (Apache/XAMPP ou PHP Built-in Server)

## Instalacao

1. Configure o banco em `config/database.php`.
2. Execute o MySQL e confirme que o usuario pode criar o banco `chamados`.
3. Inicie o servidor a partir da raiz:

   `php -S localhost:8080 -t public`

4. Em outro terminal, inicialize os dados:

   `php sql/seed.php`

5. Abra `http://localhost:8080`.

## Usuarios ficticios

| Usuario | Perfil | E-mail | Senha |
|---|---|---|---|
| Carlos | Funcionario | carlos@empresa.local | 123456 |
| Mariana | Funcionario | mariana@empresa.local | 123456 |
| Roberto | Administrador | roberto@empresa.local | 123456 |

## Estrutura

- `public/`: paginas acessiveis pelo navegador
- `includes/`: sessao, seguranca e layout compartilhado
- `config/database.php`: configuracao do banco
- `sql/schema.sql`: criacao das tabelas
- `sql/seed.php`: banco de dados e dados ficticios
