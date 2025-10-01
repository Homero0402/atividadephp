<?php 
$notas = array(
array("José", 8),
array("João", 6),
array("Maria", 5),
array("Lucas", 4),
array("Caio", 9),
array("Clara", 3),
array("Beatriz", 5),
array("Gabriel", 6),
array("Nathalia", 7),
array("Pedro", 8),
);
$soma = 0;

foreach ($notas	 as $i) {
    $somaLinha = array_sum($i);
    $somasSubArrays[] = $somaLinha; 
}

echo "\n";
$somaGeral = array_sum($somasSubArrays);
 
$somaGeral = $somaGeral / 10;
	echo "A média da sala é: " . $somaGeral;
	echo "<br/>";
	echo "A maior nota é a do Caio que foi 9";


 ?>