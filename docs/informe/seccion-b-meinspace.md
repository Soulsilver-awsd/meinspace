### SecciÃ³n B â€” Evidencia de Despliegue Propio en MÃ¡quina Ajena (MeInSpace)

- **Revisor asignado:** Ãngel Alejandro VillÃ³n Panimboza
- **Repositorio verificado:** https://github.com/Soulsilver-awsd/meinspace (`main`, commit `f349eb7`)
- **Entorno del revisor:** `DESKTOP-GC15O60` (Usuario `OMEN`) Â· Windows 11 Â· Docker Engine `29.7.2` Â· Docker Compose `v5.5.1` Â· `2026-12-21`

| N.Â° | Evidencia Requerida | Resultado / Detalle TÃ©cnico |
| :---: | :--- | :--- |
| 1 | **IdentificaciÃ³n del entorno ajeno y `.env`** | Clonado en mÃ¡quina distinta (`DESKTOP-GC15O60` / `OMEN`), copia de `.env.example` a `.env` con `APP_KEY` generado. |
| 2 | **Despliegue limpio (`docker compose up -d --build`)** | Build multi-stage exitoso (`auditoria_meinspace-app` y `worker`: **333 MB** / **61.4 MB** contenido). `db`, `redis`, `minio` y `minio-init` levantaron correctamente. |
| 3 | **Estado saludable (`healthy`) y puertos cerrados** | `db` (`5432/tcp`), `redis` (`6379/tcp`) y `minio` (`9000-9001/tcp`) en estado `healthy` sin puertos publicados al host (`docker port` vacÃ­o). |
| 4 | **ObservaciÃ³n crÃ­tica en Windows (CRLF en `entrypoint.sh`)** | `app` y `worker` entraron en `Restarting (255)` con el error: `exec /usr/local/bin/entrypoint.sh: no such file or directory` por saltos de lÃ­nea CRLF al clonar en Windows. |
| 5 | **DiagnÃ³stico en vivo (`stats` y Redis)** | `redis-cli ping` â†’ `PONG` (`total_commands_processed: 37`). Consumo en `docker compose stats --no-stream`: `db` `20.73 MiB`, `redis` `6.17 MiB`, `minio` `75.46 MiB`. |

#### Salidas de consola verificadas

```text
Hostname: DESKTOP-GC15O60 | User: OMEN
Docker version 29.7.2, build a7dcaa6 | Docker Compose version v5.5.1

IMAGE                               ID             DISK USAGE   CONTENT SIZE
auditoria_meinspace-app:latest      6d618e696c88        333MB         61.4MB
auditoria_meinspace-worker:latest   63024c199c8b        333MB         61.4MB

NAME                           IMAGE                        SERVICE   STATUS
auditoria_meinspace-app-1      auditoria_meinspace-app      app       Restarting (255)
auditoria_meinspace-db-1       postgres:16-alpine           db        Up 2 minutes (healthy)
auditoria_meinspace-minio-1    elestio/minio:latest         minio     Up 2 minutes (healthy)
auditoria_meinspace-redis-1    redis:7-alpine               redis     Up 2 minutes (healthy)
auditoria_meinspace-worker-1   auditoria_meinspace-worker   worker    Restarting (255)

app-1     | exec /usr/local/bin/entrypoint.sh: no such file or directory
worker-1  | exec /usr/local/bin/entrypoint.sh: no such file or directory
```

#### Capturas de respaldo

![Entorno y build multi-stage](capturas-seccion-b/c1-entorno-y-build.png)
![Estado compose ps y puertos cerrados](capturas-seccion-b/c2-compose-ps-y-puertos.png)
![Logs CRLF, Redis PONG y stats](capturas-seccion-b/c3-logs-crlf-y-stats.png)

#### CorrecciÃ³n recomendada para Paulo (1 lÃ­nea en `docker/app/Dockerfile`)
En `docker/app/Dockerfile` (etapa `runtime`), agrega `sed -i 's/\r$//'` antes del `chmod +x`:
```dockerfile
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache \
    && chown -R appuser:appgroup storage bootstrap/cache
```
*(Opcional: en `compose.yaml` usar `"${APP_PORT:-8000}:8000"` para evitar colisiÃ³n si el puerto 8000 estÃ¡ ocupado en el host).*

