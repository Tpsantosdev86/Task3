<?php

include 'Carro.php';

$carro1 = new Carro("Fiat Marea Turbo");
$carro1->consumo();
$carro1->velocidade();  
$carro1->potencia();    
$carro1->setCor ();     

echo"<br>";

include 'CarroEsportivo.php';   

$carro2 = new CarroEsportivo("Ferrari F40");
$carro2->consumo();                                 
$carro2->velocidade();  
$carro2->potencia();            
$carro2->setCor (); 

echo"<br>";

include 'CarroPopular.php';         
$carro3 = new CarroPopular("Chevrolet Celta");
$carro3->consumo();                 
$carro3->velocidade();  
$carro3->potencia();        
$carro3->setCor ();

?>