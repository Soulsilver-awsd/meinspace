# Modelo de datos y estructura

> Parte de la especificación de MeInSpace. Índice: [README.md](README.md) · Última revisión: 2026-12-08. Los números de sección (§) se conservan de la especificación monolítica original para mantener estables las referencias cruzadas.

## 4. Modelo de datos

### `backgrounds`
| Columna | Tipo | Notas |
|---|---|---|
| id | bigint PK | |
| name | string | Nombre mostrado |
| path | string | Clave del objeto en el bucket de MinIO `meinspace-backgrounds`, ej. `violeta-solido.jpg` (no es una ruta local) |
| timestamps | | |

Catálogo inicial (6 fondos de stock, Unsplash — licencia libre): 3 sólidos/degradé y 3 con patrón. Los archivos semilla están en `src/resources/seed/backgrounds/` y `BackgroundSeeder` los sube a MinIO:

| Nombre | Tipo | Clave en MinIO |
|---|---|---|
| Violeta sólido | sólido | `violeta-solido.jpg` |
| Pastel degradé | sólido | `pastel-solido.jpg` |
| Claro 3D | sólido | `claro-3d.jpg` |
| Patrón azul | patrón | `patron-azul.jpg` |
| Patrón fluido | patrón | `patron-fluido.jpg` |
| Patrón olas | patrón | `patron-olas.jpg` |

### `users` (campos añadidos a los de Breeze)
| Columna | Tipo | Notas |
|---|---|---|
| slug | string, único, nullable | Identificador de la landing. `nullable` solo pre-generación (PostgreSQL admite varios `NULL`, un solo valor repetido no); tras el registro/backfill todo usuario tiene slug |
| bio | string(280), nullable | |
| avatar_path | string, nullable | |
| background_id | FK → backgrounds, nullable | `nullOnDelete` |

### `elements`
| Columna | Tipo | Notas |
|---|---|---|
| id | bigint PK | |
| user_id | FK → users | `cascadeOnDelete`. Base del aislamiento |
| type | string, default `generic` | Valores de `ElementType` |
| title | string, nullable | Obligatorio si `type = generic` |
| url | string | Solo http/https |
| position | unsigned int, default 0 | |
| clicks | unsigned bigint, default 0 | Contador simple |
| timestamps | | |

Índice: `(user_id, position)`.

### Relaciones
- `Background` hasMany `User`
- `User` belongsTo `Background`
- `User` hasMany `Element` (ordenado por `position`)
- `Element` belongsTo `User`

---

## 5. Enum `ElementType`

Archivo: `app/Enums/ElementType.php`.

Valores soportados (y nada más): `facebook`, `youtube`, `tiktok`, `instagram`, `github`, `linkedin`, `email`, `generic`.

- `label()` devuelve el nombre legible.
- `icon()` devuelve `images/icons/{valor}.svg` (incluido `generic.svg`, un ícono neutro).
- Añadir una red nueva requiere un `case` (con su `label()`), un SVG en `public/images/icons/` y un test que la cubra.

---

## 9. Estructura de archivos relevantes

Fuera de `src/`: `docker-compose.yml` de desarrollo (servicios `app`, `vite`, `db`, `minio` y `minio-init` que crea los buckets `meinspace-avatars` y `meinspace-backgrounds` con lectura pública) y `compose.yaml` de producción endurecida (U4: `app`, `worker`, `db`, `redis`, `minio`, `minio-init` en la red `meinspace-net`, sin puertos de datos publicados).

```
src/
├── app/
│   ├── Enums/ElementType.php
│   ├── Http/
│   │   ├── Controllers/ (ElementController, PublicPageController, RedirectController, StatsController, MediaController)
│   │   ├── Middleware/ (ResolvePublicProfile, RequestId)
│   │   └── Requests/ (StoreElementRequest, UpdateElementRequest)
│   ├── Models/ (User, Element, Background)
│   ├── Models/Concerns/BelongsToUser.php
│   ├── Jobs/ (SendWelcomeEmail)
│   ├── Mail/ (WelcomeEmail)
│   └── Policies/ElementPolicy.php
├── config/
│   ├── meinspace.php               # max_elements, slugs reservados, discos
│   └── filesystems.php             # discos `avatars` y `backgrounds` (MinIO/S3)
├── database/
│   ├── migrations/
│   └── seeders/BackgroundSeeder.php  # sube el catálogo al bucket de fondos
├── resources/seed/backgrounds/     # 6 imágenes semilla (se suben a MinIO, no se sirven de acá)
├── public/images/icons/
├── resources/views/ (landing pública, lista de elementos, stats)
├── routes/web.php
└── tests/Feature/
```
