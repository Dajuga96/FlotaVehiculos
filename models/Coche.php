<?php

class Coche extends Vehiculo {

    protected $numPuertas;
    protected $tipoCombustible;

    public function __construct($id, $marca, $modelo, $matricula, $precioDia, $numPuertas, $tipoCombustible) {
        parent::__construct($id, $marca, $modelo, $matricula, $precioDia);
        $this->numPuertas = $numPuertas;
        $this->tipoCombustible = $tipoCombustible;
    }

    public function calcularAlquiler($dias) {
        $costeBase = parent::calcularAlquiler($dias);
        if ($this->tipoCombustible == 'eléctrico') {
            $costeBase *= 1.05;
        }
        return $costeBase;
    }

    public function getNumPuertas() {
        return $this->numPuertas;
    }

    public function getTipoCombustible() {
        return $this->tipoCombustible;
    }

    public function setNumPuertas($numPuertas) {
        $this->numPuertas = $numPuertas;
    }

    public function setTipoCombustible($tipoCombustible) {
        $this->tipoCombustible = $tipoCombustible;
    }

}

?>