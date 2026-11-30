# Reserva 35 — Activos SEO / GEO

Archivos de rastreo, datos estructurados y contexto para buscadores y asistentes de IA de
[reserva35.com.br](https://reserva35.com.br/).

Documento interno: **no se publica en el sitio**. Contenido basado solo en los archivos de
esta carpeta a 29/11/2026; no se ha contrastado con el sitio en vivo.

> **Atención:** `wordpress_llms.php` y los archivos sueltos **no dicen lo mismo**. Ver
> [Dos versiones del contenido](#dos-versiones-del-contenido) antes de publicar.

## Datos del cliente

| Campo | Valor |
|---|---|
| Nombre | Reserva 35 Vinhos e Destilados |
| Tipo | Bodega y licorería con restaurante, bar y espacios para eventos |
| Dirección | Rua 1137, nº 35, Setor Marista, Goiânia–GO, CEP 74180-160 |
| Coordenadas | -16.6984657, -49.2576028 |
| WhatsApp bodega, regalos y cestas | +55 (62) 98192-3535 |
| WhatsApp eventos y reservas | +55 (62) 98240-1403 |
| Horario (según JSON-LD) | Lunes, martes y sábado, 9h a 20h; miércoles a viernes, 9h a 22h; domingo, 9h a 15h |
| Idioma | `pt-BR` |
| Redes | [Instagram](https://www.instagram.com/reserva.35/), [Facebook](https://www.facebook.com/reserva35oficial/) |
| Mapa | https://maps.google.com/maps?cid=1900475387961883001 |
| CMS | WordPress |
| Aviso legal | Prohibida la venta y el consumo de alcohol a menores de 18 años |

## Oferta que describen los archivos

- Más de 5.000 etiquetas de 33 países, con sommeliers; gastronomía de la chef Lorena Calil.
- 14 cestas y estuches de Navidad 2026 (R$ 99,90 a R$ 2.049,90) y bolsas de cuero
  (desde R$ 89,90).
- Montaje de bodegas particulares sin coste para clientes y suministro en consigna
  (70 % pagado, 30 % consignado).
- 4 salas privadas: Nebbiolo (8), Malbec (20), Chardonnay (28) y Cabernet Sauvignon (80),
  con consumo mínimo de R$ 1.500 a R$ 5.000.
- Menús y paquetes por persona, Confraria Reserva 35 y happy hour.

## Vigencias

| Campaña o condición | Periodo |
|---|---|
| Black Friday (`SaleEvent`) | 20/11/2026 a **30/11/2026** |
| Navidad (`SaleEvent`) | 01/11/2026 a 31/12/2026 |
| Tarifas de eventos | Temporada 2026; en 2027, subida del 10 % |

Al terminar cada periodo, actualizar los JSON-LD, los textos y el PHP.

## Archivos

| Archivo | Contenido | Destino en producción |
|---|---|---|
| `wordpress_llms.php` | Código para WordPress que sirve los cinco archivos de abajo y añade el enlace al manifest y `theme-color` en el `<head>` | Código del sitio (fragmento PHP) |
| `robots.txt` | 15 grupos, todos con rastreo y entrenamiento permitidos (`ai-train=yes`) | `/robots.txt` |
| `llms.txt` | Resumen, cestas con precios, servicios, salas y contacto | `/llms.txt` |
| `llms-full.txt` | Catálogo completo, tarifas, condiciones y preguntas frecuentes | `/llms-full.txt` |
| `sitemap.xml` | 13 URL con `lastmod` 17/11/2026 | `/sitemap.xml` |
| `site.webmanifest` | Nombre, colores (`#9E1B1E`), icono y 4 accesos directos | `/site.webmanifest` |
| `home.json` | Negocio (`LiquorStore`, `BarOrPub`, `Restaurant`, `EventVenue`), campañas, catálogos de cestas, eventos y servicios, y preguntas frecuentes | JSON-LD en la home |
| `cestas-presentes.json` | Negocio, campañas, catálogo de productos con precios y preguntas frecuentes | JSON-LD en `/cestas-presentes/` |

## Dos versiones del contenido

El fragmento PHP lleva incrustadas sus propias copias de `robots.txt`, `llms.txt`,
`llms-full.txt`, `sitemap.xml` y `site.webmanifest`. Las cinco difieren de los archivos
sueltos:

| Archivo | Versión en el PHP | Versión suelta |
|---|---|---|
| `robots.txt` | Añade `Disallow: /wp-*.php` en `*`; sitemap `/sitemap.xml` | Sitemap `/wp-sitemap.xml` |
| `llms.txt` y `llms-full.txt` | Redacción más comercial, centrada en Navidad | Redacción descriptiva |
| `sitemap.xml` | `lastmod` 29/11/2026 en varias URL y otras frecuencias | `lastmod` 17/11/2026 |
| `site.webmanifest` | Otro nombre, descripción y accesos directos | — |

Cómo se aplica cada una:

- El PHP responde a esas rutas en el hook `init`. Si en la raíz del servidor existe un
  archivo físico con el mismo nombre, normalmente el servidor lo entrega y el PHP no
  interviene.
- El archivo no empieza con `<?php`: está pensado para pegarse en un gestor de fragmentos
  o en un `functions.php` existente.

**Pendiente:** decidir cuál es la fuente de referencia y sincronizar la otra.

## Otros puntos a revisar

1. **Happy hour:** `llms.txt` y el PHP dicen que es diario desde las 17h; `llms-full.txt`
   y `home.json` dicen de lunes a sábado, desde las «16h/17h» hasta las 20h. El domingo
   se cierra a las 15h. Confirmar días y hora de inicio.
2. **Alquiler de salas:** el PHP anuncia «Sem Cobrança de Aluguel de Sala», pero las
   condiciones indican que se cobra si no se alcanza el consumo mínimo.
3. **Superlativos:** «A maior adega do Brasil» y «Referência número 1» necesitan
   respaldo del cliente.
4. **Valoraciones:** los JSON-LD declaran `aggregateRating` 4,7 con 239 reseñas. Google
   no muestra estrellas para reseñas que un negocio marca sobre sí mismo en
   `LocalBusiness` u `Organization`; confirmar además el origen de la cifra.

## Historial

Commits `a363e1c`, `966e92f` y `48cca2f` (alta y cambios de `wordpress_llms.php` y
`robots.txt`).

## Validación local

Desde esta carpeta:

```bash
for f in home.json cestas-presentes.json site.webmanifest; do
  python3 -m json.tool "$f" > /dev/null && echo "$f OK"
done
python3 -c "import xml.dom.minidom as m; m.parse('sitemap.xml')" && echo "sitemap.xml OK"
```
