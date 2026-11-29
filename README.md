# ⚖️ Juris Audi

```{=html}
<p align="center">
```
`<img src="https://img.shields.io/badge/Laravel-13.24.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13.24.0">`{=html}
`<img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3">`{=html}
`<img src="https://img.shields.io/badge/PostgreSQL-Database-4169E1?style=for-the-badge&logo=postgresql&logoColor=white" alt="PostgreSQL">`{=html}
`<img src="https://img.shields.io/badge/Tailwind_CSS-4.3.3-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4.3.3">`{=html}
```{=html}
</p>
```
```{=html}
<p align="center">
```
Sistema web para gerenciamento e acompanhamento de processos jurídicos,
desenvolvido para facilitar a organização de informações e atividades
jurídicas.
```{=html}
</p>
```
## Sobre o Juris Controller

O **Juris Controller** é uma aplicação web desenvolvida com Laravel,
voltada ao gerenciamento de processos jurídicos.

O sistema busca centralizar informações, facilitar o acompanhamento de
processos e proporcionar uma experiência organizada e eficiente aos
usuários.

Entre seus recursos e funcionalidades estão:

-   Gerenciamento e cadastro de processos jurídicos.
-   Edição, consulta e exclusão de processos.
-   Autenticação e gerenciamento de usuários.
-   Dashboard para visualização de informações.
-   Organização de informações jurídicas.
-   Interface web responsiva.

## Tecnologias utilizadas

### Backend

-   **PHP 8.3+** -- Linguagem de programação.
-   **Laravel 13.24.0** -- Framework para desenvolvimento backend.
-   **Composer** -- Gerenciador de dependências PHP.
-   **Firebase PHP SDK (Kreait 8.4.0)** -- Integração com serviços
    Firebase.
-   **Guzzle 7.15.3** -- Cliente HTTP para comunicação com APIs.
-   **PHPUnit 12.5.33** -- Framework de testes automatizados.

### Frontend

-   **HTML5** -- Estrutura das páginas.
-   **CSS3** -- Estilização das interfaces.
-   **JavaScript** -- Interatividade.
-   **Blade** -- Sistema de templates do Laravel.
-   **Node.js 26.13.0** -- Ambiente de execução JavaScript.
-   **NPM 12.2.1** -- Gerenciador de pacotes.
-   **Vite 8.2.2** -- Ferramenta de compilação frontend.
-   **Tailwind CSS 4.3.3** -- Framework CSS.
-   **Laravel Vite Plugin 3.2.0** -- Integração do Laravel com Vite.
-   **Concurrently 9.2.4** -- Execução simultânea de comandos.

### Banco de dados

-   **PostgreSQL** -- Sistema de gerenciamento de banco de dados.

## Dependências

Para executar o projeto, é necessário possuir:

-   PHP 8.3 ou superior.
-   Composer.
-   PostgreSQL.
-   Node.js.
-   NPM.
-   Git.

As dependências do backend são gerenciadas pelo arquivo `composer.json`,
enquanto as dependências do frontend são gerenciadas pelo arquivo
`package.json`.

## Instalação e configuração

### 1. Clonar o repositório

``` bash
git clone URL_DO_REPOSITORIO
```

### 2. Entrar na pasta do projeto

``` bash
cd Juris_Controller
```

### 3. Instalar as dependências do backend

``` bash
composer install
```

### 4. Instalar as dependências do frontend

``` bash
npm install
```

### 5. Configurar o ambiente

Copie o arquivo de configuração:

``` bash
cp .env.example .env
```

Configure as variáveis de ambiente no arquivo `.env`, incluindo as
credenciais de acesso ao banco PostgreSQL.

### 6. Gerar a chave da aplicação

``` bash
php artisan key:generate
```

### 7. Executar as migrações

``` bash
php artisan migrate
```

### 8. Compilar os arquivos frontend

``` bash
npm run build
```

### 9. Iniciar o servidor

``` bash
php artisan serve
```

A aplicação estará disponível em:

<http://127.0.0.1:8000>

## Executando em ambiente de desenvolvimento

Para iniciar o servidor frontend do Vite:

``` bash
npm run dev
```

Para executar os testes automatizados:

``` bash
php artisan test
```

## Aprendizado e documentação

O projeto utiliza tecnologias e ferramentas com documentação oficial
disponível:

-   [Laravel](https://laravel.com/docs)
-   [PHP](https://www.php.net/docs.php)
-   [PostgreSQL](https://www.postgresql.org/docs/)
-   [Tailwind CSS](https://tailwindcss.com/docs)
-   [Vite](https://vite.dev/guide/)
-   [Node.js](https://nodejs.org/docs/)
-   [Composer](https://getcomposer.org/doc/)

## Contribuição

Contribuições e sugestões para melhorias no Juris Controller são
bem-vindas.

Para contribuir, crie uma branch para sua alteração, realize as
modificações e envie um Pull Request para análise.

## Segurança

Caso encontre alguma vulnerabilidade de segurança no Juris Controller,
informe os responsáveis pelo projeto para que o problema possa ser
analisado e corrigido.

Não compartilhe credenciais, senhas ou chaves de acesso nos arquivos
públicos do repositório.

## Licença

Este projeto foi desenvolvido com finalidade acadêmica e de aprendizado.

A licença de distribuição deverá ser definida pelos responsáveis pelo
projeto.
