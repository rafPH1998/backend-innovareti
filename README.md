# Backend Innovareti

> **Nota importante:** É **obrigatório** ter o **Docker** e o **Docker Compose** instalados e em execução para rodar este projeto localmente.

## Pré-requisitos

* Docker (instalado e em execução)
* Docker Compose (instalado)
* Git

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

> **Importante:** Certifique-se de que o Docker esteja rodando antes de executar o comando acima.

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

9. Rode o seed para criar os usuários

```sh
php artisan db:seed
```

### Usuários criados após o seed

**Usuário Gerente**

Funções:
* Visualizar todos os reembolsos
* Ver detalhes dos reembolsos
* Aprovar ou rejeitar solicitações de reembolso
* Consultar histórico de reembolsos aprovados
* Cadastrar novos tipos de despesas

Credenciais de acesso:
* Email: `manager@example.com`
* Senha: `password`

**Usuário Funcionário**

Funções:
* Criar novas solicitações de reembolso
* Visualizar seus próprios pedidos

Credenciais de acesso:
* Email: `employee@example.com`
* Senha: `password`

> **Dica:** Após o seed, você pode acessar o sistema com qualquer uma das contas acima para testar as diferentes permissões e fluxos do sistema.

10. Acesse o projeto

A API estará disponível na porta configurada no `docker-compose.yml` (padrão: **8009**).
Abra no navegador: [http://localhost:8009](http://localhost:8009)

> **Observação:** Caso a porta seja modificada no Docker Compose, lembre-se de atualizar também a configuração no frontend para manter a comunicação entre as aplicações.

---