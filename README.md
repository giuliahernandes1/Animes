# 🎬 Catálogo de Animes

Sistema web desenvolvido em **PHP**, **MySQL**, **HTML5** e **CSS3** para gerenciamento de estúdios de animação e catálogo de animes, seguindo identidade visual inspirada na estética *Neo-Tokyo Cyberpunk*.

---

## 📋 Funcionalidades

- **Autenticação e Controle de Acesso:** Tela de login com validação segura de senha (`password_verify`), proteção de sessão (`verifica_login.php`) e logout.
- **Gerenciamento de Estúdios (CRUD):**
  - Cadastro, listagem, edição e exclusão de estúdios (nome, ano de fundação, país e logotipo).
  - Upload de imagens (JPG, JPEG e PNG até 5 MB) com redimensionamento automático via biblioteca **PHP GD** (máx. `300x300` px) preservando transparência em PNG.
  - Integridade referencial: bloqueia a exclusão de estúdios que possuam animes vinculados.
- **Gerenciamento de Animes (CRUD):**
  - Cadastro, listagem, edição e exclusão de animes vinculados a um estúdio (título, estúdio, gênero, temporadas, link do trailer no YouTube, sinopse e imagem de capa).
  - Validação de URL do YouTube por expressão regular e redimensionamento automático de capas (máx. `400x600` px).
  - Remoção automática de arquivos de imagem antigos ao editar ou excluir registros.
- **Biblioteca de Animes e Filtros:**
  - Busca combinada por palavra-chave (título ou sinopse), estúdio e gênero.
  - Preservação dos filtros aplicados ao editar ou excluir um registro diretamente pela biblioteca.

---

## 🗂️ Estrutura de Pastas

```text
catalogo_animes/
├── css/
│   └── estilo.css              # Folha de estilos principal (CSS3)
├── imagens/                    # Plano de fundo e ícones da interface
├── uploads/
│   ├── capas/                  # Capas dos animes enviadas pelo sistema
│   └── estudios/               # Logotipos dos estúdios enviados pelo sistema
├── biblioteca.php              # Listagem geral com filtros combinados
├── conexao.php                 # Configuração da conexão com o banco MySQL
├── excluir_anime.php           # Processamento de exclusão de animes
├── funcoes_anime.php           # Funções auxiliares, validações e upload GD
├── gerenciar_animes.php        # CRUD de animes
├── gerenciar_estudios.php      # CRUD de estúdios
├── importar_banco.php          # Script de criação inicial do banco (uso único)
├── index.php                   # Menu principal do sistema
├── login.php                   # Tela e autenticação de login
├── logout.php                  # Encerramento de sessão
├── verifica_login.php          # Proteção das páginas restritas
└── README.md                   # Documentação do projeto
