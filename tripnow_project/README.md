# TripNow — Projeto de Página Web (PHP, CSS, JavaScript)

**Resumo:**  
TripNow é um protótipo de plataforma para descoberta de destinos e roteiros de viagem. Feito para apresentação acadêmica usando PHP sem banco de dados (dados em `destinations.php`).

**Arquivos principais:**
- `index.php` — Página inicial com listagem e filtros.
- `destinations.php` — Dados de exemplo (array PHP).
- `destination.php` — Página de detalhe e formulário de solicitação.
- `admin.php` — Formulário demo para criar destino (não persiste).
- `contact_send.php` — Recebe formulário (demo).
- `styles.css`, `script.js` — Frontend.

**Como usar localmente:**
1. Rode:
   ```
   php -S localhost:8000
   ```
2. Acesse `http://localhost:8000`.

**Extensões recomendadas:**
- Persistir dados em MySQL (CRUD).  
- Implementar autenticação para criar destinos.  
- Integrar API de mapas para rotas.  
