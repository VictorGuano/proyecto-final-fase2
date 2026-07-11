<?php
// 1. Reanudamos la sesión existente para poder modificarla
session_start();

// 2. Vaciamos todas las variables de sesión (como el id_usuario, username, etc.)
session_unset();

// 3. Destruimos la sesión por completo en el servidor
session_destroy();

// 4. Redirigimos al usuario de vuelta a la página de login (index.html)
header("Location: ../index.html");
exit();
?>