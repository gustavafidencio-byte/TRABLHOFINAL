# Planejamento

## MVP

O MVP permite cadastro e login de funcionarios, criacao de chamados, consulta propria, painel com indicadores e administracao por um usuario administrador.

## Backlog

1. Banco de dados com usuarios e chamados.
2. Cadastro, login, sessao e logout.
3. Criacao e painel de chamados.
4. Visualizacao protegida por propriedade.
5. Edicao e exclusao apenas em status pendente.
6. Resposta e mudanca de status pelo administrador.
7. Auditoria de IDOR, CSRF, XSS, SQL Injection e privilegios.
8. Testes finais e documentacao.

## Decisoes

- PHP foi escolhido por ser simples e atender aos requisitos da disciplina.
- PDO com consultas preparadas separa dados dos comandos SQL.
- Sessao PHP guarda apenas o ID, nome e perfil do usuario.
- O perfil funcionario no cadastro publico e codificado no servidor e nao vem do formulario.
- A propriedade do chamado e verificada no back-end.
- `password_hash()` gera hashes seguros e `password_verify()` valida senhas.
