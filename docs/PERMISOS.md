# Matriz de permisos

| Acción | Ejecutivo | Cliente propio | Cliente ajeno |
|---|---:|---:|---:|
| Crear cotización | Sí | No | No |
| Crear revisión | Sí | No | No |
| Consultar versiones | Sí | Sí | No |
| Aceptar última versión | No | Sí | No |
| Aceptar versión anterior | No | No | No |
| Modificar cotización aceptada | No | No | No |

## Respuesta fija: “Enséñeme sus permisos”

Abrir:

```text
http://127.0.0.1:8023/permisos.php
```

Explicación:

> El rol define qué acción puede ejecutar. El recurso define sobre qué cotización puede ejecutarla. El Ejecutivo administra cotizaciones y versiones. El Cliente solo consulta y acepta la última versión de una cotización que le pertenece.
