# Rutas, middlewares y aislamiento

> Parte de la especificación de MeInSpace. Índice: [README.md](README.md) · Última revisión: 2026-12-08. Los números de sección (§) se conservan de la especificación monolítica original para mantener estables las referencias cruzadas.

## 6. Rutas

Las rutas de autenticación de Breeze (`login`, `register`, `forgot-password`, etc., en `routes/auth.php`) y `GET /dashboard` (`auth` + `verified`) ya existen y no se redefinen acá.

| Método | Ruta | Acceso | Descripción |
|---|---|---|---|
| GET | `/` | Público | Vista `welcome` existente. No es la landing de ningún tenant |
| GET | `/{slug}` | Público | Landing del usuario, vía `ResolvePublicProfile`. Declarada al final de `web.php`; slug inexistente o nulo → 404 |
| GET | `/e/{element}` | Público, `throttle:60,1` | Incrementa `clicks` de forma atómica (`increment()`) y redirige (302) a la URL. Riesgo aceptado del MVP: el id es secuencial/enumerable |
| GET | `/elements` | Auth | Lista mis elementos y muestra el formulario de alta (no hay ruta `create` separada) |
| POST | `/elements` | Auth | Crear (máx. 7) |
| PUT/PATCH | `/elements/{element}` | Auth | Editar (formulario inline en el índice; sin ruta `edit` separada) |
| DELETE | `/elements/{element}` | Auth | Borrar |
| GET | `/stats` | Auth | Total de clics y clics por elemento, ordenados de mayor a menor. Sin series temporales |
| GET/PATCH/DELETE | `/profile` | Auth | La de Breeze, extendida: PATCH acepta además bio, avatar, fondo y slug. DELETE borra la cuenta, sus elementos en cascada y el archivo del avatar |

En la landing, cada botón enlaza a `/e/{element}` con `target="_blank"` y `rel="noopener"`. Nombres de ruta: `public.page`, `element.click`, `elements.index/store/update/destroy`, `stats`, más los de Breeze.

### Slugs reservados
Fuente única: `config/meinspace.php`. Esta lista es solo de referencia y puede quedar desactualizada:

`login`, `register`, `logout`, `dashboard`, `profile`, `elements`, `e`, `stats`, `forgot-password`, `reset-password`, `verify-email`, `confirm-password`, `password`, `up`, `api`, `admin`, `storage`, `build`, `images`, `assets`, `docs`.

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
