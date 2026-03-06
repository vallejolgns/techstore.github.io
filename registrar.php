<?php
// Incluimos la conexión que creamos antes
include 'conexion.php';

// Verificamos que los datos lleguen por el método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Limpiamos los datos para evitar inyecciones básicas
    $user = mysqli_real_escape_string($conexion, $_POST['username']);
    $pass = $_POST['password'];

    // Encriptamos la contraseña para que no sea legible en la BBDD
    $pass_segura = password_hash($pass, PASSWORD_DEFAULT);

    // Preparamos la consulta SQL (Usamos '?' para máxima seguridad)
    $stmt = $conexion->prepare("INSERT INTO usuarios (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $user, $pass_segura);

    if ($stmt->execute()) {
        // SI TODO SALE BIEN:
        // 1. Usamos JS para guardar el nombre en el localStorage que ya usa tu index.html
        // 2. Redirigimos al inicio
        echo "<script>
                localStorage.setItem('user', '$user');
                alert('¡Usuario registrado correctamente!');
                window.location.href = 'index.html'; 
              </script>";
    } else {
        // Si hay un error (por ejemplo, el usuario ya existe)
        echo "<script>
                alert('Error: El nombre de usuario ya está en uso.');
                window.history.back();
              </script>";
    }

    // Cerramos la sentencia y la conexión
    $stmt->close();
    mysqli_close($conexion);
}
?>