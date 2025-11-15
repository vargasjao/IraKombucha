# IraKombucha

-   Este é o meu projeto para conclusão da matéria Fábrica de software, motivado pela necessidade que minha mãe tem como pequena produtora, de gerenciar seus produtos e gerar acessibilidade nos seus atendimentos via whatsapp, otimizando seu tempo nas vendas e expondo o seu trabalho ao público. O projeto é dividido em duas partes, o gerenciamento de produtos do lado do comerciante na pasta backend, e o E-commerce que exibe os produtos cadastrados no banco de dados.

## Tecnologias

Selecionei para este projeto, tecnologias que tenho interesse em me desenvolver e que proporcionam robustez e modernidade ao ambiente de desenvolvimento:

-   Laravel
-   Vue.js
-   Tailwind.css
-   Axios.js
-   Alpine.js

## Como rodar este projeto

1. **Pré-requisitos:**

    - PHP >= 8.1
    - Composer
    - Node.js >= 16
    - NPM
    - MySQL ou MariaDB

2. **Instalação do Backend (Laravel):**

    ```bash
    # Instale as dependências PHP
    composer install

    # Copie o arquivo de exemplo de ambiente (.env.example) para um arquivo de ambiente real (.env)
    cp .env.example .env

    # Configure as variáveis de ambiente (.env) para o banco de dados
    # Exemplo:
    # DB_DATABASE=nome_do_banco
    # DB_USERNAME=seu_usuario
    # DB_PASSWORD=sua_senha

    # Gere a chave da aplicação
    php artisan key:generate

    # Execute as migrations para criar as tabelas
    php artisan migrate

    # Rode as seeds para gerar usuário de administrador e produtos falsos:
    php artisan db:seed

    # Credenciais para ambos acessos:
    Email: `admin@exemplo.com`
    Senha: `admin123`
    ```

3. **Instalação do Frontend (Vue.js):**

    ```bash
    cd backend
    npm install

    # Compile os assets para desenvolvimento
    npm run dev
    ```

4. **Executando o projeto:**

    - Inicie o servidor Laravel e inicie o npm para as estilizações:
        ```bash
        php artisan serve
        npm run dev
        ```
    - Acesse o painel Vue.js em `backend` e rode para instalar as dependências:
        ```bash
        cd backend
        npm run dev
        ```
    - O site estará disponível em `http://localhost:8000` e o gerenciamento dos produtos em `http://localhost:3000`
    - Em caso de conflito, verifique se não tem outro projeto rodando nessas portas, ou altere-as no seu `package.json`

## Principais fluxos de trabalho

### 1. Cadastro de produtos no backend com axios.js

-   Com um usuário administrador, o acesso ao gerenciamento dos produtos é permitido. Ao enviar um formulário de cadastro de produto, é chamado o `store.dispatch('createProduct', product)`. O arquivo `actions.js` contém os métodos de CRUD dos produtos, que chama o `axios.js` para comunicação desses dados com a API do Laravel usando métodos HTTP. Os dados são enviados na rota `/products`, os valida em `ProductRequest.php`, e salva os itens no banco de dados em `Product.php`.

### 2. Adição de itens ao carrinho:

-   O usuário estando logado no sistema ou não, pode adicionar seus produtos de interesse ao carrinho, acionando o método `add` do `CartController`, chamando a rota POST no `web.php` (gerenciador de rotas). No entanto, para usuários não autenticados, os itens ficam salvos em cookies gerenciados no helper `Cart.php`, e repassados para o método `getCartItems()` após a autenticação. O `Alpine.js` é utilizado em `cart/index.blade.php` para:

-   Gerenciar o estado dos itens do carrinho no frontend.
-   Atualizar dinamicamente a quantidade, valor total e remover itens sem recarregar a página.
-   Enviar o carrinho via WhatsApp e exibir mensagens dinâmicas.

### 3. Comunicação dos produtos no backend com o ecommerce

-   Após o cadastro de produtos no backend, o `ProductController.php` os acessa, e exibe na view `index.blade.php`. A comunicação do backend e ecommerce, ocorre via rotas, compartilhando o banco de dados.
