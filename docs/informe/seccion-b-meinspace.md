### SecciÃ³n B â€” Evidencia de Despliegue Propio en MÃ¡quina Ajena (MeInSpace)

- **Revisor asignado:** Ãngel Alejandro VillÃ³n Panimboza
- **Repositorio verificado:** https://github.com/Soulsilver-awsd/meinspace (`main`, commit `f349eb7` + fix CRLF en `docker/app/Dockerfile`)
- **Entorno del revisor:** `DESKTOP-GC15O60` (Usuario `OMEN`) Â· Windows 11 Â· Docker Engine `29.7.2` Â· Docker Compose `v5.5.1` Â· `2026-12-21`

| N.Â° | Evidencia Requerida | VerificaciÃ³n / Detalle TÃ©cnico | Captura(s) de Respaldo |
| :---: | :--- | :--- | :--- |
| 1 | **IdentificaciÃ³n del entorno ajeno y build multi-stage** | Clonado en mÃ¡quina distinta (`DESKTOP-GC15O60` / `OMEN`), `.env` desde `.env.example` y build multi-stage (`333MB` / `61.4MB` contenido). | ![Entorno y build](capturas-seccion-b/1-entorno-y-build.png) |
| 2 | **Estado saludable (`healthy`) y puertos cerrados** | `db`, `redis`, `minio` y `app` en estado `healthy`; `worker` `Up`; `docker port` vacÃ­o para `db`, `redis` y `minio`. | ![Compose ps y puertos](capturas-seccion-b/2-compose-ps-y-puertos.png) |
| 3 | **EjecuciÃ³n sin `root` y sin herramientas dev** | `app` y `worker` ejecutan como `appuser` (`uid=10001`, `gid=10001`); sin `composer`, `git`, `npm` ni `phpunit`. | ![Non-root y sin dev tools](capturas-seccion-b/3-non-root-y-no-dev.png) |
| 4 | **Seeders y pruebas HTTP E2E** | `BackgroundSeeder` + `DemoUsersSeeder` (10 usuarios); `/up`, `/` y `/sofia-ramirez` responden `HTTP 200`. | ![Seeders y HTTP](capturas-seccion-b/4-seeders-y-http-e2e.png) |
| 5 | **Persistencia tras `down`/`up` y Redis** | `users_before = 10` â†’ `docker compose down` â†’ `up -d` â†’ `users_after = 10`; `redis-cli ping` â†’ `PONG`. | ![Persistencia y Redis](capturas-seccion-b/5-persistencia-y-redis.png) |
| 6 | **Consumo de recursos (`stats`) y logs** | `app` `73.14 MiB`, `db` `22.32 MiB`, `redis` `5.35 MiB`, `minio` `73.92 MiB`; migraciones y servidor activos. | ![Stats y logs](capturas-seccion-b/6-stats-y-logs-worker.png) |
| 7 | **Interfaz UI/UX verificada en navegador** | Landing principal (`/`) y perfil pÃºblico (`/sofia-ramirez`) renderizados en vivo con avatares y fondos servidos desde MinIO vÃ­a `/media/...`. | ![Landing UI](capturas-seccion-b/7-ui-landing.png)<br>![Perfil pÃºblico Sofia Ramirez](capturas-seccion-b/8-ui-perfil-publico.png) |

