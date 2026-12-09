# Alcance y terminología

> Parte de la especificación de MeInSpace. Índice: [README.md](README.md) · Última revisión: 2026-12-08. Los números de sección (§) se conservan de la especificación monolítica original para mantener estables las referencias cruzadas.

## 1. Alcance

### Incluido en el MVP
- Registro e inicio de sesión (Breeze).
- Una landing pública por usuario en `/{slug}`.
- Fondo de página elegido de un catálogo limitado.
- Foto de perfil por usuario.
- Biografía corta.
- Hasta **7 elementos** por usuario (redes sociales soportadas o enlaces genéricos).
- Redirección con contador de clics por elemento.
- Estadísticas básicas del propio usuario.

### Fuera del MVP
Temas personalizados, dominios propios, analítica avanzada (país, dispositivo), moderación, múltiples páginas por usuario, subida de fondos por el usuario, caché y ocultar un elemento sin borrarlo (`is_active`).

### Almacenamiento de objetos (incluido en el MVP)
MinIO es el almacenamiento de objetos del proyecto, no un extra: guarda **las fotos de perfil de los usuarios** y **los fondos del catálogo** (aunque estos no los gestionan los usuarios). En desarrollo corre como servicio del `docker-compose.yml` (con un servicio `minio-init` que crea los buckets); en producción el mismo código apunta a cualquier S3-compatible cambiando solo variables de entorno (`MINIO_*`). Detalle en §3.3, §3.4 y §9.

### Interfaz (incluida en el MVP)
- `GET /` es la landing pública de MeInSpace (estilo Linktree: titular, CTA de registro/login y una maqueta de página con botones de ejemplo). Ya no se sirve la welcome por defecto de Laravel.
- Login y registro usan los formularios de Breeze con tema blanco/negro **autodetectado por `prefers-color-scheme`** del sistema operativo (`dark:` de Tailwind + `color-scheme: light dark`), sin toggle manual.
- Toda vista autenticada lleva una top bar con el logo y el nombre de la app (MeInSpace), accesos a Editor/Estadísticas/Perfil, enlace a “Ver mi página” y botón de cerrar sesión.
- Tras iniciar sesión, `/dashboard` redirige al **editor** (`GET /elements`): formulario de datos básicos de la página (slug, bio, fondo, avatar), alta de elementos con selector de red social en un **modal plegable**, y lista **sortable** (drag & drop) cuyo orden se persiste en `elements.position` vía `PATCH /elements/reorder` (§6, §3.9).
- Todo el contenido visible de la aplicación (front: landing principal, páginas públicas, editor, validaciones mostradas al usuario) está en **inglés**. La documentación interna del repo permanece en español.
- El logo de MeInSpace se usa también como favicon en la pestaña del navegador (`public/favicon.svg` + `favicon.ico` + `apple-touch-icon.png`), enlazado desde todos los layouts (guest, app, landing principal y páginas públicas).

---

## 2. Terminología

| Término | Significado |
|---|---|
| Usuario / Tenant | La misma entidad. Cada persona es su propio tenant |
| Landing | Página pública en `/{slug}`. No tiene tabla propia: es el usuario renderizado |
| Elemento (`element`) | Cada botón de la landing. Antes llamado "link" |
| Tipo de elemento | Red social soportada o `generic` |
| Fondo (`background`) | Imagen de un catálogo cerrado administrado por el sistema |
