# Autenticación, bitácoras y validaciones

## 1. Autenticación de dos factores

El usuario ingresa su nombre de usuario y contraseña. El controlador comprueba la contraseña contra el hash de la cuenta. Si las credenciales son correctas, genera un código aleatorio de seis dígitos y lo envía al correo registrado. La pantalla de verificación pide ese código antes de abrir la sesión.

La base de datos guarda el hash del código y la fecha de vencimiento. El código queda ligado a la sesión que lo solicitó, dura cinco minutos y se elimina al usarlo. Después de cinco códigos incorrectos con formato válido, el usuario tiene que volver a iniciar sesión para pedir otro. También se limitan los intentos por minuto y se renueva el identificador de sesión al completar el acceso.

El guard `web` configurado en `config/auth.php` utiliza el modelo `User`. El Administrador puede gestionar usuarios, catálogo y ventas. El Gerente puede gestionar el catálogo y las ventas, y el Cliente accede a su pantalla de inicio. La cuenta puede habilitarse como comprador, vendedor o ambos. Las ventas guardan quién participó en cada función.

## 8. Bitácoras

Laravel registra los intentos de acceso en el canal `auth`. Se genera un archivo diario en `storage/logs/auth-AAAA-MM-DD.log` con una retención de 14 días. Cada registro incluye la dirección IP. Cuando el controlador identifica la cuenta, también guarda su ID. Las contraseñas, los códigos y sus hashes quedan fuera de la bitácora.

| Evento | Cuándo se registra |
| --- | --- |
| `auth.login.succeeded` | El código es correcto y se abre la sesión. |
| `auth.login.user_not_found` | El nombre de usuario no existe. |
| `auth.login.password_incorrect` | La cuenta existe y la contraseña es incorrecta. |
| `auth.otp.invalid` | El código es incorrecto, tiene un formato inválido o la verificación ya no está disponible. |
| `auth.otp.expired` | Se intenta verificar un código después de su vencimiento. |
| `auth.otp.mail_failed` | El servidor SMTP no pudo enviar el código. |

La pantalla muestra el mismo mensaje para un usuario inexistente y una contraseña incorrecta. La bitácora distingue ambos casos para que se puedan revisar.

## 10. Validaciones

Los `FormRequest` revisan los datos en el servidor antes de guardarlos. Las vistas Blade muestran los mensajes en español junto al campo correspondiente. Al corregir un formulario, se recuperan los valores ingresados y se vuelven a pedir la contraseña y el código de acceso cuando corresponda.

| Formulario | Qué se valida |
| --- | --- |
| Acceso y código | Formato del nombre de usuario, longitud de la contraseña y código de seis dígitos. |
| Usuarios | Longitud del nombre, usuario y correo únicos, rol permitido, banderas de compra y venta y confirmación de una contraseña de al menos 12 caracteres con letras y números. |
| Categorías | Nombre único de 2 a 80 caracteres con letras o números. La descripción admite hasta 500 caracteres. |
| Productos | Clave única, categoría registrada, precio positivo con hasta dos decimales y existencias enteras entre cero y un millón. |
| Ventas | Comprador y vendedor distintos, cuentas habilitadas para cada función, producto activo y cantidad entera positiva. |

Al registrar una venta, el controlador vuelve a comprobar a los participantes y el inventario dentro de una transacción. Si hay existencias suficientes, guarda el precio vigente del catálogo y descuenta las unidades en la misma operación. Si la cantidad excede el inventario, el formulario muestra cuántas unidades quedan.
