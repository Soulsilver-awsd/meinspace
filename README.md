# MeInSpace

Plataforma multitenant tipo Linktree: cada usuario es su propio tenant y tiene una única landing pública en `/{slug}`, armada con su fondo, foto de perfil, bio y hasta 7 elementos (redes sociales o enlaces genéricos), con contador de clics por elemento.

**Repositorio:** https://github.com/Soulsilver-awsd/meinspace

**Stack:** Laravel 13 · PHP 8.4 · PostgreSQL 16 · Breeze (Blade) · Tailwind CSS v4 · Vite · Docker Compose · MinIO (S3-compatible).

Documentación:

- [`docs/README.md`](docs/README.md) — índice de la especificación, fuente de verdad del producto (alcance, reglas de negocio, modelo de datos, rutas y fases en documentos numerados).
- [`AGENTS.md`](AGENTS.md) — instrucciones operativas para trabajar en el repo (comandos, reglas de dominio y calidad).
- [`docs/MeInSpace-Capturas-de-pantallas.docx`](docs/MeInSpace-Capturas-de-pantallas.docx) — capturas de cada pantalla (landing, login, registro, editor de configuración y ejemplo de página pública). Las imágenes sueltas están en [`docs/capturas/`](docs/capturas/).

## Requisitos

- Git y Docker + Docker Compose. Nada más: PHP, Composer y Node corren solo dentro de los contenedores (nunca locales).

## Despliegue limpio en producción (compose endurecido)

Hay dos archivos Compose: `docker-compose.yml` (desarrollo local, con bind mounts y Vite) y **`compose.yaml` (producción endurecida — es el que Docker Compose usa por defecto)**. En una máquina limpia, sin imágenes ni volúmenes previos:

```bash
git clone https://github.com/Soulsilver-awsd/meinspace.git
cd meinspace
cp .env.example .env        # cambiar las claves de acceso antes de producción
docker compose up -d --build
```

No hacen falta pasos manuales: el entrypoint genera `APP_KEY` si falta y ejecuta las migraciones. (Opcional, para cargar los datos demo: `docker compose exec app php artisan db:seed`.)

Arquitectura resultante — único puerto publicado en el host: **`8000` (app)**. PostgreSQL, Redis y MinIO solo existen dentro de la red `meinspace-net` y se alcanzan por nombre de servicio; los avatares/fondos públicos se sirven a través de la app (`GET /media/...`).

```
host :8000 ──► app ──┬─► db (postgres) :5432        [sin ports:]
                     ├─► redis :6379                [sin ports:]
                     ├─► minio :9000/:9001          [sin ports:]
                     └─► minio-init (crea buckets, termina)
               worker ─► redis (cola) + db
Red: meinspace-net (bridge) · Volúmenes: pgdata, miniodata, redisdata
```

Servicios: `app` (Laravel, PHP-FPM-like `artisan serve`, usuario non-root), `worker` (`queue:work`; al registrarse se despacha el correo de bienvenida por Redis), `db`, `redis`, `minio`, `minio-init`. Todos con healthcheck y `restart: unless-stopped`; `app`/`worker` arrancan solo cuando `db`/`redis` están `healthy`. Verificación rápida: `docker compose ps`, `docker compose exec app whoami` (`appuser`), `docker compose logs -f worker`.

> Nota: Redis y el worker se añadieron por el encargo de endurecimiento U4 (colas/trabajos en segundo plano), aunque el MVP original no los incluía — ver `AGENTS.md` regla 6.

## Arranque en desarrollo (desde cero)

Desde el directorio donde quieras clonar el proyecto (Compose de desarrollo: el `docker compose` a secas usaría el de producción de arriba):

```bash
git clone https://github.com/Soulsilver-awsd/meinspace.git
cd meinspace
cp src/.env.example src/.env        # solo la primera vez: trae DB/MinIO del compose ya configurados
docker compose -f docker-compose.yml up -d   # app :8000 · vite :5173 · db :5432 · minio :9000 (consola :9001)
```

La primera vez (volumen `vendor` vacío) hay que instalar las dependencias dentro del contenedor y generar la clave de la app:

```bash
docker compose exec app composer install
docker compose exec app php artisan key:generate   # solo si APP_KEY quedó vacía en src/.env
```

