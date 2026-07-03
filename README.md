# Sistema de Votação de Jogos

Sistema web para votação de jogos com autenticação de usuários e administradores, desenvolvido em PHP com MySQL.

## Objetivo

Permitir que usuários votem (like/dislike) em jogos cadastrados por administradores, com sistema completo de autenticação e cadastro de jogos com imagens.

## Funcionalidades

- Autenticação de usuários (login e cadastro)
- Autenticação de administradores
- Cadastro de jogos com nome, descrição e upload de 2 imagens
- Sistema de votação com like/dislike por jogo
- Impedimento de voto duplicado por usuário
- Sessões para controle de acesso
- Hash SHA-256 para senhas

## Tecnologias

- PHP 8+
- MySQL
- HTML5
- CSS3

## Arquitetura

Aplicação monolítica em PHP com HTML embutido. Utiliza sessões para autenticação e MySQL para persistência.

```
├── projeto_votacao_jogos/
│   ├── includes/
│   │   └── conexao.php           # Conexão com MySQL
│   ├── uploads/                  # Imagens dos jogos
│   ├── index.php                 # Página inicial / login
│   ├── login_admin.php           # Login do administrador
│   ├── login_usuario.php         # Login do usuário
│   ├── cadastro_jogo.php         # Cadastro de jogos (admin)
│   ├── cadastro_usuario.php      # Cadastro de usuários (admin)
│   ├── votar.php                 # Página de votação
│   ├── logout.php                # Logout
│   └── .gitignore
├── projeto_votacao_jogos.sql     # Script de criação do banco
├── Diagrama DER - Workbench.pdf  # Modelo entidade-relacionamento
├── Levantamento de Requisitos.pdf
└── README.md
```

## Instalação

1. Certifique-se de ter PHP e MySQL instalados.
2. Execute o script SQL para criar o banco:

```bash
mysql -u root -p < projeto_votacao_jogos.sql
```

3. Configure a conexão em `projeto_votacao_jogos/includes/conexao.php`:

```php
$host = "localhost";
$usuario = "seu_usuario";
$senha = "sua_senha";
$banco = "votacao_jogos";
```

4. (Opcional) Altere o admin padrão no SQL ou crie um novo diretamente no banco.

## Execução

```bash
php -S localhost:8000 -t projeto_votacao_jogos
```

Acesse `http://localhost:8000` no navegador.

### Credenciais padrão

- **Admin:** admin@votacao.com / admin123
- **Usuário:** crie uma conta em "Cadastrar Usuário" (após login admin)

## Estrutura do Banco

```sql
admin       -- administradores do sistema
usuarios    -- usuários votantes
jogos       -- jogos cadastrados (nome, descricao, imagem1, imagem2)
avaliacoes  -- votos (like/dislike) vinculados a usuário e jogo
```

## Conhecimentos demonstrados

- Programação web com PHP e MySQL
- Autenticação com sessões
- Hash de senhas (SHA-256)
- Upload e gerenciamento de imagens
- Consultas SQL com JOINs e subconsultas
- Prevenção de SQL Injection
- Controle de duplicidade de votos
- Experiência do usuário (feedback visual de voto realizado)

## Melhorias futuras

- Implementar prepared statements (maior segurança)
- Adicionar ranking de jogos por votos
- Melhorar interface com framework CSS (Bootstrap/Tailwind)
- Adicionar recuperação de senha
- Paginação de jogos
- Dashboard com estatísticas de votação
- Tema responsivo

## Licença

MIT
