<?php
// db/hashear_passwords_iniciales.php
// Ejecuta esto UNA sola vez desde el navegador
// (http://localhost/tienda_accesorios/db/hashear_passwords_iniciales.php)
// para convertir las contraseñas de texto plano que trae el .sql
// (admin123, etc.) en hashes reales de password_hash().

require_once __DIR__ . '/../config/conexion.php';

$usuarios = $conexion->query("SELECT idusuario, nomusuario, password FROM Usuarios")->fetchAll();

$actualizados = 0;
foreach ($usuarios as $u) {
    // Si ya está hasheado, lo saltamos
    if (str_starts_with($u['password'], '$2y$')) {
        continue;
    }
    $nuevoHash = password_hash($u['password'], PASSWORD_DEFAULT);
    $stmt = $conexion->prepare("UPDATE Usuarios SET password = :hash WHERE idusuario = :id");
    $stmt->execute([':hash' => $nuevoHash, ':id' => $u['idusuario']]);
    $actualizados++;
}

echo "Listo. Contraseñas actualizadas: $actualizados.<br>";
echo "Ya puedes iniciar sesión en /tienda_accesorios/auth/login.php con, por ejemplo, usuario <b>admin</b> y contraseña <b>admin123</b>.<br>";
echo "<strong>Ahora borra este archivo.</strong>";
