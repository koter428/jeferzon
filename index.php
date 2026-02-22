
<?php



include_once './controladores/usuarioSession.php';
include_once './controladores/usuarioActivo.php';

$usuario = new UsuarioSession();
$usuario_activo = new UsuarioActivo();

if ($usuario->usuarioLogeado()) {
    //pasamos los datos de sesion a la clase usuario activo
    $usuario_activo->setNombre($usuario->getNombre());
    $usuario_activo->setId_cliente($usuario->getIdCliente());
    
    include_once 'menu.php';
//    echo "usuario logeado";
} else if (isset ($_POST['usuario']) && isset ($_POST['pass'])) {


    $resultado = $usuario->existeUsuario($_POST['usuario'], $_POST['pass']);

    if ($resultado === true) {
//        echo strval($usuario->getIdCliente());
        //pasamos los datos de sesion a la clase usuario activo
        $usuario_activo->setNombre($usuario->getNombre());
        $usuario_activo->setId_cliente($usuario->getIdCliente());

        include_once 'menu.php';
    } elseif ($resultado === 'sin_intentos') {

        $error_sesion = 'Ya no le quedan intentos para ingresar.';
        include_once 'login.php';
    } elseif ($resultado === 'expirado') {

        $error_sesion = 'No se puede ingresar al sistema por falta de pago.';
        include_once 'login.php';
    } else {

        $error_sesion = 'Ususario y/o contraseña incorrecta.';
//        echo $error_sesion;
        include_once 'login.php';
    }
} else {
//    echo "login";
    include_once 'login.php';
}
?>

