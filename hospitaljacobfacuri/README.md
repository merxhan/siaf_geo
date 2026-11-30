# Hospital Jacob Facuri — Activos SEO / GEO

Archivos de rastreo, datos estructurados y contexto para buscadores y asistentes de IA de
[jacobfacuri.com.br](https://jacobfacuri.com.br/).

Documento interno: **no se publica en el sitio**. Contenido basado solo en los archivos de
esta carpeta a 29/11/2026; no se ha contrastado con el sitio en vivo.

## Datos del cliente

| Campo | Valor |
|---|---|
| Nombre | Hospital Jacob Facuri e Centro Clínico |
| Razón social | Hospital e Maternidade São Marcos Ltda |
| CNPJ / CNES | 01.554.104/0001-00 / 2337800 |
| Registro CREMEGO | CRM nº 107 |
| Director técnico y clínico | Ibrahim Jacob Facuri, CRM-GO 4506 |
| Tipo | Hospital privado general con centro clínico, fundado en 1957 |
| Dirección | Rua 08, nº 657, Centro, Goiânia–GO, CEP 74013-030 |
| Coordenadas | -16.6732056, -49.259802 |
| WhatsApp (agendamiento) | +55 (62) 99902-2623 |
| Teléfonos | (62) 3621-1919 y (62) 3621-1900 |
| Correos | consultas@, contato@ y ouvidoria@jacobfacuri.com.br |
| Horario | Pronto-socorro 24 horas todos los días; centro clínico y central de agendamiento, lunes a viernes de 8h a 18h |
| Idioma | `pt-BR` |
| Mapa | https://maps.app.goo.gl/DcSyeCZZJVirfKrGA |
| Redes | [Instagram](https://www.instagram.com/jacob.facuri/), [YouTube](https://www.youtube.com/@jacob.facuri), [Facebook](https://www.facebook.com/hospitaljacobfacuri), [LinkedIn](https://www.linkedin.com/company/hospital-jacob-facuri/) |

## Capacidad y servicios que describen los archivos

- 249 camas, unos 13.500 m² construidos y acreditación ONA nivel 3.
- Pronto-socorro 24h, centro quirúrgico con 7 salas, UCI adulto (51 camas) y neonatal
  (30 camas), hemodinámica 24h y Câncer Center (con Ingoh).
- Radiología e imagen (con Clínica da Imagem) y centro diagnóstico.
- Centro clínico con más de 30 consultorios, 134 profesionales y 24 especialidades.
- Pacientes particulares y 18 aseguradoras (convênios).
- Oftalmología a través del Centro Goiano da Visão, cliente documentado en
  [`../centrogoianodavisao/`](../centrogoianodavisao/README.md).

## Archivos

| Archivo | Contenido | Destino en producción |
|---|---|---|
| `robots.txt` | 22 grupos, todos con rastreo y entrenamiento permitidos (`ai-train=yes`); bloquea `/keystatic/` y `/api/` | `/robots.txt` |
| `llms.txt` | Resumen, canales de contacto y enlaces por servicio, especialidad y portal del paciente | `/llms.txt` |
| `llms-full.txt` | Información completa, listado nominal de los 134 profesionales y preguntas frecuentes | `/llms-full.txt` |
| `sitemap.xml` | 202 URL: 44 páginas generales, 24 de especialidad y 134 de profesionales; sin `lastmod` | `/sitemap.xml` |
| `site.webmanifest` | Nombre, colores (`#0a2540`) e icono `/icone-512.png` | `/site.webmanifest` |
| `schema/` | 10 archivos JSON-LD, uno por página | `<head>` de cada página |

## Carpeta `schema/`

Todos tienen `dateModified` 25/11/2026.

| Archivo | Página | Contenido principal |
|---|---|---|
| `hospital.json` | `/` | `Hospital`, departamentos, catálogo de servicios y preguntas frecuentes |
| `pronto-socorro-24h.json` | `/pronto-socorro-24h/` | `EmergencyService` |
| `centro-cirurgico.json` | `/centro-cirurgico/` | Departamento y catálogo de cirugías |
| `centro-clinico-consultorios.json` | `/centro-clinico-consultorios/` | `MedicalClinic` y catálogo |
| `centro-diagnostico.json` | `/centro-diagnostico/` | `DiagnosticLab` y exámenes |
| `radiologia-diagnostica-digital.json` | `/radiologia-diagnostica-digital/` | `DiagnosticLab` y pruebas de imagen |
| `corpo-clinico.json` | `/corpo-clinico/` | 134 nodos `Physician` |
| `especialidades.json` | `/especialidades/` | 24 especialidades |
| `convenios.json` | `/convenios/` | Lista de aseguradoras |
| `contato.json` | `/contato/` | Contactos y departamentos |

Las demás URL del sitemap no tienen archivo JSON-LD en esta carpeta.

## Reglas al editar

- Mantener el `@id` `https://jacobfacuri.com.br/#organization` para el hospital.
- Los departamentos y el catálogo general se definen en `hospital.json`; otras páginas
  los referencian por `@id` sin definirlos todos. Un validador que analice una sola
  página no resolverá esas referencias.
- **Endoscopia:** solo con cita o para pacientes ingresados. Nunca presentarla como
  urgencia; el pronto-socorro no la ofrece.
- Las cifras (camas, profesionales, especialidades, aseguradoras) se repiten en
  `llms.txt`, `llms-full.txt`, `site.webmanifest` y `schema/`. Al cambiar una,
  actualizar todos.
- Al dar de alta o baja a un profesional, actualizar `sitemap.xml`,
  `schema/corpo-clinico.json`, `llms.txt` y `llms-full.txt`.
- Incluir el aviso de que el contenido es informativo y no sustituye la consulta médica.

## Historial

El commit `ee31ddd` movió los JSON-LD de la raíz a `schema/` y retiró `clinica.json`.

## Validación local

Desde esta carpeta:

```bash
for f in schema/*.json site.webmanifest; do
  python3 -m json.tool "$f" > /dev/null && echo "$f OK"
done
python3 -c "import xml.dom.minidom as m; m.parse('sitemap.xml')" && echo "sitemap.xml OK"
```
