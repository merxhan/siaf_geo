# Dr. Ricardo Bittar — SEO / GEO / AEO

Archivos para mejorar la presencia en Google y en las respuestas de IA, y para conseguir
más citas en Goiânia, Goiás.

Sitio: https://drricardobittar.com.br/ · Última revisión: 30/11/2026

## Datos oficiales del cliente

Usar exactamente estos datos en el sitio, los perfiles y los directorios.

| Dato | Valor |
|---|---|
| Nombre completo | Dr. Ricardo Henrique Goulart Bittar |
| Nombre de marca | Dr. Ricardo Bittar |
| Profesión | Médico oftalmologista |
| Registro | CRM-GO 14978 · RQE 10399 |
| Atuação | Catarata, retina e vítreo |
| Formación publicada | Especialização em Retina Clínica e Cirúrgica, Santa Casa de Belo Horizonte |
| Lugar de atención | Hospital de Olhos de Goiânia |
| Dirección | Av. Dr. Ismerino Soares de Carvalho, 251, Setor Aeroporto, Goiânia/GO, 74075-040 |
| Teléfono oficial y WhatsApp | (62) 99108-3303 · https://wa.me/5562991083303 |
| Agendamiento | Con Patrícia, de lunes a viernes, de 8h a 18h |
| Tipo de atención | Somente particular |
| Mapa | https://maps.app.goo.gl/GDHXd8AqjskFLZ7T8 |
| Instagram oficial | https://www.instagram.com/dr.ricardobittar |
| Doctoralia | https://www.doctoralia.com.br/perfil/ricardo-bittar |

## Archivos

| Archivo | Para qué sirve | Dónde va |
|---|---|---|
| `robots.txt` | Permite buscadores, bots de respuesta de IA y entrenamiento | Raíz del dominio |
| `sitemap.xml` | Las 6 URL del sitio | Raíz del dominio |
| `llms.txt` | Resumen para sistemas que lo lean | Raíz del dominio |
| `llms-full.txt` | Texto completo de las páginas | Raíz del dominio |
| `site.webmanifest` | Nombre, colores, icono y accesos directos | Raíz del dominio |
| `schema/home.json` | Datos estructurados de la página principal | `<head>` de `/` |
| `schema/catarata.json` | Datos estructurados | `<head>` de `/catarata/` |
| `schema/retinopatia-diabetica.json` | Datos estructurados | `<head>` de `/retinopatia-diabetica/` |
| `schema/descolamento-de-retina.json` | Datos estructurados | `<head>` de `/descolamento-de-retina/` |
| `schema/dmri-degeneracao-macular.json` | Datos estructurados | `<head>` de `/dmri-degeneracao-macular/` |
| `schema/oclusao-vascular-da-retina.json` | Datos estructurados | `<head>` de `/oclusao-vascular-da-retina/` |
| `PLAN-SEO-GEO-AEO.md` | Problemas detectados, acciones, textos y fuentes oficiales | No se publica |

## Cómo publicar

1. Respaldar los archivos actuales del servidor.
2. Subir a la raíz `robots.txt`, `sitemap.xml`, `llms.txt`, `llms-full.txt` y
   `site.webmanifest`. Enlazar el manifest en el `<head>`:
   `<link rel="manifest" href="/site.webmanifest">`.
3. En cada página, **reemplazar** los bloques JSON-LD actuales por el contenido de su
   archivo de `schema/`, dentro de `<script type="application/ld+json">`. No dejar los
   bloques antiguos: duplicarían las entidades.
4. Mostrar el nombre completo en la página principal.
5. Validar las 6 URL en [Rich Results Test](https://search.google.com/test/rich-results)
   y [validator.schema.org](https://validator.schema.org/).
6. Enviar el sitemap en Google Search Console y Bing Webmaster Tools.

Los cambios de HTML y de hosting están en la sección 3 del plan.

## Reglas al editar

- Mantener el `@id` `https://drricardobittar.com.br/#organization` para el médico.
- Marcar en JSON-LD solo contenido visible en la página.
- Cada `FAQPage` reproduce literalmente todos los títulos en forma de pregunta de su
  página y su respuesta completa. Quedan fuera las cifras destacadas, los pies de figura
  y los avisos anteriores a la primera pregunta (sí están en `llms-full.txt`). Si cambia
  el texto de una página, actualizar su `FAQPage` y `llms-full.txt`.
- Al hospital se le atribuyen solo nombre y dirección, no la web, el logo ni el teléfono
  del médico.
- Publicidad médica (Res. CFM 2.336/2023): identificar con nombre, "médico", CRM y RQE;
  sin promesas de resultado ni superlativos.
- El WhatsApp es un canal de citas, no un servicio de urgencias.
- Cambiar `lastmod`, `dateModified` y `lastReviewed` solo cuando cambie el contenido, con
  la fecha real de la revisión médica.
- Si cambia un dato, actualizarlo en `schema/`, `llms.txt`, `llms-full.txt` y en esta tabla.

## Decisiones

- **Entrenamiento de IA:** permitido, para fortalecer la marca del médico.
- **llms.txt:** se publica para otros sistemas; Google Search lo ignora.

## Pendiente de confirmar

1. Denominación exacta registrada en CREMEGO con el RQE 10399. De ello depende la frase
   "Especialista em retina" del sitio actual.
2. Si (62) 99108-3303 recibe también llamadas de voz.
3. Días y horas en que atiende el médico.
4. Si el valor de la consulta puede publicarse.
5. Quién administra el perfil de Doctoralia y si hay otras cuentas de Instagram oficiales.
