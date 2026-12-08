# Defensa oral - preguntas probables

## ¿Dónde está la configuración?

En `config/database.php`. Después de ejecutar `php configurar.php TU_DNI`, se genera `config/local.php` con host, puerto, base, usuario y contraseña local.

## ¿Cuál es el punto de entrada?

`public/index.php`. Muestra login o el panel según exista una sesión.

## ¿Dónde se autentica?

`src/Auth/Sesion.php`. Busca el usuario con PDO y valida la contraseña con `password_verify()`.

## ¿Dónde se deciden los permisos?

`src/Auth/Permisos.php`.

## ¿Qué diferencia hay entre rol y recurso?

El rol indica qué acción puede hacer una cuenta. El recurso limita sobre qué cotización puede hacerlo. Un Cliente solo puede acceder a cotizaciones de su propio `cliente_id`.

## ¿Dónde está SQL?

En `src/Repository/CotizacionRepositorio.php`. El repositorio concentra SELECT, INSERT y UPDATE.

## ¿Qué hace el servicio?

`src/Service/CotizacionServicio.php` coordina reglas y transacciones. No contiene HTML.

## ¿Dónde hay dependencia de clases?

`CotizacionRepositorio` depende de `PDO`. `CotizacionServicio` depende de `PDO` y de `CotizacionRepositorio` porque los recibe en su constructor.

## ¿Hay herencia?

No se fuerza herencia porque el caso no la necesita. La estructura usa dependencias y composición. Herencia sería una relación “es un”; dependencia significa “usa o necesita a”.

## ¿Por qué transacción?

Porque una versión y todas sus partidas deben quedar juntas. Si una partida falla, se hace `rollBack()` y no queda una versión incompleta.

## ¿Cómo se calcula el total?

Primero se guardan las partidas y sus precios. Después el repositorio ejecuta `SUM(cantidad * precio_unitario)` sobre los datos persistidos y actualiza el total de la versión.

## ¿Cómo impiden aceptar una versión anterior?

Antes de aceptar, el servicio bloquea la cotización y consulta la última versión con `ORDER BY numero_version DESC LIMIT 1 FOR UPDATE`. El ID enviado debe coincidir con esa versión y su estado debe ser `Vigente`.

## ¿Qué pasa después de aceptar?

La versión pasa a `Aceptada`, se guarda `aceptada_en`, la cotización pasa a `Aceptada` y se registra el evento. Otro intento devuelve 409.

## ¿Dónde se demuestra el tiraje mínimo?

En `ReglasCotizacion::validarTiraje()` y también en MySQL con `CHECK (tiraje >= 25)`. Un tiraje 24 se rechaza.

## ¿Para qué sirve el historial?

Da trazabilidad: guarda actor, evento, versión, detalle y fecha.

## ¿Qué significa depurar?

Localizar la causa de un error, comprobar datos y flujo, y corregirlo sin alterar innecesariamente lo que ya funciona.
