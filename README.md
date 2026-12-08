# Caso 09 - Cotizaciones para una imprenta

**Alumno:** Juan Pablo Cancho Carcasi  
**Curso:** Taller de Programación Web  
**Entrega:** Trabajo individual - Caso 09

## Objetivo

Una imprenta genera versiones sucesivas de una cotización cuando cambia el tiraje. El sistema conserva las versiones anteriores y permite que el cliente acepte solamente la última versión vigente.

## Reglas principales

- Tiraje mínimo: **25**.
- Solo el **Ejecutivo** crea cotizaciones y revisiones.
- El **Cliente** solo consulta y acepta cotizaciones propias.
- Solo puede aceptarse la **última versión vigente**.
- Una versión aceptada queda cerrada y conserva sus precios.
- Crear una versión y sus partidas se realiza dentro de una **transacción**.

## 1. Personalizar la base con DNI + iniciales

Desde la raíz del proyecto ejecuta:

```powershell
php configurar.php TU_DNI_DE_8_DIGITOS
```

Ejemplo de formato generado:

```text
12345678_JPC_CASO09
```

Esto crea:

```text
config/local.php
sql/01-instalacion-local.sql
sql/02-restaurar-local.sql
```

## 2. Configuración local de la base

```text
Host: 127.0.0.1
Puerto: 3306
Base: TU_DNI_JPC_CASO09
Usuario MySQL: imprenta_app
Contraseña MySQL: Caso09-local!
```

Si MySQL usa otro puerto, por ejemplo 3307:

```powershell
$env:IMPRENTA_DB_PORT = '3307'
```

## 3. Instalar Composer

```powershell
composer install
```

Si ya existe `vendor/`:

```powershell
composer dump-autoload
```

## 4. Importar la base de datos

En PowerShell:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root
```

Dentro de MariaDB/MySQL:

```sql
SOURCE C:/xampp/htdocs/Cancho_Juan_Caso09/sql/01-instalacion-local.sql;
exit;
```

> `SOURCE` se ejecuta dentro de MariaDB/MySQL, no en PowerShell.

## 5. Ejecutar pruebas

```powershell
php tests/pruebas-permisos.php
php tests/pruebas-reglas.php
php tests/prueba-db.php
```

Las dos primeras deben mostrar todas las líneas `[OK]`. La tercera comprueba los datos iniciales de `COT-024`.

## 6. Levantar el proyecto

```powershell
php -S 127.0.0.1:8023 -t public
```

Abrir:

```text
http://127.0.0.1:8023/
```

## 7. Cuentas de autenticación

Todas usan la clave:

```text
Aula23-demo
```

| Usuario | Rol | Alcance |
|---|---|---|
| ejecutivo | Ejecutivo | Todas las cotizaciones |
| cliente_demo | Cliente | Solo Comercial Sur SAC |
| cliente_otro | Cliente | Solo Servicios Moquegua EIRL |

## 8. Datos exigidos por el caso

La instalación incluye:

```text
COT-024
Versión 1: 50 unidades · Reemplazada · S/ 150.00
Versión 2: 100 unidades · Vigente · S/ 260.00
```

Los precios de las partidas quedan persistidos en la base.

## 9. Demostración recomendada

### Caso de rechazo por regla

Entrar como `ejecutivo` e intentar crear una cotización o revisión con:

```text
Tiraje: 24
```

Resultado esperado:

```text
HTTP 422
El tiraje minimo es 25.
```

### Caso de rechazo por recurso

Entrar como `cliente_otro` y consultar o aceptar `COT-024`.

Resultado esperado:

```text
HTTP 403
```

Porque `COT-024` pertenece a otro cliente.

### Caso correcto de aceptación

Entrar como:

```text
cliente_demo
Aula23-demo
```

Consultar `COT-024`. La versión vigente es la versión 2. Usa su ID (en instalación limpia es 2) para aceptar.

Resultado esperado:

```text
HTTP 200
Última versión aceptada. La cotización queda cerrada.
```

Al consultar de nuevo debe verse:

```text
Versión 1: Reemplazada
Versión 2: Aceptada
Fecha de aceptación: registrada
```

Un segundo intento de aceptación debe devolver `409`.

## 10. Restaurar la demostración

Entra como root a MariaDB y ejecuta:

```sql
SOURCE C:/xampp/htdocs/Cancho_Juan_Caso09/sql/02-restaurar-local.sql;
exit;
```

## 11. Estructura del backend

```text
public/
  index.php           Punto de entrada y formularios
  login.php           Autenticación
  logout.php          Cierre de sesión
  permisos.php        Muestra permisos de la cuenta
  crear.php           Crea cotización
  revision.php        Crea nueva versión
  aceptar.php         Acepta última versión
  versiones.php       Consulta versiones e historial

src/
  Auth/               Sesión y permisos
  Database/           Conexión PDO
  Domain/             Reglas del negocio
  Repository/         Consultas SQL y persistencia
  Service/            Coordinación de transacciones
```

## 12. Dependencias entre clases

- `CotizacionRepositorio` **depende de PDO** porque recibe la conexión en el constructor.
- `CotizacionServicio` **depende de PDO y CotizacionRepositorio**.
- `Sesion` usa `Conexion` para autenticar contra MySQL.
- No se fuerza herencia: aquí predominan **dependencias y composición**.

## 13. GitHub

Desde la raíz:

```powershell
git init
git add .
git commit -m "Estructura inicial Caso 09"
git branch -M main
git remote add origin URL_DE_TU_REPOSITORIO
git push -u origin main
```

Commits recomendados después:

```text
Autenticacion y permisos
Cotizaciones y versiones
Transacciones e historial
Pruebas y documentacion
Entrega final Caso 09
```

## 14. Entrega

Nombre solicitado:

```text
Cancho_Juan_Caso09.zip
```

Adjuntar también el enlace del repositorio Git.
