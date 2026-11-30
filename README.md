# GEO (Generative Engine Optimization) — Repositorio Central de Assets y Schemas

Repositorio centralizado con los activos técnicos, configuraciones y marcado semántico diseñados para la optimización en motores de búsqueda impulsados por Inteligencia Artificial (**GEO - Generative Engine Optimization** / LLM SEO).

Este proyecto contiene los artefactos necesarios para facilitar el rastreo, indexación, comprensión contextual y citación por parte de asistentes y motores de búsqueda generativa tales como **SearchGPT / OpenAI**, **Perplexity AI**, **Claude / Anthropic**, **Google Gemini / AI Overviews** y **Microsoft Copilot**.

---

## 📁 Clientes y Proyectos Actuales

El repositorio está organizado por directorios correspondientes a cada cliente/marca. Cada uno tiene su propio `README.md` con los datos del cliente y el detalle de sus archivos.

| Directorio | Cliente / Entidad | Sector | Tipos de Schema principales |
| :--- | :--- | :--- | :--- |
| [`centrogoianodavisao/`](centrogoianodavisao/README.md) | **Centro Goiano da Visão** | Salud / Clínica oftalmológica | `MedicalClinic`, `Person`, `MedicalTest` |
| [`consciente/`](consciente/README.md) | **Consciente Construtora e Incorporadora** | Inmobiliario / Construcción | `RealEstateAgent`, `GeneralContractor`, `ApartmentComplex` |
| [`drricardobittar/`](drricardobittar/README.md) | **Dr. Ricardo Bittar** | Salud / Oftalmología (catarata, retina y vítreo) | `IndividualPhysician`, `Person`, `MedicalWebPage` |
| [`hospitaljacobfacuri/`](hospitaljacobfacuri/README.md) | **Hospital Jacob Facuri** | Salud / Hospital general y centro clínico | `Hospital`, `EmergencyService`, `MedicalClinic`, `Physician` |
| [`reserva35/`](reserva35/README.md) | **Reserva 35** | Vinos y destilados, gastronomía y eventos | `LiquorStore`, `BarOrPub`, `Restaurant`, `EventVenue` |

Todos los clientes son de Goiânia (GO, Brasil) y sus contenidos están en `pt-BR`.

**Relaciones entre clientes.** Conviene revisarlas al cambiar datos compartidos:

- El Dr. Ricardo Bittar (CRM-GO 14978) figura también entre los médicos del Centro Goiano da Visão.
- El Hospital Jacob Facuri presenta su área de oftalmología a través del Centro Goiano da Visão.

---

## 🧱 Anatomía de los Assets de GEO

Todos los directorios comparten `llms.txt`, `llms-full.txt`, `robots.txt`, `sitemap.xml`, `site.webmanifest` y `README.md`. El marcado JSON-LD y algunos extras varían:

| Directorio | JSON-LD | Particularidades |
| :--- | :--- | :--- |
| `centrogoianodavisao/` | `home.json` | `PENDENCIAS-CLIENTE.md` (decisiones y accesos pendientes) |
| `consciente/` | `home.json` | El archivo de robots se llama `robots.txt.txt` |
| `drricardobittar/` | `schema/` (6 archivos) | — |
| `hospitaljacobfacuri/` | `schema/` (10 archivos) | — |
| `reserva35/` | `home.json`, `cestas-presentes.json` | `wordpress_llms.php`, con contenido distinto al de los archivos sueltos |

