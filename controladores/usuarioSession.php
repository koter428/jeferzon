<?php

include_once 'conexion/db.php';

class UsuarioSession {

    public function __construct() {
        session_start();
    }

    public function existeUsuario($usuario, $pass) {

        $passMD5 = md5($pass);
        $db = new DB();
        $pdo = $db->conectar();

        // Traemos al usuario por nombre para verificar intentos y contraseña
        $query = $pdo->prepare("SELECT
                u.id_usuario,
                u.usuario,
                u.password,
                u.intentos,
                u.limite_intentos,
                c.descripcion as rol,
                u.id_cargo,
                u.id_permiso,
                p.descripcion as permiso
            FROM usuario u
            JOIN cargo c ON c.id_cargo = u.id_cargo
            LEFT JOIN permiso p ON p.id_permiso = u.id_permiso
            WHERE u.usuario LIKE :usuario");
        $query->execute(['usuario' => $usuario]);

        $user = $query->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        // Si superó el límite de intentos no permitimos acceso
        if ($user['intentos'] >= $user['limite_intentos']) {
            return 'sin_intentos';
        }

        if ($user['password'] === $passMD5) {
            // Restablecemos los intentos
            $upd = $pdo->prepare("UPDATE usuario SET intentos = 0 WHERE id_usuario = :id");
            $upd->execute(['id' => $user['id_usuario']]);

            $_SESSION['id_usuario']      = $user['id_usuario'];
            $_SESSION['nombre_apellido'] = $user['usuario'];
            $_SESSION['id_rol']          = $user['id_cargo'];
            $_SESSION['id_permiso']      = $user['id_permiso'];
            $_SESSION['rol']             = $user['rol'];
            $_SESSION['permiso'] = $user['permiso'];
            $_SESSION['usuario'] = $user;
            return true;
        }

        // Contraseña incorrecta: sumamos un intento
        $upd = $db->conectar()->prepare("UPDATE usuario SET intentos = intentos + 1 WHERE id_usuario = :id");
        $upd->execute(['id' => $user['id_usuario']]);

        $nuevoIntento = $user['intentos'] + 1;
        if ($nuevoIntento >= $user['limite_intentos']) {
            return 'sin_intentos';
        }

        return false;
        $db->cerrar();
    }

    public function usuarioLogeado() {
        if (isset($_SESSION['id_usuario'])) {
            return true;
        } else {
            return false;
        }
    }

    public function getNombre() {
        return $_SESSION['nombre_apellido'];
    }

    public function getIdCliente() {
        return $_SESSION['id_usuario'];
    }

//##############################################################################
//##############################################################################
//##############################PARA ADMINISTRADORES#######################
//##############################################################################
//##############################################################################
public function existeAdmin($usuario, $pass) {
    $passMD5 = md5($pass);
    $db = new DB();

    $query = $db->conectar()->prepare("
        SELECT
            u.id_usuario,
            u.password,
            c.descripcion as rol,
            u.id_cargo,
            u.id_permiso,
            p.descripcion as permiso
        FROM usuario u
        JOIN cargo c ON c.id_cargo = u.id_cargo
        LEFT JOIN permiso p ON p.id_permiso = u.id_permiso
        WHERE u.usuario = :usuario AND u.password = :pass
    ");
    $query->execute(['usuario' => $usuario, 'pass' => $passMD5]);
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $_SESSION['id_usuario'] = $user['id_usuario'];
        $_SESSION['nombre_apellido'] = $user['usuario'];
        $_SESSION['id_rol'] = $user['id_cargo'];
        $_SESSION['id_permiso'] = $user['id_permiso'];
        $_SESSION['rol'] = $user['rol'];
        $_SESSION['permiso'] = $user['permiso'];
        $_SESSION['usuario'] = $user;
        return true;
    } else {
        return false;
    }
    $db->cerrar();
}

//    public function existeAdmin($usuario, $pass) {
//
//        //conversor  a md5
//        $passMD5 = md5($pass);
//        //instancia de la clase BD para conexiones con la base de datos
//        $db = new DB();
//
//        //preparamos la sentencia a ser ejecutada
//        $query = $db->conectar()->prepare("SELECT nombre_apellido,"
//                . "id_usuario FROM usuario WHERE nombre = :usuario "
//                . "and clave = :pass;");
//        //agregamos los valores a la consulta mediante la ayuda de un diccionario
//        $query->execute(['usuario' => $usuario, 'pass' => $passMD5]);
//        $user = $query->fetch(PDO::FETCH_ASSOC);
//
//        if ($user) {
//            $_SESSION['id_usuario'] = $user['id_usuario'];
//            $_SESSION['nombre_apellido'] = $user['nombre_apellido'];
//            $_SESSION['rol'] = $user['rol'];
//
//            return true;
//        } else {
//            return false;
//        }
////        if ($query->rowCount()) {
////
////            foreach ($query as $user) {
////                $_SESSION['nombre_apellido_admin'] = $user['nombre_apellido'];
////                $_SESSION['id_usuario'] = $user['id_usuario'];
////
////                return true;
////            }
////        } else {
////            return false;
////        }
//    }

    /**
     * 
     * @return boolean
     */
    public function adminLogeado() {
        if (isset($_SESSION['id_usuario'])) {
            return true;
        } else {
            return false;
        }
    }

    public function getNombreAdmin() {
        return $_SESSION['nombre_apellido_admin'];
    }

    public function getIdAdmin() {
        return $_SESSION['id_usuario'];
    }

}
