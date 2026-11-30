# Centro Goiano da Visão — Activos SEO / GEO / AEO

Archivos de rastreo, datos estructurados y contexto para buscadores y asistentes de IA de [centrogoianodavisao.com.br](https://centrogoianodavisao.com.br/).

**Objetivo:** más citas y contactos, y mayor presencia en Google y en asistentes como ChatGPT, Gemini y Perplexity.

## Datos del cliente

| Campo | Valor |
|---|---|
| Nombre | Centro Goiano da Visão |
| Tipo | Clínica oftalmológica (`MedicalClinic`) |
| Dirección | Rua 08, nº 646, 1º andar, Edifício Clínico Jacob Facuri, Setor Central, Goiânia–GO, CEP 74013-030, Brasil |
| Teléfono y WhatsApp | (62) 93618-0791 (`+5562936180791`) |
| Horario | Lunes a viernes, 8h a 18h (sin atención 24 horas) |
| Idioma | `pt-BR` |
| Instagram | [@centrogoianodavisao](https://www.instagram.com/centrogoianodavisao/) |

## Estado a 29/11/2026

Los cambios están en local, **sin publicar y sin commit**. El sitio responde desde Vercel con Next.js.

| Archivo | URL de producción | En vivo |
|---|---|---|
| `robots.txt` | `/robots.txt` | Versión anterior, con `ai-train=no` |
| `llms.txt` | `/llms.txt` | Versión anterior |
| `llms-full.txt` | `/llms-full.txt` | No publicado (404) |
| `home.json` | JSON-LD en la home | Versión anterior |
| `sitemap.xml` | `/sitemap.xml` | Publicado sin `lastmod` |
| `site.webmanifest` | `/site.webmanifest` | No publicado (404) y sin enlace en el HTML |

Documentos internos, que **no se publican en el sitio**:

- `README.md`: este documento.
- [`PENDENCIAS-CLIENTE.md`](PENDENCIAS-CLIENTE.md): decisiones, datos y accesos que se piden al cliente, en portugués.

## Qué contiene cada archivo

- **`robots.txt`:** un grupo por agente (búsqueda, solicitudes de usuario y entrenamiento), con `Content-Signal`. Bloquea `/api/` y `/admin/`.
- **`llms.txt`:** resumen según [llmstxt.org](https://llmstxt.org/): título, cita de resumen, datos clave y secciones de enlaces.
- **`llms-full.txt`:** información completa en Markdown: áreas, médicos, exámenes, cirugías, ubicación y preguntas frecuentes. Es una convención; `llmstxt.org` no la define.
- **`home.json`:** `@graph` con `WebSite`, `WebPage`, `FAQPage` (las siete preguntas visibles), `ImageObject`, `MedicalClinic` y nueve `Person`, con la consulta y los exámenes como `availableService`.
- **`sitemap.xml`:** la home, única URL declarada.
- **`site.webmanifest`:** nombre, color de marca e iconos.

## Publicación

1. Resolver antes los puntos de prioridad alta y la decisión sobre IA de `PENDENCIAS-CLIENTE.md`.
2. Copiar a `public/` del proyecto web: `robots.txt`, `llms.txt`, `llms-full.txt`, `sitemap.xml` y `site.webmanifest`. Si Next.js genera alguno desde `app/`, actualizar esa fuente en lugar de duplicarlo.
3. Enlazar el manifest en el `<head>`: `<link rel="manifest" href="/site.webmanifest">`.
4. Sustituir el JSON-LD actual de la home por el contenido de `home.json`, dentro de `<script type="application/ld+json">`. Debe quedar un solo bloque.
5. Poner en `lastmod` (`sitemap.xml`) la fecha real del cambio.
6. Comprobar que `/llms.txt`, `/llms-full.txt`, `/robots.txt` y `/site.webmanifest` respondan con código 200.
7. Validar la home en la [prueba de resultados enriquecidos](https://search.google.com/test/rich-results) y en el [validador de Schema.org](https://validator.schema.org/).
8. Enviar el sitemap en Search Console.

## Reglas de contenido

- **Solo lo visible o verificado.** El marcado debe corresponder con el texto de la página ([políticas de datos estructurados](https://developers.google.com/search/docs/appearance/structured-data/sd-policies)). Si cambia la web, actualizar `home.json`, `llms.txt` y `llms-full.txt`. Excepción: `foundingDate` no aparece en la página; procede del JSON-LD publicado y falta confirmarla.
- **Publicidad médica.** Aplica la [Resolución CFM 2.336/2023](https://sistemas.cfm.org.br/normas/arquivos/resolucoes/BR/2023/2336_2023.pdf): sin promesas de resultado ni superlativos; «especialista» solo con RQE.
- **Dra. Anne Moura Almeida:** la página muestra córnea, catarata y cirugía refractiva con CRM y sin RQE, y los archivos lo reflejan (30/11/2026). **Riesgo pendiente** frente a la Resolución CFM 2.336/2023: confirmar el RQE o corregir primero la página y después los archivos.
- **Cirugías:** se describen como realizadas en otro hospital oftalmológico. No presentarlas como servicio prestado en la clínica.
- **`FAQPage`:** incluido a petición del usuario (30/11/2026), con el texto literal de la página. [Google retiró ese resultado enriquecido en mayo de 2026](https://developers.google.com/search/updates), así que no genera ningún resultado visual en Google.
- **Imágenes:** las URLs de `/_next/static/` llevan un hash. Revisarlas tras cada build.
- **Expectativas:** [Google no usa `llms.txt` ni exige marcado especial para sus funciones de IA](https://developers.google.com/search/docs/fundamentals/ai-optimization-guide). Ningún archivo garantiza recomendaciones.

## Rastreadores de IA

La versión local permite búsqueda, respuestas y entrenamiento (`ai-train=yes`). **Requiere aprobación del cliente**, porque la publicada bloquea el entrenamiento.

- Bloquear `Google-Extended` también impide [usar el contenido como fuente en la app Gemini](https://developers.google.com/crawling/docs/crawlers-fetchers/google-common-crawlers); no afecta a Google Search.
- Algunos agentes activados por usuarios, como `ChatGPT-User` o `Perplexity-User`, pueden no aplicar `robots.txt`.
- `Content-Signal` no forma parte de RFC 9309, y Lighthouse puede [marcar la línea como directiva desconocida](https://developer.chrome.com/docs/lighthouse/seo/invalid-robots-txt).
- El grupo de trabajo [IETF AI Preferences](https://datatracker.ietf.org/doc/draft-ietf-aipref-attach/) prepara la regla `Content-Usage`. Era un borrador en la fecha de revisión y no se ha añadido.

Revisar los nombres de los agentes en la documentación de cada proveedor: [Google](https://developers.google.com/crawling/docs/crawlers-fetchers/google-common-crawlers), [OpenAI](https://developers.openai.com/api/docs/bots), [Anthropic](https://support.claude.com/en/articles/8896518-does-anthropic-crawl-data-from-the-web-and-how-can-site-owners-block-the-crawler), [Perplexity](https://docs.perplexity.ai/guides/bots), [Apple](https://support.apple.com/en-us/119829), [Amazon](https://developer.amazon.com/amazonbot), [Meta](https://developers.facebook.com/docs/sharing/webmasters/web-crawlers), [Mistral](https://docs.mistral.ai/robots) y [DuckDuckGo](https://duckduckgo.com/duckduckgo-help-pages/results/duckassistbot/). `CCBot`, `Bytespider` y `cohere-ai` se conservan de la versión publicada y no se contrastaron en esta revisión.

## Validación local

Desde esta carpeta:

```bash
python3 -m json.tool home.json > /dev/null && echo "home.json OK"
python3 -m json.tool site.webmanifest > /dev/null && echo "site.webmanifest OK"
python3 -c "import xml.dom.minidom as m; m.parse('sitemap.xml')" && echo "sitemap.xml OK"
```

## Historial

| Fecha | Cambio |
|---|---|
| 29/11/2026 | Actualización de `robots.txt`, `llms.txt`, `llms-full.txt`, `home.json` y `site.webmanifest` tras contrastarlos con la home en vivo y la documentación oficial. Sin auditoría completa. Creación de `README.md` y `PENDENCIAS-CLIENTE.md`. |
| 30/11/2026 | `home.json`: se añade `FAQPage`, la consulta, las descripciones de las áreas, la lista de cirugías, el estacionamiento y los textos de las fotos visibles; `CRM-GO` pasa a `CRM` y «Médico(a) Oftalmologista» a «Médico(a)», como en la web; se quitan `dateModified` y una imagen que no se ve en la página. `llms.txt` y `llms-full.txt` alineados con la página en vivo. |