Después, migraciones y datos semilla:

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
```

- `db:seed` corre `BackgroundSeeder` (sube el catálogo de fondos a MinIO) y `DemoUsersSeeder` (10 usuarios demo, cada uno con su propia página — tabla abajo). Es idempotente: re-ejecutarlo no duplica usuarios ni elementos.
- La app queda en http://localhost:8000 y la consola de MinIO en http://localhost:9001 (usuario/clave de desarrollo: `minioadmin` / `minioadminsecret`, solo locales).
- El servicio `minio-init` crea los buckets `meinspace-avatars` y `meinspace-backgrounds` con lectura pública; el servicio `vite` instala las dependencias JS y levanta Vite en :5173 automáticamente (la primera vez puede tardar un minuto).
- **Reiniciar desde cero** (borra DB, MinIO y volúmenes de dependencias): `docker compose down -v && docker compose up -d`, y repetir `composer install` + `key:generate` + `migrate` + `db:seed`.
- **Puertos ocupados:** si 8000/5173/5432/9000 ya están en uso en tu máquina, liberarlos o ajustarlos en `docker-compose.yml` (y `APP_URL`/`MINIO_*_PUBLIC_URL` en `src/.env`).
- Si algo no levanta: `docker compose logs -f app` (y `docker compose logs -f vite minio-init`).

## Usuarios demo (seeders)

`db:seed` crea **10 usuarios**, cada uno con su bio, su foto de perfil (imágenes de stock de Unsplash guardadas en `src/resources/seed/avatars/` y subidas a MinIO por el seeder), su fondo del catálogo y entre 3 y 7 elementos (39 en total, con clics de ejemplo). Todos comparten la contraseña de desarrollo **`password`** (solo local):

| Usuario | Email | Página pública | Elementos |
|---|---|---|---|
| Sofia Ramirez | `sofia@meinspace.demo` | http://localhost:8000/sofia-ramirez | 4 |
| Diego Torres | `diego@meinspace.demo` | http://localhost:8000/diego-torres | 3 |
| Valentina Cruz | `valentina@meinspace.demo` | http://localhost:8000/valentina-cruz | 4 |
| Martín Aguirre | `martin@meinspace.demo` | http://localhost:8000/martin-aguirre | 5 |
| Camila Duarte | `camila@meinspace.demo` | http://localhost:8000/camila-duarte | 4 |
| Lucas Fernandez | `lucas@meinspace.demo` | http://localhost:8000/lucas-fernandez | 3 |
| Emma Schwartz | `emma@meinspace.demo` | http://localhost:8000/emma-schwartz | 4 |
| Tomas Rios | `tomas@meinspace.demo` | http://localhost:8000/tomas-rios | 4 |
| Ana Paula Mendes | `ana@meinspace.demo` | http://localhost:8000/ana-mendes | 5 |
| Julio Pereyra | `julio@meinspace.demo` | http://localhost:8000/julio-pereyra | 3 |

Con cualquier cuenta se puede entrar en http://localhost:8000/login para ver el editor y editar esa página; las páginas públicas se pueden abrir sin sesión.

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

## Pantallas

Capturas reales de la app levantada en local, en [`docs/MeInSpace-Capturas-de-pantallas.docx`](docs/MeInSpace-Capturas-de-pantallas.docx) (imágenes sueltas en [`docs/capturas/`](docs/capturas/)):

| Pantalla | Ruta | Qué es |
|---|---|---|
| Landing principal | `/` | Portada pública de MeInSpace: propuesta, maqueta de una página y accesos a registro/login o al editor. |
| Login | `/login` | Acceso con email y contraseña; al ingresar redirige al editor. |
| Registro | `/register` | Alta de una cuenta nueva (cada usuario es su propio tenant). |
| Configuración (1/2) | `/elements` | Parte superior del editor: slug público, fondo, bio, avatar y alta de elementos (red elegida en modal). |
| Configuración (2/2) | `/elements` | Lista sortable de elementos: editar, eliminar, ver URL y clics; el orden se guarda solo. |
| Ejemplo de Linktree | `/sofia-ramirez` | Página pública de una usuaria demo: fondo, nombre, bio y botones de sus redes/enlaces. |

## Comandos frecuentes

Todo dentro de Docker, desde la raíz del repo:

```bash
docker compose up -d                                 # levantar todo (app, vite, db, minio)
docker compose down                                  # bajar todo (con -v también borra los datos)
docker compose exec app php artisan migrate          # migraciones (PostgreSQL del servicio db)
docker compose exec app php artisan db:seed          # fondos en MinIO + 10 usuarios demo con sus páginas
docker compose exec app php artisan test             # tests (SQLite en memoria, no usan MinIO real)
docker compose exec app vendor/bin/pint              # aplicar estilo PSR-12
docker compose exec app vendor/bin/pint --test       # solo verificar estilo
docker compose logs -f app                           # ver logs
```

## Estructura

```
docker-compose.yml   # servicios: app, vite, db, minio, minio-init
docker/              # Dockerfile de la imagen de la app (PHP 8.4)
docs/                # README.md (índice) + documentos numerados 01–05
docs/capturas/       # capturas PNG de cada pantalla
docs/MeInSpace-Capturas-de-pantallas.docx  # documento con las capturas descriptas
src/                 # código Laravel (ver src/README.md)
AGENTS.md            # instrucciones para agentes
```
