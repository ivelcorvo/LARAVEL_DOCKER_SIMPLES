<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# Laravel + Docker (PHP-FPM, Nginx, Postgres)

Ambiente Laravel rodando em Docker com PHP 8.2, Nginx e Postgres 15.

---

## 🚀 Como iniciar o projeto

### 1. Subir os containers

```bash
docker compose up -d --build
```

### 2. Instalar o Laravel (somente na primeira vez)

```bash
docker compose exec app composer create-project laravel/laravel .
```

### 3. Configurar o arquivo `.env` (em backend/.env)

```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=simples_app_db
DB_USERNAME=LEVIappuser
DB_PASSWORD=secret
```

### 4. Gerar a key e rodar migrations

```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose exec app chmod -R 775 storage bootstrap/cache
```

### 5. Acessar no navegador

```
http://localhost:8080
```

---

## 🔧 Passo a passo usado neste projeto

1. Estrutura de pastas já configurada:

```
/backend           → Aplicação Laravel
/docker/php        → Dockerfile do PHP-FPM
/docker/nginx      → Configuração do Nginx
docker-compose.yml → Arquivo principal do ambiente
```

2. Subida inicial do ambiente:

```bash
docker compose up -d --build
```

3. Instalação automática do Laravel no container:

```bash
docker compose exec app composer create-project laravel/laravel .
```

4. Configuração do banco no `.env` do Laravel.  
5. Execução das migrations e geração da chave.  
6. Acesso via Nginx em http://localhost:8080.

---

## 🧯 Comandos úteis

Parar containers:
```bash
docker compose down
```

Ver logs:
```bash
docker compose logs -f
```

Acessar o container da aplicação:
```bash
docker compose exec app sh
```

---

## 📝 Observações

- O arquivo `.env` **não deve ser enviado para o GitHub**.
- A pasta `vendor/` também é ignorada pelo Git.
- O ambiente funciona em qualquer máquina com Docker instalado.

---

## 📜 Licença
Projeto de estudos e uso pessoal.
