<?php

Class CarroEsportivo extends Carro {


    public function consumo() {
        echo $this->modelo . " consome 1 litro a cada 7,5 km rodados. <hr />";  
    }
    public function velocidade() {
        echo $this->modelo . " atinge a velocidade máxima de 315 km/h em 3,5 segundos. <hr />";    
    } 
    public function potencia() {
        echo $this->modelo . " possui uma potência de 500 cavalos. <hr />";   
    }
    public function setCor() {
        echo $this->modelo . " é da cor amarela <hr />";    
    }   

}       






?>
