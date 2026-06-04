# NF-e API

API REST em Laravel para recebimento e processamento de Notas Fiscais Eletrônicas (NF-e) em formato XML, com geração estruturada de dados para emissão de boletos.

---

## Tecnologias

- PHP 8.2
- Laravel 13
- PostgreSQL 15
- Nginx
- Redis
- Docker / Docker Compose

---

## Arquitetura

```
app/
├── Http/
│   ├── Controllers/Api/V1/
│   │   └── NotaFiscalController.php   # Apenas orquestra
│   ├── Requests/
│   │   └── UploadNotaFiscalRequest.php # Validação do upload
│   └── Resources/
│       ├── NotaFiscalResource.php      # JSON do upload
│       ├── BoletoResource.php          # JSON dos boletos
│       └── ParcelaResource.php         # JSON das parcelas
├── Models/
│   ├── NotaFiscal.php
│   ├── Emitente.php
│   ├── Destinatario.php
│   ├── ItemNota.php
│   └── Parcela.php
└── Services/
    ├── NfeParserService.php            # Leitura e parsing do XML
    └── NfeService.php                  # Regras de negócio e persistência
```

---

## Subindo o ambiente

### 1. Clone o repositório

```bash
git clone https://github.com/seu-usuario/nfe-api.git
cd nfe-api
```

### 2. Configure o .env

```bash
cp .env.example .env
```

Edite o `.env` com as variáveis:

```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=nfe_api
DB_USERNAME=nfe_user
DB_PASSWORD=sua_senha

REDIS_HOST=redis
REDIS_PASSWORD=sua_senha_redis
REDIS_PORT=6379

PGADMIN_EMAIL=admin@admin.com
PGADMIN_PASSWORD=sua_senha
```

### 3. Suba os containers

```bash
docker compose up -d --build
```

### 4. Gere a chave da aplicação

```bash
docker compose exec app php artisan key:generate
```

### 5. Rode as migrations

```bash
docker compose exec app php artisan migrate
```

### 6. (Opcional) Rode os seeders

```bash
docker compose exec app php artisan db:seed
```

---

## Endpoints

### POST /api/v1/notas-fiscais/upload

Recebe um arquivo XML de NF-e via `multipart/form-data`.

**Request:**
```
POST /api/v1/notas-fiscais/upload
Content-Type: multipart/form-data

Campo: xml (arquivo .xml)
```

**Response 201:**
```json
{
  "data": {
    "id": 1,
    "chave_acesso": "35240312345678000195550010000001231000000128",
    "numero": "123",
    "serie": "1",
    "data_emissao": "15/03/2024",
    "valor_total": "1.500,00",
    "natureza_operacao": "VENDA DE MERCADORIA",
    "emitente": {
      "cnpj": "12345678000195",
      "razao_social": "EMPRESA EMITENTE LTDA",
      "nome_fantasia": "EMITENTE",
      "endereco": "RUA DAS FLORES, 100, CENTRO, SAO PAULO, SP, 01310100"
    },
    "destinatario": {
      "cpf_cnpj": "98765432000188",
      "razao_social": "EMPRESA DESTINATARIA LTDA",
      "endereco": "AV PAULISTA, 1000, BELA VISTA, SAO PAULO, SP, 01310000"
    },
    "itens": [
      {
        "numero_item": 1,
        "descricao": "PRODUTO TESTE A",
        "ncm": "84713012",
        "cfop": "5102",
        "unidade": "UN",
        "quantidade": "2.0000",
        "valor_unitario": "500,00",
        "valor_total": "1.000,00"
      }
    ],
    "parcelas": [
      {
        "numero": "001",
        "data_vencimento": "15/04/2024",
        "valor": "750,00"
      }
    ]
  }
}
```

**Response 422 — chave duplicada:**
```json
{
  "message": "Nota fiscal com chave de acesso 35240312... já existe."
}
```

---

### GET /api/v1/notas-fiscais/{id}/boletos

Busca pelo ID numérico ou pela chave de acesso de 44 dígitos.

**Response 200:**
```json
{
  "data": {
    "cedente": {
      "cnpj": "12345678000195",
      "razao_social": "EMPRESA EMITENTE LTDA",
      "nome_fantasia": "EMITENTE",
      "endereco": "RUA DAS FLORES, 100, CENTRO, SAO PAULO, SP, 01310100"
    },
    "sacado": {
      "cpf_cnpj": "98765432000188",
      "razao_social": "EMPRESA DESTINATARIA LTDA",
      "endereco": "AV PAULISTA, 1000, BELA VISTA, SAO PAULO, SP, 01310000"
    },
    "nota_fiscal": {
      "id": 1,
      "chave_acesso": "35240312345678000195550010000001231000000128",
      "numero": "123",
      "serie": "1",
      "valor_total": "1.500,00"
    },
    "parcelas": [
      {
        "numero": "001",
        "data_vencimento": "15/04/2024",
        "valor": "750,00",
        "linha_digitavel": "12345.67800 12345.678001 12345.678002 1 20240415000075000"
      }
    ]
  }
}
```

---

## XML de exemplo para teste

Disponível em `tests/Fixtures/nfe_exemplo.xml`.

Para testar via curl:

```bash
curl -X POST http://127.0.0.1:8000/api/v1/notas-fiscais/upload \
  -F "xml=@tests/Fixtures/nfe_exemplo.xml"
```

---

## Rodando os testes

```bash
docker compose exec app php artisan test
```

---

## pgAdmin

Acesse `http://127.0.0.1:5050` com as credenciais definidas no `.env`.

Para conectar ao banco:
- Host: `db`
- Porta: `5432`
- Usuário e senha: conforme `.env`
### Permissões (caso necessário)

Se encontrar erros de permissão ao subir o ambiente, rode:

```bash


# No container, ajusta permissões das pastas que o Laravel precisa escrever
docker exec -it laravel_app chmod -R 775 storage
docker exec -it laravel_app chown -R www-data:www-data storage
docker exec -it laravel_app chmod -R 775 bootstrap/cache
docker exec -it laravel_app chown -R www-data:www-data bootstrap/cache
```
