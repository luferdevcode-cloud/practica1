1. index.html — el formulario
El HTML con los campos que el usuario completa. El action apunta a contacto.php.
2. config.php — la conexión
Guarda las credenciales y abre la conexión con mysqli_connect(). Si falla, el script se detiene ahí. Nunca sube a GitHub.
3. contacto.php — el servidor
Empieza con require_once 'config.php'. Limpia los datos con htmlspecialchars() para prevenir XSS. Guarda el registro con mysqli_query() e INSERT INTO.
4. .gitignore — antes del primer commit
Agrega config.php antes de hacer cualquier git add. Una vez subido, ya es tarde.
5. Git — subir el proyecto
git add . → git commit -m "mensaje" → git push. En ese orden, siempre.

Lo que lograste hoy

Formulario HTML funcionando
PHP recibiendo y sanitizando datos
INSERT ejecutado y guardado en la DB
config.php protegido con .gitignore
Commit y push a GitHub

No sé algo
    ↓
Lo busco
    ↓
Lo pruebo
    ↓
No entiendo por qué funciona
    ↓
Pregunto


El flujo en palabras simples

Primero, el código va a buscar el archivo config.php y lo carga. Ese archivo tiene los datos para conectarse a la base de datos, sin él nada funciona.

Luego pregunta: ¿el usuario acaba de enviar un formulario?

Si SÍ envió el formulario, hace esto:
Agarra el nombre que escribió el usuario en el formulario y lo limpia de caracteres peligrosos, luego lo guarda en la variable $nombre. Lo mismo hace con el correo y el mensaje.
Después toma esas tres variables y las mete dentro de la tabla mensajes en la base de datos. En ese momento el registro queda guardado.
Luego muestra en pantalla el nombre dentro de un título grande, el correo en un título mediano y el mensaje en un párrafo. Básicamente es una confirmación de lo que el usuario acaba de enviar.

Si NO envió el formulario, se salta todo eso.

Después de eso, sin importar si hubo formulario o no, el código va a la base de datos y pide todos los mensajes que hay guardados.
Con esos mensajes hace lo siguiente: los recorre uno por uno, y por cada uno muestra en pantalla el nombre, luego un salto de línea, luego el correo, otro salto de línea, luego el mensaje, y finalmente una línea horizontal para separarlo del siguiente.
Repite eso hasta que no queden más mensajes.


En resumen: guarda lo nuevo si llegó algo, y siempre muestra todo lo que hay guardado.