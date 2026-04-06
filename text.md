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