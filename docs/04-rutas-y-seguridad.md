# Rutas, middlewares y aislamiento

> Parte de la especificación de MeInSpace. Índice: [README.md](README.md) · Última revisión: 2026-12-08. Los números de sección (§) se conservan de la especificación monolítica original para mantener estables las referencias cruzadas.

## 6. Rutas

Las rutas de autenticación de Breeze (`login`, `register`, `forgot-password`, etc., en `routes/auth.php`) ya existen y no se redefinen acá. `GET /dashboard` (`auth` + `verified`) existe como nombre, pero redirige al editor (`/elements`): tras iniciar sesión se entra directo al editor.

| Método | Ruta | Acceso | Descripción |
|---|---|---|---|
| GET | `/` | Público | Landing principal de MeInSpace (estilo Linktree, con CTA de registro/login o al editor si hay sesión) |
| GET | `/{slug}` | Público | Landing del usuario, vía `ResolvePublicProfile`. Declarada al final de `web.php`; slug inexistente o nulo → 404 |
| GET | `/e/{element}` | Público, `throttle:60,1` | Incrementa `clicks` de forma atómica (`increment()`) y redirige (302) a la URL. Riesgo aceptado del MVP: el id es secuencial/enumerable |
| GET | `/media/{disk}/{path}` | Público | Sirve el objeto desde MinIO a través de la app (solo discos `avatars`/`backgrounds`; en producción MinIO no publica puertos y este es el único punto de entrada HTTP junto a la app) |
| GET | `/elements` | Auth | **Editor** de mi página: datos básicos (slug, bio, fondo, avatar), alta de elementos y lista sortable (no hay ruta `create` separada) |
| PATCH | `/elements/reorder` | Auth | Persiste el orden del editor: recibe `ids[]` y reasigna `position` 0..n-1. Ids ajenos o repetidos → 422. Declarada antes del resource |
| POST | `/elements` | Auth | Crear (máx. 7) |
| PUT/PATCH | `/elements/{element}` | Auth | Editar (formulario inline en el índice; sin ruta `edit` separada) |
| DELETE | `/elements/{element}` | Auth | Borrar |
| GET | `/stats` | Auth | Total de clics y clics por elemento, ordenados de mayor a menor. Sin series temporales |
| GET/PATCH/DELETE | `/profile` | Auth | La de Breeze, extendida: PATCH acepta además bio, avatar, fondo y slug. DELETE borra la cuenta, sus elementos en cascada y el archivo del avatar |

En la landing, cada botón enlaza a `/e/{element}` con `target="_blank"` y `rel="noopener"`. Nombres de ruta: `public.page`, `element.click`, `elements.index/store/update/destroy/reorder`, `stats`, más los de Breeze.

### Slugs reservados
Fuente única: `config/meinspace.php`. Esta lista es solo de referencia y puede quedar desactualizada:

`login`, `register`, `logout`, `dashboard`, `profile`, `elements`, `e`, `stats`, `forgot-password`, `reset-password`, `verify-email`, `confirm-password`, `password`, `up`, `api`, `admin`, `storage`, `build`, `images`, `assets`, `docs`, `media`.

---

## 7. Middlewares

| Middleware | Función | Aplicación |
|---|---|---|
| `ResolvePublicProfile` | Busca al usuario por slug, lo guarda en `$request->attributes` y responde 404 si no existe | Ruta `/{slug}` |
| `RequestId` | Genera un UUID, lo añade al contexto del log y a la cabecera `X-Request-Id` de la respuesta | Global |
| `auth` (nativo) | Exige sesión iniciada | Rutas privadas |
| `throttle:60,1` (nativo) | 60 peticiones por minuto por IP | `/e/{element}` (el login usa el throttle propio de Breeze) |

Los propios se registran en `bootstrap/app.php`.

---

## 8. Aislamiento entre tenants

- Trait `BelongsToUser` en `Element`: global scope que filtra por `auth()->id()` y asigna `user_id` automáticamente al crear.
- La landing pública y la redirección consultan sin el scope y filtran explícitamente por el usuario resuelto.
- `ElementPolicy`: `view`, `update`, `delete` solo si `element.user_id === user.id`; `create` solo si el usuario tiene menos de `config('meinspace.max_elements')` (7) elementos.
