<?php

class Motocicleta extends Vehiculo {

    protected $cilindrada;
    protected $incluyeCasco;        

    public function __construct ($id, $marca, $modelo, $matricula, $precioDia, $cilindrada, $incluyeCasco) {
        parent::__construct($id, $marca,$modelo, $matricula, $precioDia);
        $this->cilindrada = $cilindrada;
        $this->incluyeCasco = (bool)$incluyeCasco;
    }

    public function calcularAlquiler ($dias) {
        $costeBase = parent::calcularAlquiler($dias);
        if ($this->incluyeCasco) {
            $costeBase += 10;
        }
        return $costeBase;
    }

    public function getCilindrada() {
        return $this->cilindrada;
    }

    public function isIncluyeCasco() {
        return $this->incluyeCasco;
    }

    public function setCilindrada($cilindrada) {
        $this->cilindrada = $cilindrada;
    }

    public function setIncluyeCasco($incluyeCasco) {
        $this->incluyeCasco = (bool)$incluyeCasco;
    }

    
}




?>