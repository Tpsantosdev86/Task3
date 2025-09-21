<?php

Class CarroPopular extends Carro {

    public function consumo() {
        echo $this->modelo . " consome 1 litro a cada 10 km rodados. <hr />";  
    }   
    public function velocidade() {
        echo $this->modelo . " atinge a velocidade máxima de 180 km/h em 12 segundos. <hr />";    
    } 
    public function potencia() {
        echo $this->modelo . " possui uma potência de 120 cavalos. <hr />";   
    }
    public function setCor() {
        echo $this->modelo . " é da cor branca <hr />";    
    }   

}   

?>