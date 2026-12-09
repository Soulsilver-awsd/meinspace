# Reglas de negocio

> Parte de la especificación de MeInSpace. Índice: [README.md](README.md) · Última revisión: 2026-12-08. Los números de sección (§) se conservan de la especificación monolítica original para mantener estables las referencias cruzadas.

## 3. Reglas de negocio

1. **Una landing por usuario.** Relación 1 a 1, por lo que sus datos viven en `users`.
2. **Máximo 7 elementos por usuario.** Valor configurable en `config/meinspace.php` (`max_elements`).
   - Se valida en el Form Request y en la Policy (`create`) como segunda barrera.
   - Respuesta normativa: error de validación del formulario (422) al crear el octavo desde la UI; 403 solo si el `create` de la Policy se invoca salteando el Form Request.
3. **Fondos limitados.** El usuario solo puede elegir uno de los registrados en `backgrounds`. Las imágenes del catálogo **viven en MinIO** (bucket `meinspace-backgrounds`, disco Laravel `backgrounds`, lectura pública): no las gestiona ningún usuario, las sube `BackgroundSeeder` desde `resources/seed/backgrounds/`. Puede no tener ninguno: en ese caso la landing usa un fondo neutro por CSS (sin imagen del catálogo).
4. **Foto de perfil opcional.** Un solo archivo por usuario, guardado en MinIO (bucket `meinspace-avatars`, disco Laravel `avatars`, lectura pública porque la landing es pública). Se valida tipo (jpg, png, webp), tamaño máximo (2 MB) y dimensiones máximas (2000×2000 px). Al reemplazarla o borrar la cuenta se elimina el objeto anterior. El disco se resuelve desde `config/meinspace.php` (`avatar_disk`), nunca hardcodeado en controladores/vistas: `Storage::disk('avatars')->url($user->avatar_path)`.
5. **Tipos de elemento.** Cada red soportada tiene un logo predeterminado y etiqueta fija (`label()`), que es el texto del botón. El tipo `generic` exige `title` (máx. 80 caracteres) como texto del botón. En tipos sociales `title` es opcional (máx. 80) y no se muestra. El tipo `email` representa el contacto por correo (Gmail, Outlook, etc.) y su botón abre el cliente de correo del visitante.
6. **URLs `http`/`https` (y `mailto:` solo para `email`).** Se rechazan otros esquemas (`javascript:`, `data:`, etc.). Máximo 2048 caracteres.
7. **Slug.** Único, en minúsculas, `[a-z0-9]` y guiones simples (regex `^[a-z0-9]+(?:-[a-z0-9]+)*$`), 3–30 caracteres, nunca un slug reservado (§6). Se genera a partir del nombre al registrarse; ante colisión se anexa `-2`, `-3`, … El usuario **puede editarlo** desde el perfil (`PATCH /profile`) con las mismas reglas; la landing nunca responde para un usuario con `slug` nulo (esos usuarios solo existen antes de la generación/backfill).
8. **Aislamiento.** Un usuario solo puede ver, editar y borrar sus propios elementos. Acceder a uno ajeno devuelve **404** (el global scope ya lo excluye; no filtrar existencia).
9. **Orden.** Los elementos se muestran por `position` ascendente. Un elemento nuevo toma `max(position) + 1`. No hay índice único sobre `position`: pueden quedar huecos al borrar. El usuario **puede reordenar** sus elementos arrastrándolos en el editor (§1, Interfaz); el orden se persiste reasignando `position` 0..n-1 en el orden enviado (`PATCH /elements/reorder`, solo elementos propios, §6).
