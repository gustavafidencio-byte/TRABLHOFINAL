# Medidas de seguranca

| Requisito | Implementacao |
|---|---|
| Senhas | `password_hash()` no cadastro/seed e `password_verify()` no login |
| Paginas privadas | `exigirLogin()` em todas as paginas privadas |
| Permissoes | `exigirAdmin()` nas paginas administrativas |
| SQL Injection | PDO e parametros preparados |
| XSS | `escapar()` antes de mostrar dados no HTML |
| IDOR | consulta ou atualizacao exige o usuario ou o perfil administrador |
| CSRF | token aleatorio de sessao em formularios e validacao no POST |
| Sessao | regeneracao apos login e limpeza/invalidação apos logout |
| Validacao | obrigatoria no servidor para todos os formularios |
| Escalonamento | cadastro publico fixa `funcionario`; nenhum campo de perfil e aceito |

Os botoes podem ser ocultados pela interface, mas as regras continuam sendo validadas nos arquivos PHP que processam os dados.
