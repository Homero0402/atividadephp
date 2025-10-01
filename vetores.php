<?php 
$notas = array(
array("João", "São Paulo", 16, "M"),
array("Maria", "Rio de Janeiro", 67, "F"),
array("Lucas", "Santos", 49, "M"),
array("Caio", "São Vicente", 64, "M"),
array("Clara", "Praia Grande", 12, "F"),
array("Beatriz", "Ibiuna", 45, "F"),
array("Gabriel", "Parana", 27, "M"),
array("Nathalia", "Ubatuba", 34, "F"),
array("Pedro", "Buzios", 23, "M"),
array("José", "Gramado", 15, "M"),
);

	echo "Lista de nomes e Idades<br/>";
	for ($i=0; $i <10 ; $i++) { 
		echo $notas[$i][0] . " - " . $notas[$i][2] . "<br/>";
	}
 ?>