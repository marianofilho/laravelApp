# 📄 Sistema BlogPost

**Sistema BlogPost** é um projeto desenvolvido com o objetivo de estudar e praticar o framework **Laravel**, explorando conceitos como rotas, controllers, migrations, views, armazenamento de arquivos e integração com bibliotecas externas.

---

## 🚀 Tecnologias utilizadas

- **PHP 8+**
- **Laravel 10+**
- **MySQL**
- **Composer**

---

## ⚙️ Requisitos

Antes de iniciar, certifique-se de ter instalado em sua máquina:

- [PHP 8.1+](https://www.php.net/)
- [Composer](https://getcomposer.org/)
- [MySQL](https://www.mysql.com/)
- [Git](https://git-scm.com/) *(opcional, mas recomendado)*

---

## 📦 Instalação

Clone este repositório e acesse a pasta do projeto:

```bash
git clone https://github.com/seuusuario/blogpost.git
cd blogpost
```

Instale as dependências do Laravel:

```bash
composer install
```

Copie o arquivo `.env.example` e configure seu ambiente:

```bash
cp .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

Configure as credenciais do banco de dados no arquivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nome_do_banco
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

---

## 🛠️ Comandos principais utilizados no projeto

### 1. Iniciar o servidor local:
```bash
php artisan serve
```
Inicia o servidor embutido do Laravel para acessar a aplicação localmente (por padrão em `http://localhost:8000`).

---

### 2. Criar link simbólico de armazenamento:
```bash
php artisan storage:link
```
Cria um link simbólico da pasta `storage` para `public/storage`, permitindo acesso público a arquivos armazenados.

---

### 3. Criar um novo Controller:
```bash
php artisan make:controller NomeDoController
```
Gera um novo **controller** dentro da pasta `app/Http/Controllers`, onde são centralizadas as regras de negócio e lógica de rotas.

---

### 4. Limpar cache das views:
```bash
php artisan view:clear
```
Limpa o cache de views compiladas, útil após alterações em arquivos `.blade.php`.

---

### 5. Executar migrations:
```bash
php artisan migrate
```
Cria as tabelas no banco de dados conforme definidas nos arquivos de migration.

---

### 6. Criar uma nova migration:
```bash
php artisan make:migration create_nome_tabela_table
```
Gera um novo arquivo de migration para definição da estrutura de tabelas no banco.

---

### 7. Instalar biblioteca de manipulação de imagens:
```bash
composer require intervention/image
```
Adiciona a biblioteca [Intervention Image](https://image.intervention.io/) ao projeto, permitindo redimensionar, cortar e manipular imagens de forma simples.

---

## 📁 Estrutura básica do projeto

```
Sistema BlogPost/
├─ app/
│  ├─ Http/
│  │  └─ Controllers/
├─ database/
│  └─ migrations/
├─ public/
├─ resources/
│  └─ views/
├─ routes/
│  └─ web.php
└─ .env
```

---

## 📜 Licença

Este projeto não possui licença pública definida.  
© 2025 - Mariano Alves

## 8. Possiveis Erros de SQL

Caso dê erro de permissão por estar rodando no wsl e o mysql não aceitar conexões de fora, rode o comando:

```sql
CREATE USER 'laravel'@'%' IDENTIFIED BY 'senha_aqui';
GRANT ALL PRIVILEGES ON *.* TO 'laravel'@'%' WITH GRANT OPTION;
FLUSH PRIVILEGES;
```

### 📦 `php artisan db:seed`

Este comando executa as **seeders** do Laravel, responsáveis por **inserir dados iniciais no banco de dados** automaticamente.  
É útil para popular tabelas com registros de teste ou dados obrigatórios para o funcionamento da aplicação.

**Exemplo de uso:**

```bash
php artisan db:seed
```

- Executa todas as seeders definidas no arquivo `DatabaseSeeder.php`.
- Pode ser usado logo após as migrations para adicionar dados iniciais.
- Também é possível executar uma seeder específica:

```bash
php artisan db:seed --class=UserSeeder
```

---

### 🔄 `php artisan migrate:fresh --seed`

Este comando **reinicia completamente o banco de dados** e executa novamente as migrations e seeders do projeto.

**O que ele faz:**

1. Apaga todas as tabelas do banco de dados.
2. Executa novamente todas as migrations do zero.
3. (Opcional) Com a flag `--seed`, roda as seeders logo após recriar o banco.

**Exemplo de uso:**

```bash
php artisan migrate:fresh --seed
```

- Ideal durante o desenvolvimento, quando você precisa **resetar o banco e repovoá-lo** com dados de teste.
- Útil para testar a aplicação desde o início sem dados antigos.
- ⚠️ **Atenção:** este comando **apaga todos os dados existentes** no banco — evite usá-lo em produção.


### Instalar o Laravel Scout

O Laravel Scout é uma biblioteca que adiciona funcionalidades de busca full-text aos modelos Eloquent de forma simples e poderosa.

```bash
composer require laravel/scout

Após a instalação, é necessário publicar o arquivo de configuração para poder personalizar o comportamento do Scout.

```bash
php artisan vendor:publish --provider="Laravel\Scout\ScoutServiceProvider"


Esse comando copia o arquivo de configuração scout.php para o diretório config/, permitindo ajustar parâmetros como driver de busca, prefixos e outras opções.


npm install
npm run dev  para rodar o vite


npm install dompurify

composer require pusher/pusher-php-server


composer require livewire/livewire

 php artisan queue:work

  php artisan schedule:work