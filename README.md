## Instruções de Instalação

1. Clone o repositório:
```bash
git clone <repository-url>
cd magnumbank-test
```

2. Instale as dependências:
```bash
composer install
```

3. Configure o arquivo de ambiente:
```bash
cp .env.example .env
```

4. Execute os containers Docker:
```bash
docker compose up --build -d
```

5. Execute as migrações do banco de dados:
```bash
php artisan migrate
```

6. Gere a chave da aplicação:
```bash
php artisan key:generate
```

7. Execute os testes para garantir que tudo está funcionando:
```bash
php artisan test
```

## Documentação da API

### Autenticação

Todos os endpoints requerem autenticação via token Bearer. Para obter um token:

**POST /api/login**
```json
// Requisição
{
    "email": "user@example.com",
    "password": "password"
}

// Resposta
{
    "token": "1|abcdef123456..."
}
```

### Endpoints da API v1

#### 1. Buscar Marcas da API FIPE
**GET /api/1/api-brands**

Busca marcas de carros diretamente da API FIPE.

```json
// Resposta
[
    {
        "codigo": "1",
        "nome": "Acura"
    },
    {
        "codigo": "2",
        "nome": "Agrale"
    }
]
```

#### 2. Buscar Marcas do Banco de Dados
**GET /api/1/brands**

Retorna as marcas de carros armazenadas no banco de dados local.

```json
// Resposta
[
    {
        "id": 1,
        "api_code": "1",
        "name": "Acura",
        "created_at": "2025-08-24T10:00:00.000000Z",
        "updated_at": "2025-08-24T10:00:00.000000Z"
    }
]
```

#### 3. Buscar Modelos de uma Marca
**GET /api/1/brands/{brandId}/models**

Retorna os modelos de uma marca específica do banco de dados.

```json
// Resposta
[
    {
        "id": 1,
        "api_code": "101",
        "name": "Integra GS 1.8",
        "observation": "Observações opcionais",
        "brand_id": 1,
        "created_at": "2025-08-24T10:00:00.000000Z",
        "updated_at": "2025-08-24T10:00:00.000000Z"
    }
]
```

#### 4. Atualizar Modelo
**PUT /api/1/brand-models/{modelId}**

Atualiza as informações de um modelo de carro.

```json
// Requisição
{
    "name": "Nome do Modelo Atualizado",
    "observation": "Nova observação"
}

// Resposta
{
    "message": "Modelo atualizado com sucesso"
}
```

### Endpoints da API v2 (Baseada em Fila)

#### 1. Buscar Marcas da Fila
**GET /api/2/brands**

Retorna as marcas que foram previamente armazenadas no Redis pelo job da fila.

```json
// Resposta
[
    {
        "codigo": "1",
        "nome": "Acura"
    }
]
```

#### 2. Buscar Modelos da Fila
**GET /api/2/models**

Retorna os modelos das marcas armazenadas no Redis.

```json
// Resposta
[
    {
        "codigo": "1",
        "nome": "Acura",
        "models": [
            {
                "codigo": "101",
                "nome": "Integra GS 1.8"
            }
        ]
    }
]
```

#### 3. Armazenar Modelos da Fila
**POST /api/2/store-brand-models**

Armazena as marcas e modelos do Redis no banco de dados.

```json
// Resposta
{
    "message": "Marcas e modelos armazenados com sucesso"
}
```

## Configuração de Cache e Fila

O projeto utiliza Redis tanto para cache quanto para processamento de filas. O sistema de filas é usado na API v2 para lidar com os dados da API FIPE de forma assíncrona. O cache é usado para armazenar dados frequentemente acessados e reduzir chamadas à API.

## Testes

O projeto inclui uma cobertura abrangente de testes para ambas as versões da API. Execute os testes usando:

```bash
php artisan test
```
