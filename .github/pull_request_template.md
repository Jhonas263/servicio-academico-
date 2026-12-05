## Descripción del Cambio
Describe brevemente qué funcionalidad, corrección o mejora incluye este Pull Request.

## Ticket / Historia de Usuario Relacionada
- Referencia Jira: `SCRUM-XX`

## Checklist de Revisión (Políticas de Calidad)
- [ ] El código sigue la arquitectura MVC de Laravel y estándares PSR-12.
- [ ] Las rutas nuevas están protegidas con `auth` y `RoleMiddleware`.
- [ ] Las entradas de usuario están validadas en el controlador (`$request->validate`).
- [ ] No se incluyen credenciales, archivos `.env` ni llaves privadas.
- [ ] Las pruebas automatizadas (`php artisan test`) pasan correctamente.
