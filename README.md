# ERP Estoque — Laravel + Vue 3

Sistema desacoplado de ERP para controle de estoque, compras e vendas.

## Estrutura
```
projeto/
├── docker-compose.yml
├── backend/           # Laravel 11 API
│   └── Dockerfile
├── frontend/          # Vue 3 + Vite + Tailwind CSS
│   └── Dockerfile
└── README.md
```

## 🚀 Como rodar (Windows + WSL)

### Pré-requisitos
- Docker Desktop com WSL2 habilitado
- WSL2 (Ubuntu recomendado)

### 1. Abra o terminal WSL e navegue até a pasta do projeto
```bash
cd /mnt/c/Users/SeuUsuario/projeto
```

### 2. Suba os containers
```bash
docker-compose up --build -d
```

### 3. Acesse
- **Frontend:** http://localhost:5173
- **Backend API:** http://localhost:8000/api

### Parar os containers
```bash
docker-compose down
```

### Ver logs
```bash
docker-compose logs -f backend
docker-compose logs -f frontend
```

## 📋 Endpoints da API

| Método | Rota | Descrição |
|--------|------|-----------|
| GET    | /api/produtos | Listar produtos |
| POST   | /api/produtos | Cadastrar produto |
| GET    | /api/compras | Listar compras |
| POST   | /api/compras | Registrar compra |
| GET    | /api/vendas | Listar vendas |
| POST   | /api/vendas | Registrar venda |
| POST   | /api/vendas/{id}/cancelar | Cancelar venda |

## 🗄️ Banco de Dados (MySQL)
- Host: localhost:3306
- Database: erp_estoque
- User: erp_user / Password: erp_password
