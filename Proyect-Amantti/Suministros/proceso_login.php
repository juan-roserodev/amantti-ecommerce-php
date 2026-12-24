<?php
// Revisa el correo y la contraseña. Lo incluye Views/login.php, que muestra $login_error si algo falla.
require_once 'ayudas.php';
require_once 'conexion.php';

/** A dónde va cada quien después de entrar. Solo se aceptan estos destinos, nunca una dirección que llegue por la URL. */
function destino_al_entrar(int $rol, string $volver): string
{
    if ($rol === 1) {
        return 'Views/Administrador/index_admin.php';
    }

    return match ($volver) {
        'carrito' => 'Views/Cliente/carrito.php',
        'pedidos' => 'Views/Cliente/pedidos.php',
        default => 'Views/Cliente/index.php',
    };
}

$login_error = null;

if (isset($_POST['logueo'])) {
    $correo = trim($_POST['correo'] ?? '');
    $contraseña = $_POST['contraseña'] ?? '';

    $consulta = $conexion->prepare('SELECT * FROM usuarios WHERE correo = ? AND estado = 1');
    $consulta->bind_param('s', $correo);
    $consulta->execute();
    $usuario = $consulta->get_result()->fetch_assoc();

    if ($usuario && password_verify($contraseña, $usuario['contraseña'])) {
        // Un identificador de sesión nuevo al entrar evita la fijación de sesión.
        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $usuario['id'];
        $_SESSION['rol_id'] = (int) $usuario['rol_id'];
        $_SESSION['correo'] = $usuario['correo'];
        $_SESSION['nombre'] = $usuario['nombres'];

        header('Location: ' . ruta(destino_al_entrar((int) $usuario['rol_id'], $_GET['volver'] ?? '')));
        exit;
    }

    // El mismo mensaje en los dos casos: no se le cuenta a nadie qué correos existen.
    $login_error = 'El correo o la contraseña no coinciden. Revísalos e inténtalo otra vez.';
}
