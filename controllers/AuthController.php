<?php

class AuthController {
    private $gestor;

    public function __construct($gestor) {
        $this->gestor = $gestor;
    }

    public function verificarCookie() {
        if (!isset($_SESSION['usuario_id']) && isset($_COOKIE['recordar_token'])) {
            try {
                $token = $_COOKIE['recordar_token'];
                $usuario = $this->gestor->buscarUsuarioPorToken($token);

                if ($usuario) {
                    $_SESSION['usuario_id'] = $usuario->getId();
                    $_SESSION['usuario_email'] = $usuario->getEmail();
                } else {
                    setcookie('recordar_token', '', time() - 3600, '/');
                }
            } catch (Exception $e) {
                setcookie('recordar_token', '', time() - 3600, '/');
            }
        }
    }

    public function login() {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['pass'] ?? '';
            $recordar = isset($_POST['recordar']);

            $usuario = $this->gestor->loginUsuario($email, $password);

            if ($usuario) {
                $_SESSION['usuario_id'] = $usuario->getId();
                $_SESSION['usuario_email'] = $usuario->getEmail();

                if ($recordar) {
                    $token = bin2hex(random_bytes(32));
                    $this->gestor->guardarToken($usuario->getId(), $token);
                    setcookie('recordar_token', $token, time() + (30 * 24 * 60 * 60), '/');
                }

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
            $password = $_POST['pass'] ?? '';
            $confirmar = $_POST['pass2'] ?? '';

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
        if (isset($_SESSION['usuario_id'])) {
            $this->gestor->borrarToken($_SESSION['usuario_id']);
        }
        setcookie('recordar_token', '', time() - 3600, '/');
        session_destroy();
        header('Location: index.php');
        exit();
    }
}

?>
