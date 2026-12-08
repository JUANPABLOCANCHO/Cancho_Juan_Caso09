# Pruebas realizadas / evidencia a completar

Guarda capturas reales en `evidencias/` y completa la columna **Obtenido**.

| # | Prueba | Cuenta | Esperado | Obtenido |
|---|---|---|---|---|
| 1 | Login correcto | ejecutivo | Acceso permitido | |
| 2 | Tiraje 24 | ejecutivo | 422, rechazado | |
| 3 | Consultar COT-024 | cliente_demo | 200, v1 y v2 visibles | |
| 4 | Consultar COT-024 ajena | cliente_otro | 403 | |
| 5 | Aceptar versión 1 | cliente_demo | 409, no es la última | |
| 6 | Aceptar versión 2 | cliente_demo | 200, aceptada | |
| 7 | Aceptar versión 2 otra vez | cliente_demo | 409, ya cerrada | |
| 8 | Crear revisión tras aceptación | ejecutivo | 409, cerrada | |
| 9 | pruebas-permisos.php | consola | todos [OK] | |
| 10 | pruebas-reglas.php | consola | todos [OK] | |

## Evidencia mínima

- Un éxito: aceptación correcta de la última versión.
- Un rechazo: tiraje 24, versión anterior o recurso ajeno.
- Consulta final donde se vea que la versión 1 se conserva.
