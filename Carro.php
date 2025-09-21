<?php

Class Carro {
    public $modelo;
    public $cor;
    public $velMaxima;
    public $potencia; 

    public function __construct($_modelo) {
        $this->modelo = $_modelo;
    }

    public function consumo() {
        echo $this->modelo . " consome 1 litro a cada 8,7 km rodados. <hr />";  
    }

    public function velocidade() {
        echo $this->modelo . " atinge a velocidade máxima de 230 km/h em 8,5 segundos. <hr />";    
    }

    public function potencia() {
        echo $this->modelo . " possui uma potência de 300 cavalos. <hr />";   
    }

    public function setCor() {
        echo $this->modelo . " é da cor vermelha <hr />";    
    }   

}


?>