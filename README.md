# API de Pagamentos Multi-Gateways (Laravel 10+)

API RESTful para gerenciamento de pagamentos multi-gateway, utilizando Laravel 10+, MySQL, TDD e Docker Compose.
Todo o código segue Clean Code, com nomes em português brasileiro e respostas em JSON.

Este ZIP contém apenas o código da aplicação (models, services, controllers, migrations, seeders, tests, docker-compose etc.).
Você deve primeiro criar um projeto Laravel 10 e depois sobrescrever com o conteúdo deste ZIP.

## Passo a passo para rodar com Docker

### 1. Criar projeto Laravel 10

No seu ambiente local:

```bash
composer create-project laravel/laravel multigateways-api "10.*"
cd multigateways-api
```

### 2. Instalar Sanctum

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\\Sanctum\\SanctumServiceProvider"
php artisan migrate
```

### 3. Copiar arquivos deste ZIP

Extraia o conteúdo do ZIP gerado pelo ChatGPT por cima do projeto Laravel criado, sobrescrevendo arquivos quando necessário.

Isso vai adicionar/alterar, entre outros:

- `app/Enums/*`
- `app/DTOs/*`
- `app/Servicos/*`
- `app/Gateways/*`
- `app/Http/Controllers/*`
- `app/Http/Middleware/VerificarRole.php`
- `app/Http/Requests/*`
- `app/Models/*` (User ajustado para usar Sanctum, mais os demais modelos)
- `config/gateways.php`
- `database/migrations/*` adicionais
- `database/seeders/*` (inclui DatabaseSeeder)
- `database/factories/*`
- `routes/api.php`
- `docker-compose.yml`
- `Dockerfile`
- `tests/Feature/*`
- `README.md` (este arquivo)

### 4. Ajustar .env

```bash
cp .env.example .env
php artisan key:generate
```

Edite o `.env` para:

```env
APP_NAME="API Multi-Gateways"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=multigateways
DB_USERNAME=multigateways
DB_PASSWORD=secret

SANCTUM_STATEFUL_DOMAINS=localhost
SESSION_DOMAIN=localhost

GATEWAY1_BASE_URL=http://gateways-mock:3001
GATEWAY1_EMAIL=dev@betalent.tech
GATEWAY1_TOKEN=FEC9BB078BF338F464F96B48089EB498

GATEWAY2_BASE_URL=http://gateways-mock:3002
GATEWAY2_AUTH_TOKEN=tk_f2198cc671b5289fa856
GATEWAY2_AUTH_SECRET=3d15e8ed6131446ea7e3456728b1211f
```

### 5. Subir com Docker

Na raiz do projeto (onde está o `docker-compose.yml` deste ZIP):

```bash
docker compose up -d
```

Isso sobe:

- `app` na porta 8000
- `mysql` na porta 3306
- `gateways-mock` nas portas 3001 e 3002

Depois, rode:

```bash
docker compose exec app php artisan migrate --seed
```

Isso cria o schema e dados iniciais (usuários, produtos, gateways).

### 6. Rodar testes

```bash
docker compose exec app php artisan test
```

---

## Banco de Dados (em inglês conforme enunciado)

Tabelas mínimas implementadas:

users:
- id
- nome
- email
- password
- role

gateways:
- id
- name
- is_active
- priority

clients:
- id
- name
- email

products:
- id
- name
- amount (valor em centavos)

transactions:
- id
- client_id (FK clients)
- gateway_id (FK gateways)
- external_id
- status
- amount (valor total em centavos)
- card_last_numbers (últimos 4 dígitos)

transaction_products:
- id
- transaction_id (FK transactions)
- product_id (FK products)
- quantity
- unit_amount (valor unitário em centavos)

---

## Rotas

### Públicas

- `POST /api/login`
- `POST /api/compras`

### Privadas (Bearer token, via Sanctum)

- Gateways (ADMIN)
  - `GET /api/gateways`
  - `PATCH /api/gateways/{gateway}/ativar`
  - `PATCH /api/gateways/{gateway}/desativar`
  - `PATCH /api/gateways/{gateway}/prioridade`

- Usuários (ADMIN, MANAGER)
  - `GET /api/usuarios`
  - `POST /api/usuarios`
  - `GET /api/usuarios/{usuario}`
  - `PUT/PATCH /api/usuarios/{usuario}`
  - `DELETE /api/usuarios/{usuario}`

- Produtos (ADMIN, MANAGER, FINANCE)
  - `GET /api/produtos`
  - `POST /api/produtos`
  - `GET /api/produtos/{produto}`
  - `PUT/PATCH /api/produtos/{produto}`
  - `DELETE /api/produtos/{produto}`

- Clientes (ADMIN, MANAGER, FINANCE, USER)
  - `GET /api/clientes`
  - `GET /api/clientes/{cliente}` (detalhe + compras)

- Compras (ADMIN, MANAGER, FINANCE, USER)
  - `GET /api/compras`
  - `GET /api/compras/{transacao}`

- Reembolso de compra (ADMIN, FINANCE)
  - `POST /api/compras/{transacao}/reembolso`

---

## Fluxo de Compra (Nível 3)

`POST /api/compras`

Body:

```json
{
  "cliente": {
    "nome": "Fulano da Silva",
    "email": "fulano@example.com"
  },
  "cartao": {
    "numero": "5569000000006063",
    "cvv": "010"
  },
  "itens": [
    { "produto_id": 1, "quantidade": 2 },
    { "produto_id": 2, "quantidade": 1 }
  ]
}
```

- Busca produtos e calcula o valor total em centavos
- Busca gateways ativos por prioridade
- Realiza tentativa de cobrança no Gateway 1
  - se erro, tenta Gateway 2
- Se algum gateway retornar sucesso:
  - grava em `transactions` + `transaction_products`
  - salva apenas `card_last_numbers` (últimos 4 dígitos)
- Se todos falharem, retorna 422 com mensagem de erro.

Reembolso:

`POST /api/compras/{id}/reembolso`

- Verifica permissão (ADMIN ou FINANCE)
- Chama reembolso no gateway correto:
  - Gateway 1: `POST /transactions/:id/charge_back`
  - Gateway 2: `POST /transacoes/reembolso`
- Atualiza `status` para `reembolsada` em `transactions`.

## Dificuldades encontradas

1. Modelagem de roles e autorização  
2. Orquestração multi-gateway com fallback  
3. Integração com mocks em Docker  
4. TDD para cenários de falha e fallback  
5. Segurança e tratamento de dados sensíveis  