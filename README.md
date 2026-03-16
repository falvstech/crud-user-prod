# Teste Tecnico - CRUD Usuarios e Produtos

Aplicacao full stack com Vue.js 3 + Vuetify no frontend e Laravel 12 + PostgreSQL no backend.

CRUD completo de usuarios e produtos com autenticacao via Sanctum, paginacao, filtros e relatorio SQL.

## Requisitos

- Docker e Docker Compose instalados

## Como rodar

```bash
# Criar a rede externa (o objetivo é permitir que a aplicação tenha uma rede à qual possa conectar várias aplicações externas. Não é obrigatória, mas é um diferencial).
docker network create rede-systock

# Criar o .env Linux/Mac
cp backend/.env.example backend/.env

# Criar o .env Windows
copy backend\.env.example backend\.env

# Subir os containers (migrations e seeders rodam automaticamente)
docker-compose up -d --build
```

## Acessar

- Frontend: http://localhost:5173
- API: http://localhost:6173/api

## Login

Acesso administrativo: `admin@email.com` / `admin`

O painel e restrito a administradores. Os clientes listados no CRUD sao os consumidores da loja.

## Testando a API (curl/Insomnia)

```bash
# Autenticar e obter token
curl -X POST http://localhost:6173/api/login \
  -H "Content-Type: application/json" \
  -d '{"email": "admin@email.com", "senha": "admin"}'

# Usar o token retornado nas rotas protegidas
curl http://localhost:6173/api/usuarios \
  -H "Authorization: Bearer {token_aqui}"
```

## Rodar testes

```bash
docker-compose exec app php artisan test
```

## Estrutura

```
/
├── frontend/          # Vue.js 3 + Vuetify + Axios
├── backend/           # Laravel 12 + Sanctum
├── docker-compose.yml
└── README.md
```

## Endpoints da API

| Metodo | Rota                                  | Descricao                    |
|--------|---------------------------------------|------------------------------|
| POST   | /api/login                            | Autenticacao                 |
| POST   | /api/logout                           | Logout                       |
| GET    | /api/usuarios                         | Listar usuarios (paginado)   |
| POST   | /api/usuarios                         | Criar usuario                |
| GET    | /api/usuarios/{id}                    | Exibir usuario com produtos  |
| PUT    | /api/usuarios/{id}                    | Atualizar usuario            |
| DELETE | /api/usuarios/{id}                    | Excluir usuario              |
| GET    | /api/usuarios/{id}/produtos           | Listar produtos do usuario   |
| POST   | /api/usuarios/{id}/produtos           | Criar produto                |
| GET    | /api/usuarios/{id}/produtos/{id}      | Exibir produto               |
| PUT    | /api/usuarios/{id}/produtos/{id}      | Atualizar produto            |
| DELETE | /api/usuarios/{id}/produtos/{id}      | Excluir produto              |
| GET    | /api/relatorio-sql                    | Relatorio com SQL puro       |
| GET    | /api/dashboard                        | KPIs e metricas do painel    |

## Consultas SQL

O arquivo `backend/database/consultas.sql` contem 3 queries demonstrando:

- Query A: Usuarios com mais produtos (LEFT JOIN, GROUP BY, COALESCE)
- Query B: Produto mais caro por usuario (ROW_NUMBER window function)
- Query C: Produtos por faixa de preco (CASE WHEN, agregacoes)
