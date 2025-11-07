# API teste innovareti

> **Nota importante:** É **obrigatório** ter o **Docker** e o **Docker Compose** instalados e em execução para rodar este projeto localmente.

## Pré-requisitos

* Docker (instalado e em execução)
* Docker Compose (instalado)

## Passo a passo

1. Clone o repositório

```sh
git clone https://github.com/rafPH1998/backend-innovareti
```

2. Acesse a pasta do projeto

```sh
cd backend-innovareti
```

3. Suba os containers do projeto

```sh
docker-compose up -d
```

> **Importante:** certifique-se de que o Docker esteja rodando antes de executar o comando acima.

4. Crie o arquivo `.env`

```sh
cp .env.example .env
```

5. Acesse o container `app`

```sh
docker-compose exec app bash
```

6. Instale as dependências do projeto

```sh
composer install
```

7. Gere a key do projeto Laravel

```sh
php artisan key:generate
```

8. Rode as migrations

```sh
php artisan migrate
```

9. Acesse o projeto na porta que está no docker-compose, que é 8009 ou a que tiver modificado
   Abra no navegador:
   [http://localhost:8009](http://localhost:8009)

---
