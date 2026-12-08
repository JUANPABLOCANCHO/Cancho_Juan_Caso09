# Diagrama del flujo

```mermaid
flowchart LR
    A[Crear cotización] --> B[Emitir versión]
    B --> C[Crear revisión]
    C --> D[Aceptar última versión]
    D --> E[Consultar versiones]
```

# Diagrama de entidades

```mermaid
erDiagram
    CLIENTE ||--o{ COTIZACION : tiene
    COTIZACION ||--o{ VERSION : contiene
    VERSION ||--o{ PARTIDA : contiene
    COTIZACION ||--o{ HISTORIAL_EVENTO : registra
    USUARIO }o--|| CLIENTE : puede_pertenecer
```

Relaciones exigidas:

- Cliente 1 → N Cotización
- Cotización 1 → N Versión
- Versión 1 → N Partida
