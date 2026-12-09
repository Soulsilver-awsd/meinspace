# MeInSpace — Especificaciones (índice)

Plataforma multitenant tipo Linktree: cada usuario es su propio tenant y tiene una única landing pública en `/{slug}`, armada a partir de sus parámetros (fondo, foto, bio y elementos).

**Stack:** Laravel 13 · PHP 8.4 · PostgreSQL 16 · Laravel Breeze (Blade) · Tailwind CSS v4 · Vite · Docker Compose · MinIO (S3-compatible).

> **Estado (2026-12-08):** fases 1–8 implementadas y probadas en el entorno Docker local — datos, slugs, middlewares, CRUD de elementos con aislamiento, landing pública con contador de clics, perfil con avatar en MinIO, stats, interfaz completa (landing principal, login blanco/negro autodetectado, editor con modal de redes y lista sortable persistida) y tests obligatorios. La fase 9 (producción) está fuera de alcance por decisión de producto: el entorno es local Docker y no habrá despliegue productivo. Al completar trabajo, actualizar acá el estado y marcar la fase en [05](05-pruebas-y-fases.md).

## Documentos

| Archivo | Secciones | Contenido |
|---|---|---|
| [01-alcance-y-terminologia.md](01-alcance-y-terminologia.md) | §1–§2 | Alcance del MVP, qué queda fuera, almacenamiento de objetos y terminología |
| [02-reglas-de-negocio.md](02-reglas-de-negocio.md) | §3 | Reglas: límite de 7 elementos, slugs, URLs, fondos y avatar en MinIO, aislamiento |
| [03-modelo-de-datos.md](03-modelo-de-datos.md) | §4–§5, §9 | Tablas `backgrounds`/`users`/`elements`, catálogo de 6 fondos, enum `ElementType` y estructura de archivos |
| [04-rutas-y-seguridad.md](04-rutas-y-seguridad.md) | §6–§8 | Rutas y slugs reservados, middlewares, aislamiento entre tenants |
| [05-pruebas-y-fases.md](05-pruebas-y-fases.md) | §10–§12 | Pruebas obligatorias, fases de construcción y decisiones pendientes |

## Cómo leerla

- Empezá por [01](01-alcance-y-terminologia.md); después leé solo el documento de la tarea (datos, rutas, etc.).
- Los números de sección (§) se conservan de la especificación monolítica original: las referencias cruzadas (§3.7, §6…) siguen siendo válidas en cualquier archivo.
- Cada hecho vive en **un solo** documento. Si algo se repite acá, el índice perdió: corregilo en el documento dueño y dejá acá solo el enlace.
- La fuente de verdad de los slugs reservados es `config/meinspace.php`; la lista en [04](04-rutas-y-seguridad.md) es solo de referencia.
