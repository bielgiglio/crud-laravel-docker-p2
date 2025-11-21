# Trabalho Avaliativo - Backend Laravel com Docker

Este projeto implementa um CRUD de Categorias utilizando Laravel, MySQL e Docker.

## Pré-requisitos
- Docker e Docker Compose instalados.

## Como rodar o projeto

1. Clone o repositório:
   ```bash
   git clone [https://github.com/SEU_USUARIO/NOME_DO_REPO.git](https://github.com/SEU_USUARIO/NOME_DO_REPO.git)
   cd NOME_DO_REPO
   ```

2. Suba os containers:
    ```bash
    docker-compose up -d
    ```

3. Instale as dependências:
    ```bash
    docker-compose run --rm app composer install
    ```

4. Configure o ambiente:
    
    - Crie o arquivo .env copiando do exemplo:
        ```bash
        cp .env.example .env
        ```

    - No arquivo .env, ajuste a conexão do banco para:
        ```bash
        DB_CONNECTION=mysql
        DB_HOST=db
        DB_PORT=3306
        DB_DATABASE=laravel_db
        DB_USERNAME=laravel_user
        DB_PASSWORD=root
        ```

5. Gere a chave do Laravel e rode as migrações:
    ```bash
    docker-compose run --rm app php artisan key:generate
    docker-compose run --rm app php artisan migrate
    ```

6. Acesse no navegador: http://localhost:8000/categorias
