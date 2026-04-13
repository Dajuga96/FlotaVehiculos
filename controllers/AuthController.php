<?php

class AuthController {
    private $gestor;

    public function __construct($gestor) {
        $this->gestor = $gestor;
    }

    public function login() {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $usuario = $this->gestor->loginUsuario($email, $password);

            if ($usuario) {
                $_SESSION['usuario_id'] = $usuario->getId();
                $_SESSION['usuario_email'] = $usuario->getEmail();
                header('Location: index.php');
                exit();
            } else {
                $error = 'Email o contraseña incorrectos.';
            }
        }

        require __DIR__ . '/../views/login.php';
    }

    public function registro() {
        $error = '';
        $exito = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirmar = $_POST['confirmar_password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = 'Todos los campos son obligatorios.';
            } elseif ($password !== $confirmar) {
                $error = 'Las contraseñas no coinciden.';
            } elseif ($this->gestor->buscarUsuarioPorEmail($email)) {
                $error = 'Ya existe un usuario con ese email.';
            } else {
                $usuario = new Usuario(0, $email, $password);
                if ($this->gestor->registrarUsuario($usuario)) {
                    $exito = 'Usuario registrado correctamente. Puedes iniciar sesión.';
                } else {
                    $error = 'Error al registrar el usuario.';
                }
            }
        }

        require __DIR__ . '/../views/registro.php';
    }

    public function logout() {
        session_destroy();
        header('Location: index.php');
        exit();
    }
}

?>
