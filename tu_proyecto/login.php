<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conexion, $_POST['username']);
    $pass = $_POST['password'];

    // Buscamos al usuario por su nombre
    $stmt = $conexion->prepare("SELECT password FROM usuarios WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $fila = $resultado->fetch_assoc();
        
        // Verificamos si la contraseña coincide con el hash de la BBDD
        if (password_verify($pass, $fila['password'])) {
            // LOGIN CORRECTO
            echo "<script>
                    localStorage.setItem('user', '$user');
                    window.location.href = 'index.html';
                  </script>";
        } else {
            echo "<script>alert('Contraseña incorrecta'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('El usuario no existe'); window.history.back();</script>";
    }
    $stmt->close();
    mysqli_close($conexion);
}
?>