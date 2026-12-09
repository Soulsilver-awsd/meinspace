# MeInSpace

Plataforma multitenant tipo Linktree: cada usuario es su propio tenant y tiene una única landing pública en `/{slug}`, armada con su fondo, foto de perfil, bio y hasta 7 elementos (redes sociales o enlaces genéricos), con contador de clics por elemento.

**Stack:** Laravel 13 · PHP 8.4 · PostgreSQL 16 · Breeze (Blade) · Tailwind CSS v4 · Vite · Docker Compose · MinIO (S3-compatible).

Documentación:

- [`docs/README.md`](docs/README.md) — índice de la especificación, fuente de verdad del producto (alcance, reglas de negocio, modelo de datos, rutas y fases en documentos numerados).
- [`AGENTS.md`](AGENTS.md) — instrucciones operativas para trabajar en el repo (comandos, reglas de dominio y calidad).

## Requisitos

- Docker + Docker Compose. Nada más: PHP, Composer y Node corren solo dentro de los contenedores.

## Arranque

Desde la raíz del repo:

```bash
cp src/.env.example src/.env        # si todavía no existe src/.env
docker compose up -d                # app :8000 · vite :5173 · db :5432 · minio :9000 (consola :9001)
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
```

- `db:seed` corre `BackgroundSeeder`, que sube el catálogo de fondos a MinIO y crea los usuarios de prueba de `DatabaseSeeder`.
- La app queda en http://localhost:8000 y la consola de MinIO en http://localhost:9001 (usuario/clave de desarrollo: `minioadmin` / `minioadminsecret`, solo locales).

## Almacenamiento (MinIO)

Avatares y fondos viven en MinIO — no en el disco local ni en `public/`:

| Contenido | Bucket | Disco Laravel | Quién lo sube |
|---|---|---|---|
| Fotos de perfil | `meinspace-avatars` | `avatars` | El usuario, desde su perfil |
| Fondos del catálogo | `meinspace-backgrounds` | `backgrounds` | `BackgroundSeeder` (nadie más) |

- El servicio `minio-init` crea ambos buckets con lectura pública (la landing es pública); las credenciales nunca salen del servidor.
- Las claves guardadas en la DB (`users.avatar_path`, `backgrounds.path`) son claves de objeto S3, ej. `violeta-solido.jpg`. La URL se resuelve con `Storage::disk(...)->url(...)`.
- El catálogo inicial tiene 6 fondos de stock (Unsplash): 3 sólidos/degradé y 3 con patrón. Las imágenes semilla están en `src/resources/seed/backgrounds/` y el seeder las sube al bucket.
- En producción, MinIO se reemplaza por cualquier S3-compatible cambiando solo las variables `MINIO_*` (ver `src/.env.example`). Los valores por defecto (`secret`, `minioadminsecret`) son **solo para desarrollo**.

## Interfaz

- `/` — landing principal de MeInSpace (estilo Linktree), con accesos a registro/login o al editor si ya hay sesión.
- `/login` y `/register` — formularios de Breeze con tema blanco/negro autodetectado según el sistema operativo (`prefers-color-scheme`), sin toggle manual.
- Editor (`/elements`, adonde redirige `/dashboard` tras iniciar sesión): formulario de datos básicos de tu página (slug, bio, fondo y avatar), alta de elementos eligiendo la red en un modal, y lista **sortable** (drag & drop) cuyo orden se guarda en la base de datos. La top bar muestra el logo y nombre de la app, accesos al editor/estadísticas/perfil, tu página pública y el botón de cerrar sesión.

## Comandos frecuentes

Todo dentro de Docker, desde la raíz del repo:

```bash
docker compose exec app php artisan test             # tests (SQLite en memoria, no usan MinIO real)
docker compose exec app vendor/bin/pint              # aplicar estilo PSR-12
docker compose exec app vendor/bin/pint --test       # solo verificar estilo
docker compose logs -f app                           # ver logs
```

## Estructura

```
docker-compose.yml   # servicios: app, vite, db, minio, minio-init
docs/                # README.md (índice) + documentos numerados 01–05
src/                 # código Laravel (ver src/README.md)
AGENTS.md            # instrucciones para agentes
```
