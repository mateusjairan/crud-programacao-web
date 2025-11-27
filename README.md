# Gerenciador da Empresa

Este é um sistema de gerenciamento web desenvolvido para facilitar a administração de empresas, permitindo o controle de clientes, funcionários e tarefas. O sistema possui controle de acesso com níveis de permissão (Administrador e Funcionário).

## Tecnologias Utilizadas

*   **Backend:** PHP (Vanilla)
*   **Banco de Dados:** MySQL (acesso via PDO)
*   **Frontend:** HTML5, CSS3 (Estilização personalizada, sem frameworks externos)
*   **Servidor Web:** Compatível com Apache, Nginx ou Servidor Embutido do PHP

## Estrutura de Arquivos e Funcionalidades

### Configuração e Banco de Dados
*   **`db.php`**: Arquivo responsável pela conexão com o banco de dados MySQL utilizando a classe PDO. Contém as credenciais de acesso (`host`, `dbname`, `user`, `pass`).
*   **`init_db.php`**: Script de inicialização. Executa a criação das tabelas necessárias (`users`, `clients`, `tasks`) caso não existam e insere um usuário administrador padrão.

### Autenticação e Segurança
*   **`auth.php`**: Contém funções auxiliares para verificação de sessão e permissões, como `isLoggedIn()` (verifica se está logado), `isAdmin()` (verifica se é administrador) e `requireLogin()` (protege páginas restritas).
*   **`login.php`**: Página de login do sistema.
*   **`logout.php`**: Script para encerrar a sessão do usuário.
*   **`register.php`**: Página de auto-cadastro para novos usuários (padrão: função "Funcionário").

### Interface e Layout
*   **`index.php`**: Painel principal (Dashboard). Exibe atalhos para as funcionalidades baseados no nível de acesso do usuário.
*   **`header.php`**: Cabeçalho padrão incluído em todas as páginas, contendo o menu de navegação.
*   **`footer.php`**: Rodapé padrão incluído em todas as páginas.
*   **`style.css`**: Folha de estilos CSS contendo todas as regras de design, cores e responsividade do sistema.

### Módulos do Sistema

#### Clientes
Permite o cadastro e gerenciamento da carteira de clientes.
*   **`clients.php`**: Listagem de todos os clientes cadastrados.
*   **`client_save.php`**: Formulário para criar um novo cliente ou editar um existente.
*   **`client_delete.php`**: Script para remover um cliente.

#### Tarefas
Gerenciamento de atividades diárias, com atribuição de responsáveis e prioridades.
*   **`tasks.php`**: Listagem de tarefas. Administradores veem todas; Funcionários veem apenas as atribuídas a eles.
*   **`task_save.php`**: Criação e edição de tarefas. Permite definir cliente, responsável, prioridade, prazo e status.
*   **`task_delete.php`**: Remoção de tarefas.

#### Funcionários (Apenas Administradores)
Gestão de usuários do sistema e suas permissões.
*   **`employees.php`**: Listagem de usuários do sistema.
*   **`employee_save.php`**: Cadastro e edição de usuários, incluindo alteração de senhas e níveis de acesso (Admin/Employee).
*   **`employee_delete.php`**: Remoção de usuários.

## Como Executar

### Pré-requisitos
*   PHP instalado.
*   Servidor MySQL rodando.

### Instalação

1.  **Configurar o Banco de Dados:**
    Verifique o arquivo `db.php` e ajuste as credenciais do banco de dados conforme seu ambiente:
    ```php
    $host = '127.0.0.1';
    $db   = 'company_db';
    $user = 'company_user';
    $pass = 'company_pass';
    ```

2.  **Inicializar o Banco:**
    Execute o script de inicialização para criar as tabelas e o usuário admin:
    ```bash
    php init_db.php
    ```
    Isso criará as tabelas e o usuário administrador padrão:
    *   **Email:** `admin@example.com`
    *   **Senha:** `admin123`

3.  **Iniciar o Servidor:**
    Você pode usar o servidor embutido do PHP para testes:
    ```bash
    php -S localhost:8000
    ```

4.  **Acessar:**
    Abra o navegador e acesse `http://localhost:8000`.

## Usuário Padrão
Após a inicialização, utilize as seguintes credenciais para o primeiro acesso:
*   **Login:** `admin@example.com`
*   **Senha:** `admin123`
