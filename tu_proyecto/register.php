<?php
include 'conexion.php'; // Asegúrate de tener el archivo conexion.php que hicimos antes

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conexion, $_POST['username']);
    $pass = $_POST['password'];

    // Encriptamos la contraseña
    $pass_segura = password_hash($pass, PASSWORD_DEFAULT);

    // Insertar usuario
    $stmt = $conexion->prepare("INSERT INTO usuarios (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $user, $pass_segura);

    if ($stmt->execute()) {
        echo "<script>
                localStorage.setItem('user', '$user');
                alert('¡Registro completado!');
                window.location.href = 'index.html';
              </script>";
    } else {
        echo "<script>alert('Error: El usuario ya existe'); window.history.back();</script>";
    }
    $stmt->close();
    mysqli_close($conexion);
}
?>