# Consciente Construtora e Incorporadora — Activos SEO / GEO

Archivos de rastreo, datos estructurados y contexto para buscadores y asistentes de IA de
[consciente.com.br](https://consciente.com.br/).

Documento interno: **no se publica en el sitio**. Contenido basado solo en los archivos de
esta carpeta a 29/11/2026; no se ha contrastado con el sitio en vivo.

## Datos del cliente

| Campo | Valor |
|---|---|
| Nombre comercial | Consciente / Consciente Construtora e Incorporadora |
| Razón social | Consciente Construtora e Incorporadora Ltda. |
| CNPJ | 00.048.249/0001-77 |
| Fundación | 15/03/1982, por Ilézio Inácio |
| Actividad | Construcción e incorporación residencial de alto nivel |
| Dirección | Av. T-2 com T-55, Qd. 99, Lt. 09, Setor Bueno, Goiânia–GO, CEP 74215-170 (sede y Central de Decorados) |
| Ventas y visitas | (62) 3086-5000 |
| Atención al cliente | (62) 3086-5050 |
| Central de Decorados | Lunes a sábado, 8h a 19h; domingos y festivos, 8h a 17h |
| Administración | Lunes a jueves, 8h a 18h; viernes, 8h a 17h |
| Idioma | `pt-BR` |
| Mapa | https://maps.app.goo.gl/SaB9jQ1VpyweaRDEA |
| Redes | [Instagram](https://www.instagram.com/conscienteconstrutora/), [LinkedIn](https://www.linkedin.com/company/consciente-construtora), [YouTube](https://www.youtube.com/conscienteconstrutora) |
| CMS | WordPress (rutas `/wp-admin/` y `/wp-content/`) |

## Oferta que describen los archivos

| Estado | Emprendimientos (sector) |
|---|---|
| Lanzamiento | Le Blu (Marista), Obliq (Bueno) |
| En construcción | Solenne y Auro (Marista), Fascino y Elements (Oeste), Reserva 27 (Bueno), Quintas do Cerrado (zona rural) |
| Listo para habitar | Casa Brasileira (Bueno) |
| Entregados destacados | World Trade Center Goiânia, Gaia, Planet, Botanic, Mundi, Like Bueno |

Servicios: visitas y venta, personalización (Customize Consciente), orientación de
financiación, compra de terrenos y posventa.

## Archivos

| Archivo | Contenido | Destino en producción |
|---|---|---|
| `robots.txt.txt` | 22 grupos: 12 permiten el rastreo (incluido `*`) y 10 lo bloquean por completo | `/robots.txt` |
| `llms.txt` | Resumen, contacto y enlaces a servicios, 9 emprendimientos activos y páginas institucionales | `/llms.txt` |
| `llms-full.txt` | Datos institucionales, indicadores, servicios, catálogo, certificaciones y preguntas frecuentes | `/llms-full.txt` |
| `home.json` | `@graph` con la organización (`RealEstateAgent`, `GeneralContractor`, `Organization`), `OfferCatalog` (4 servicios y 9 emprendimientos), `WebSite`, `WebPage` y `FAQPage` (5 preguntas) | JSON-LD en la home |
| `sitemap.xml` | 21 URL con `lastmod`; imágenes en 8 de las 9 fichas de emprendimientos (falta Le Blu) | `/sitemap.xml` |
| `site.webmanifest` | Nombre, colores (`#0A2540`) e icono de 64×64 | `/site.webmanifest` |

## Rastreadores de IA (configuración actual)

- **Permitidos:** buscadores y agentes de respuesta (`OAI-SearchBot`, `ChatGPT-User`,
  `Claude-SearchBot`, `Claude-User`, `PerplexityBot`, `Perplexity-User`, `GoogleOther`,
  `Google-Agent`, `DuckAssistBot`, `Meta-ExternalFetcher`, `MistralAI-User`).
- **Bloqueados:** `GPTBot`, `ClaudeBot`, `anthropic-ai`, `Google-Extended`,
  `Applebot-Extended`, `CCBot`, `Bytespider`, `cohere-ai`, `Meta-ExternalAgent`,
  `Amazonbot`.

## Puntos a revisar antes de publicar

1. **Nombre del archivo:** `robots.txt.txt` tiene doble extensión; debe publicarse como
   `robots.txt`.
2. **Entrenamiento de IA:** los 10 grupos bloqueados declaran a la vez
   `ai-train=yes` y `Disallow: /`. Confirmar la decisión del cliente y alinear ambas.
3. **Imagen de Solenne:** `sitemap.xml` usa `consciente-selenne-listagem.jpg` y
   `home.json` usa `consciente-solenne-listagem.jpg`. Comprobar cuál existe.
4. **Premio de Auro:** `llms.txt` dice «premiado» y `llms-full.txt` dice «Menção
   Honrosa» en el DNA Paris Design Awards 2024. Unificar con la redacción oficial.
5. **YouTube:** `home.json` declara dos URL de canal; `llms-full.txt`, solo una.
6. **Sitemaps:** `robots.txt.txt` declara `sitemap.xml` y `sitemap_index.xml`.
   Confirmar que ambos existen.
7. **Icono:** el manifest solo ofrece 64×64; para instalación como app conviene añadir
   192×192 y 512×512.

## Validación local

Desde esta carpeta:

```bash
python3 -m json.tool home.json > /dev/null && echo "home.json OK"
python3 -m json.tool site.webmanifest > /dev/null && echo "site.webmanifest OK"
python3 -c "import xml.dom.minidom as m; m.parse('sitemap.xml')" && echo "sitemap.xml OK"
```
