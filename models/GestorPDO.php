<?php

class GestorPDO extends Connection {

    public function __construct() {
        parent:: __construct();
    }

    public function listar(){
        $consulta = "SELECT * FROM flotaVehiculos";
        $stmt = $this->getConn()->query($consulta);
        $arrayVehiculo = [];
        
        while ($value = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if ($value['tipoVehiculo'] == 'Coche') {
                $vehiculo = new Coche(
                    $value['id'], $value['marca'], $value['modelo'], 
                    $value['matricula'], $value['precioDia'],
                    $value['numeroPuertas'], $value['tipoCombustible']
                );
        } elseif ($value['tipoVehiculo'] == 'Motocicleta') {
            $vehiculo = new Motocicleta(
                $value['id'], $value['marca'], $value['modelo'],
                $value['matricula'], $value['precioDia'],
                $value['cilindrada'], $value['incluyeCasco']
            );
        }
        $arrayVehiculo[] = $vehiculo;
        }

        return $arrayVehiculo;

    }

    public function agregarVehiculo ($vehiculo) {
        if ($vehiculo instanceof Coche) {
            $consulta = "INSERT INTO flotaVehiculos (marca, modelo, matricula, precioDia, tipoVehiculo, numeroPuertas, tipoCombustible) 
            VALUES (:marca, :modelo, :matricula, :precioDia, 'Coche', :numeroPuertas, :tipoCombustible)";
            $stmt = $this->getConn()->prepare($consulta);
            $stmt->bindValue(':marca', $vehiculo->getMarca());
            $stmt->bindValue(':modelo', $vehiculo->getModelo());
            $stmt->bindValue(':matricula', $vehiculo->getMatricula());
            $stmt->bindValue(':precioDia', $vehiculo->getPrecioDia());
            $stmt->bindValue(':numeroPuertas', $vehiculo->getNumPuertas());
            $stmt->bindValue(':tipoCombustible', $vehiculo->getTipoCombustible());
        } elseif ($vehiculo instanceof Motocicleta) {
            $consulta = "INSERT INTO flotaVehiculos (marca, modelo, matricula, precioDia, tipoVehiculo, cilindrada, incluyeCasco) 
            VALUES (:marca, :modelo, :matricula, :precioDia, 'Motocicleta', :cilindrada, :incluyeCasco)";
            $stmt = $this->getConn()->prepare($consulta);
            $stmt->bindValue(':marca', $vehiculo->getMarca());
            $stmt->bindValue(':modelo', $vehiculo->getModelo());
            $stmt->bindValue(':matricula', $vehiculo->getMatricula());
            $stmt->bindValue(':precioDia', $vehiculo->getPrecioDia());
            $stmt->bindValue(':cilindrada', $vehiculo->getCilindrada());
            $stmt->bindValue(':incluyeCasco', $vehiculo->isIncluyeCasco(), PDO::PARAM_BOOL);
        }

        return $stmt->execute();
    }

    public function eliminarVehiculo($id) {
        $consulta = "DELETE FROM flotaVehiculos WHERE id = :id";
        $stmt = $this->getConn()->prepare($consulta);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function obtenerVehiculoId($id) {
        $consulta = "SELECT * FROM flotaVehiculos WHERE id = :id";
        $stmt = $this->getConn()->prepare($consulta);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $value = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($value) {
            if ($value['tipoVehiculo'] == 'Coche') {
                return new Coche(
                    $value['id'], $value['marca'], $value['modelo'], 
                    $value['matricula'], $value['precioDia'],
                    $value['numeroPuertas'], $value['tipoCombustible']
                );
            } elseif ($value['tipoVehiculo'] == 'Motocicleta') {
                return new Motocicleta(
                    $value['id'], $value['marca'], $value['modelo'],
                    $value['matricula'], $value['precioDia'],
                    $value['cilindrada'], $value['incluyeCasco']
                );
            }
        }

        return null;
    }

    public function actualizarVehiculo($vehiculo) {
        if ($vehiculo instanceof Coche) {
            $consulta = "UPDATE flotaVehiculos SET marca = :marca, modelo = :modelo, matricula = :matricula, precioDia = :precioDia, 
            numeroPuertas = :numeroPuertas, tipoCombustible = :tipoCombustible WHERE id = :id";
            $stmt = $this->getConn()->prepare($consulta);
            $stmt->bindValue(':marca', $vehiculo->getMarca());
            $stmt->bindValue(':modelo', $vehiculo->getModelo());
            $stmt->bindValue(':matricula', $vehiculo->getMatricula());
            $stmt->bindValue(':precioDia', $vehiculo->getPrecioDia());
            $stmt->bindValue(':numeroPuertas', $vehiculo->getNumPuertas());
            $stmt->bindValue(':tipoCombustible', $vehiculo->getTipoCombustible());
            $stmt->bindValue(':id', $vehiculo->getId(), PDO::PARAM_INT);
        } elseif ($vehiculo instanceof Motocicleta) {
            $consulta = "UPDATE flotaVehiculos SET marca = :marca, modelo = :modelo, matricula = :matricula, precioDia = :precioDia, 
            cilindrada = :cilindrada, incluyeCasco = :incluyeCasco WHERE id = :id";
            $stmt = $this->getConn()->prepare($consulta);
            $stmt->bindValue(':marca', $vehiculo->getMarca());
            $stmt->bindValue(':modelo', $vehiculo->getModelo());
            $stmt->bindValue(':matricula', $vehiculo->getMatricula());
            $stmt->bindValue(':precioDia', $vehiculo->getPrecioDia());
            $stmt->bindValue(':cilindrada', $vehiculo->getCilindrada());
            $stmt->bindValue(':incluyeCasco', $vehiculo->isIncluyeCasco(), PDO::PARAM_BOOL);
            $stmt->bindValue(':id', $vehiculo->getId(), PDO::PARAM_INT);
        }

        return $stmt->execute();
    }


    public function registrarUsuario($usuario) {
        $consulta = "INSERT INTO Usuario (email, password) VALUES (:email, :password)";
        $stmt = $this->getConn()->prepare($consulta);
        $stmt->bindValue(':email', $usuario->getEmail());
        $stmt->bindValue(':password', password_hash($usuario->getPassword(), PASSWORD_DEFAULT));
        return $stmt->execute();
    }

    public function buscarUsuarioPorEmail($email) {
        $consulta = "SELECT * FROM Usuario WHERE email = :email";
        $stmt = $this->getConn()->prepare($consulta);
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        $value = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($value) {
            return new Usuario($value['id'], $value['email'], $value['password']);
        }

        return null;
    }

    public function loginUsuario($email, $password) {
        $usuario = $this->buscarUsuarioPorEmail($email);
        if ($usuario && password_verify($password, $usuario->getPassword())) {
            return $usuario;
        }
        return null;
    }


    public function guardarToken($userId, $token) {
        $consulta = "UPDATE Usuario SET remember_token = :token WHERE id = :id";
        $stmt = $this->getConn()->prepare($consulta);
        $stmt->bindValue(':token', $token);
        $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function buscarUsuarioPorToken($token) {
        $consulta = "SELECT * FROM Usuario WHERE remember_token = :token";
        $stmt = $this->getConn()->prepare($consulta);
        $stmt->bindValue(':token', $token);
        $stmt->execute();
        $value = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($value) {
            return new Usuario($value['id'], $value['email'], $value['password']);
        }

        return null;
    }

    public function borrarToken($userId) {
        $consulta = "UPDATE Usuario SET remember_token = NULL WHERE id = :id";
        $stmt = $this->getConn()->prepare($consulta);
        $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }

}
