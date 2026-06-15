# Portal B2B Núcleo

Portal de acesso para empresas parceiras, com **login**, **dashboard de
Business Intelligence** (gráficos com Chart.js) e acompanhamento de
**pedidos/solicitações**. Desenvolvido em PHP (orientado a objetos, com
PDO) e MySQL, seguindo a identidade visual do site institucional Núcleo
(tema escuro, tipografia mono nos títulos, accent verde-limão).

## Requisitos

- PHP 8.x com extensão `pdo_mysql`
- MySQL ou MariaDB
- Servidor web (Apache/Nginx) ou o servidor embutido do PHP

## Instalação

1. Crie o banco executando o script `sql/portal.sql` no MySQL:
   ```bash
   mysql -u root -p < sql/portal.sql
   ```
2. Ajuste as credenciais em `config/database.php` se necessário.
3. Suba o servidor a partir da raiz do projeto:
   ```bash
   php -S localhost:8001
   ```
4. Acesse `http://localhost:8001` — você será redirecionado para o login.

## Login de demonstração

| E-mail                       | Senha         |
|-------------------------------|---------------|
| contato@andrade.com           | parceiro123   |
| contato@silvafilhos.com       | parceiro123   |
| contato@techoffice.com        | parceiro123   |

## Funcionalidades

### Login
Autenticação com senha criptografada (bcrypt via `password_hash` /
`password_verify`) e sessão por empresa. Cada empresa só acessa os
próprios dados.

### Dashboard BI
KPIs: total de pedidos, valor total contratado, pedidos em andamento e
pedidos concluídos. Dois gráficos alimentados diretamente pelo banco:
- **Volume contratado por mês** (gráfico de barras, últimos 6 meses)
- **Distribuição de pedidos por status** (gráfico de rosca)

### Meus pedidos
Lista as solicitações da empresa logada. Permite criar uma nova
solicitação (descrição + valor estimado) e cancelar solicitações que
ainda estejam com status "pendente".

## Estrutura de pastas

```
portal/
├── config/database.php   # Conexão PDO
├── config/auth.php        # Sessão e controle de login
├── includes/               # Header e footer compartilhados
├── assets/css/style.css    # Estilo (tema escuro, mono)
├── auth/                     # Login e logout
├── dashboard/                 # Dashboard BI com Chart.js
├── pedidos/                    # Solicitações da empresa logada
└── sql/portal.sql             # Script de criação do banco
```
