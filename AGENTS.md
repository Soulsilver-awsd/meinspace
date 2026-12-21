# AGENTS.md – MeInSpace

Linktree multitenant. Cada usuario es su propio tenant con una única landing pública en `/{slug}`.
Detalle completo en `docs/README.md` (índice de la especificación, fuente de verdad; documentos numerados `docs/01-*.md` a `docs/05-*.md`).
Este es el único archivo de instrucciones para agentes: no crear `AGENTS.md` ni `CLAUDE.md` dentro de `src/`.

## Stack
Laravel 13 · PHP 8.4 · PostgreSQL 16 · Breeze (Blade) · Tailwind v4 · Vite · Docker Compose · MinIO (S3-compatible).

## Comandos
Todo se ejecuta dentro de Docker, desde la raíz del repo. Nunca PHP, Composer ni Node locales.

```bash
docker compose up -d                                   # app :8000 · vite :5173 · db :5432 · minio :9000 (consola :9001)
docker compose exec app php artisan <cmd>
docker compose exec app php artisan migrate            # migraciones (PostgreSQL del servicio db)
docker compose exec app php artisan db:seed            # seeders (fondos, etc.)
docker compose exec app composer <cmd>
docker compose exec app php artisan test               # tests con SQLite en memoria (ver phpunit.xml)
docker compose exec app vendor/bin/pint --test         # estilo; sin --test lo aplica
docker compose exec -T db psql -U app -d meinspace
docker compose logs -f app                             # logs si algo no levanta
```

Entorno local: `src/.env` debe apuntar al Postgres del compose (`DB_CONNECTION=pgsql`, `DB_HOST=db`); `src/.env.example` ya trae esos valores.

Tras generar archivos con artisan (el contenedor corre como root), corregir la propiedad solo de lo generado: `sudo chown -R $USER:$USER <archivos-generados>` (en Fedora no tocar todo `src/`).

## Estructura
- Código Laravel en `src/`. Rutas en `src/routes/web.php`, middlewares registrados en `src/bootstrap/app.php`.
- Vistas Blade en `src/resources/views/`. No hay front separado ni API REST.

## Dominio
- Entidades: `User` (= tenant), `Element`, `Background`. El enum `ElementType` define redes y `generic`.
- Se dice **element**, nunca "link", en código, rutas, vistas y docs.
- Máximo **7 elementos** por usuario (`config/meinspace.php`), validado en Form Request y Policy.
- Fondos: solo del catálogo `backgrounds`. Redes soportadas: solo las del enum.
- Almacenamiento: avatares y fondos viven en MinIO (discos `avatars` y `backgrounds` de `config/filesystems.php`, resueltos vía `config/meinspace.php`). Los fondos no los gestionan usuarios: los sube `BackgroundSeeder` al bucket `meinspace-backgrounds`. Nunca servirlos desde `public/` ni guardar rutas locales en `path`/`avatar_path` (son claves de objeto S3).
- Interfaz: `/` es la landing principal de MeInSpace; login/registro siguen el tema del SO (`prefers-color-scheme`, sin toggle); tras iniciar sesión, `/dashboard` redirige al editor (`/elements`) con top bar (logo, nombre, cerrar sesión), selector de red en modal y lista sortable persistida vía `PATCH /elements/reorder`.
- Respuestas normativas ante violaciones: elemento ajeno → **404** (el scope global ya lo excluye); octavo elemento → error de validación del formulario (422), con la Policy como segunda barrera (403 si se saltea el Form Request).

## Reglas
1. Aislamiento: toda consulta de elementos se limita al usuario autenticado (global scope + `ElementPolicy`). Sin excepciones.
2. URLs de elementos: solo `http` y `https`.
3. Slugs: validar contra la lista de reservados de `config/meinspace.php` (fuente única; la lista en la spec es solo de referencia).
4. `/{slug}` va siempre al final de `routes/web.php`.
5. Cambios de esquema solo con migraciones nuevas, nunca editando migraciones ya ejecutadas.
6. No añadir dependencias ni servicios sin pedirlo. MinIO ya está aprobado y es el único almacenamiento de objetos; no sumar otros servicios de archivo. Excepción: el `compose.yaml` de producción endurecido (U4) sí define Redis + `worker` para las colas (correo de bienvenida); el `docker-compose.yml` de desarrollo sigue sin Redis.
7. Mantener el MVP simple. Lo fuera de alcance está listado en `docs/01-alcance-y-terminologia.md` §1.

## Calidad
- Cada cambio de comportamiento lleva un test en `src/tests/Feature/`.
- Los tests obligatorios están en la sección 10 de `docs/05-pruebas-y-fases.md`.
- Estilo: PSR-12 con `docker compose exec app vendor/bin/pint` antes de terminar (no existe `php artisan pint`).
- Al completar una fase, marcarla en la §11 de `docs/05-pruebas-y-fases.md` y actualizar el estado en `docs/README.md` (no existe `requerimientos.md`).
- Si una decisión cambia, actualizar el documento dueño en `docs/` en la misma tarea: la spec es la fuente de verdad.
