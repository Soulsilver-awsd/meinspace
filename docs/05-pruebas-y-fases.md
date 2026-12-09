# Pruebas, fases y decisiones pendientes

> Parte de la especificación de MeInSpace. Índice: [README.md](README.md) · Última revisión: 2026-12-08. Los números de sección (§) se conservan de la especificación monolítica original para mantener estables las referencias cruzadas.

## 10. Pruebas obligatorias

1. El usuario A no puede editar ni borrar elementos del usuario B (404).
2. No se puede crear un elemento número 8 (error de validación).
3. La landing `/{slug}` muestra solo los elementos de ese usuario, ordenados por `position`; un slug inexistente devuelve 404.
4. `/e/{element}` incrementa `clicks` de forma atómica y redirige (302).
5. Un slug reservado, con formato inválido o ya en uso al registrarse (colisión → sufijo `-2`) es rechazado/corregido según §3.7.
6. Una URL con esquema distinto de http/https es rechazada.
7. Un elemento `generic` sin `title` es rechazado; un avatar con tipo/peso/dimensiones inválidos también.
8. Sin autenticación, `/elements`, `/stats` y `/profile` redirigen al login.
9. `BackgroundSeeder` crea exactamente los 6 fondos del catálogo y sube sus objetos al disco `backgrounds` (test con `Storage::fake`); al subir un avatar este queda en el disco `avatars` y al reemplazarlo se borra el objeto anterior.
10. Interfaz: `/` sirve la landing de MeInSpace (no la welcome de Laravel), login/registro incluyen el tema oscuro autodetectado, el editor muestra top bar con logo/logout, modal de redes y lista sortable; reordenar persiste `position` en la DB y rechaza ids ajenos (422); `/dashboard` redirige al editor.

---

## 11. Fases de construcción

1. **Infraestructura:** Docker Compose (app, vite, db, minio + buckets), Laravel, Breeze. ✔
2. **Modelo de datos:** migraciones, modelos, enum `ElementType`. ✔
3. **Fondos y slug:** seeder de fondos a MinIO, generación de slug, slugs reservados y backfill. ✔
4. **Middlewares:** `ResolvePublicProfile`, `RequestId`, throttle. ✔
5. **Elementos:** CRUD, policy, límite de 7. ✔
6. **Landing pública y redirección** con contador de clics. ✔
7. **Perfil:** bio, avatar (a MinIO) y selección de fondo. ✔
8. **Stats, tests y README.** ✔
9. **Producción:** fuera de alcance. El entorno de desarrollo es Docker local (incluidas las credenciales dev de MinIO) y no se hará despliegue productivo.

---

## 12. Decisiones pendientes (no bloqueantes para las fases 2–7)

Ya resueltas en §3/§6 (no reabrir sin actualizar esta spec): slug editable tras el registro, reordenamiento sortable persistido en el editor (§3.9), sin `is_active` en el MVP, y el catálogo inicial de 6 fondos en MinIO (§4).

- Ninguna decisión abierta bloqueante: la lista de redes de §5 (Facebook, YouTube, TikTok, Instagram, GitHub, LinkedIn, Email, Generic) es cerrada por decisión de producto; ampliarla requiere actualizar §5, el enum y sus íconos.