### 1. `llms.txt` (propuesta para LLMs)
- **Propósito:** Resumen conciso en Markdown para agentes de IA, según la propuesta de [llmstxt.org](https://llmstxt.org/). [Google Search no lo utiliza](https://developers.google.com/search/docs/fundamentals/ai-optimization-guide).
- **Contenido:** Propuesta de valor, información crítica de contacto, horarios, servicios clave y enlaces a la documentación detallada.
- **Ubicación en producción:** Debe servirse en la raíz del dominio: `https://dominio.com.br/llms.txt`.

### 2. `llms-full.txt` (Base de Conocimiento Profunda)
- **Propósito:** Documento canónico exhaustivo para ingesta profunda de contexto en ventanas grandes de contexto de LLMs. Es una convención; `llmstxt.org` no la define.
- **Contenido:** Matriz completa de servicios, cuerpo médico con registros (CRM/RQE), catálogo de exámenes y cirugías, preguntas frecuentes (FAQ) y políticas.
- **Ubicación en producción:** Servir en: `https://dominio.com.br/llms-full.txt`.

### 3. Marcado Semántico JSON-LD (`*.json`)
- **Propósito:** Grafos de conocimiento estructurados bajo la especificación de **Schema.org** (`@graph`).
- **Archivos habituales:**
  - `home.json` (en la raíz del cliente o en `schema/`) o `hospital.json`: Marcado de la página principal, con identidad, contacto, dirección y servicios.
  - Un archivo por página, como `corpo-clinico.json`, `especialidades.json`, `catarata.json` o `cestas-presentes.json`.
- **Ubicación en producción:** Inyectar en el HTML (`<script type="application/ld+json">`) de las páginas correspondientes.

### 4. `robots.txt` (Directivas para Agentes de IA)
- **Propósito:** Configurar directivas específicas para rastreadores de IA modernos y señales de contenido (`Content-Signal`).
- **Bots contemplados:** `OAI-SearchBot`, `ChatGPT-User`, `Claude-SearchBot`, `Claude-User`, `PerplexityBot`, `GoogleOther`, `Google-Agent`, entre otros.
- **Señal de contenido:** Línea `Content-Signal: search=yes, ai-input=yes, ai-train=yes` dentro de los grupos del archivo. No forma parte del estándar RFC 9309.
- **Entrenamiento de IA:** Es una decisión de cada cliente. Las reglas `Allow` y `Disallow` deben ser coherentes con la señal; hoy `consciente/` bloquea los robots de entrenamiento y a la vez declara `ai-train=yes`.
- **Ubicación en producción:** `https://dominio.com.br/robots.txt`.

### 5. `sitemap.xml` & `site.webmanifest`
- **`sitemap.xml`:** Índice canónico de páginas públicas para garantizar un rastreo eficiente.
- **`site.webmanifest`:** Metadatos de Progressive Web App (PWA), colores institucionales e iconos.

---

## 🚀 Guía de Implementación en Producción

Antes de publicar, revisar los puntos pendientes en el `README.md` de cada cliente.

### Servir Archivos Estáticos (`llms.txt`, `llms-full.txt`, `robots.txt`)

En **WordPress** (por ejemplo, Reserva 35) los archivos pueden subirse a la raíz o servirse con un fragmento PHP como `reserva35/wordpress_llms.php`. Usar una sola de las dos vías y mantenerla sincronizada.

En frameworks modernos como **Next.js**, **Astro** o **Nuxt**:
- Copiar los archivos a la carpeta `public/` del proyecto web:
  ```bash
  public/
  ├── llms.txt
  ├── llms-full.txt
  ├── robots.txt
  ├── sitemap.xml
  └── site.webmanifest
  ```

En servidores web convencionales (**Nginx** / **Apache**):
- Colocar los archivos directamente en el `document_root`. Asegurarse de que el tipo MIME para `.txt` sea `text/plain; charset=utf-8`.

### Inyección de JSON-LD en HTML

Para implementar los esquemas de Schema.org en las vistas de la aplicación, pegar el contenido completo del archivo `.json`, que ya incluye `@context` y `@graph`:

```html
<script type="application/ld+json">
  <!-- Sustituir este comentario por el contenido completo del archivo .json -->
</script>
```

Reemplazar los bloques JSON-LD anteriores de la página para no duplicar entidades.

---

## 🛠️ Validación y Control de Calidad

Antes de desplegar cualquier cambio a producción, se recomienda verificar los assets con las siguientes herramientas:

1. **Validación de Schema.org:**
   - [Schema.org Validator](https://validator.schema.org/)
   - [Google Rich Results Test](https://search.google.com/test/rich-results)
2. **Validación de Robots.txt y Sitemaps:**
   - [Google Search Console — Informe de robots.txt](https://support.google.com/webmasters/answer/6062598)
3. **Revisión de formato de `llms.txt`:**
   - [Especificación en llmstxt.org](https://llmstxt.org/)
4. **Validación de sintaxis (JSON, manifest y XML), desde la raíz del repositorio:**
   ```bash
   for f in */*.json */schema/*.json */*.webmanifest; do
     python3 -m json.tool "$f" > /dev/null && echo "$f OK"
   done
   for f in */sitemap.xml; do
     python3 -c "import sys, xml.dom.minidom as m; m.parse(sys.argv[1])" "$f" && echo "$f OK"
   done
   ```

---

## ➕ Procedimiento para Añadir un Nuevo Cliente

Para integrar un nuevo cliente al flujo de GEO:

1. **Crear el directorio:**
   ```bash
   mkdir nombrecliente
   ```
2. **Generar los assets base:**
   - `llms.txt`: Resumen ejecutivo y enlaces canónicos.
   - `llms-full.txt`: Documentación exhaustiva para contextualización.
   - `robots.txt`: Directivas amigables con bots de búsqueda generativa.
   - `home.json` o `schema/`: Schema.org de la entidad principal y, si hace falta, un archivo por página.
   - `sitemap.xml`: Estructura canónica de URLs.
   - `site.webmanifest`: Nombre, colores e iconos.
   - `README.md`: Datos del cliente, destino de cada archivo y puntos pendientes.
3. **Verificar sintaxis:** Validar los archivos JSON y URLs canónicas.
4. **Commit y Documentación:** Registrar la nueva entidad en las dos tablas de este `README.md`.
