<?php

class Car {
    private $num_telaio;

    protected function setCarNumTelaio($string){
        $this->num_telaio = $string;
    }

    protected function getCarNumTelaio(){
        return $this->num_telaio;
    }
}

class Fiat extends Car {
    protected $license;
    protected $name;

    public function __construct($nome, $targa){
        $this->name = $nome;
        $this->license = $targa;
    }

    public function setMyCarNumTelaio($string){
        $this->setCarNumTelaio($string);
    }

    public function getMyCarNumTelaio(){
        return $this->getCarNumTelaio();
    }

    public function printAuto(){
        echo "La mia macchina è $this->name , con targa $this->license e numero di telaio " 
            . $this->getMyCarNumTelaio() . "\n";
    }
}

$car = new Fiat('Opel', 'ND123OJ');
$car->setMyCarNumTelaio('1234');
$car->printAuto();