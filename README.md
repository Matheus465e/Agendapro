AgendaPro

Sistema web de gerenciamento de agenda e contatos, desenvolvido como projeto acadêmico utilizando Laravel.

    ALUNO
Número: N°36
Nome completo: Matheus Batista Negreiros

    SOBRE O PORJETO
O AgendaPro é uma aplicação web desenvolvida para facilitar a organização e o gerenciamento de contatos, oferecendo uma interface moderna, intuitiva e responsiva.
O sistema possui funcionalidades para usuários e administradores, permitindo o gerenciamento de informações e o controle de acesso.

    FUNCIONALIDADES
Cadastro de usuários.
Login e autenticação.
Cadastro de contatos.
Edição de contatos.
Exclusão de contatos.
Listagem de contatos.
Painel administrativo.
Gerenciamento de usuários pelo administrador.
Ativação e desativação de usuários.
Edição das informações do perfil.
Alteração de senha.
Exclusão de conta.
Interface responsiva e personalizada.

    TECNOLOGIAS UTILIZADAS
PHP
Laravel 13
MySQL
HTML5
CSS3
JavaScript
Tailwind CSS
Blade
Alpine.js
Vite

    COMO EXECUTAR
1. Clonar o repositório
bash
git clone https://github.com/Matheus465e/Agendapro.git

2. Acessar a pasta
bash
cd Agendapro

3. Instalar as dependências
bash
composer install

4. Configurar o ambiente
bash
cp .env.example .env

5. Gerar a chave da aplicação
bash
php artisan key:generate

6. Configurar o banco de dados

Configure as credenciais do MySQL no arquivo .env.

7. Executar as migrações
bash
php artisan migrate

8. Instalar as dependências do frontend
bash
npm install

9. Compilar os arquivos
bash
npm run build

10. Iniciar o servidor
bash
php artisan serve


Acesse:

http://127.0.0.1:8000