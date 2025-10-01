<?php 

$matrizA = array(
array (25,12,35),
array (85,47,98),
array (32,38,105),
);

$matrizB = array(
array (98,65,35),
array (5,27,8),
array (74,14,3),
);

$matrizC = array(
array (0,0,0),
array (0,0,0),
array (0,0,0),
);

for ($i=0; $i <3 ; $i++) { 
	for ($j=0; $j <3 ; $j++) { 
		$matrizC[$i][$j] = $matrizA[$i][$j] + $matrizB[$i][$j];
	}
}


print_r($matrizA); 
echo "<br/>"; 
echo "<br/>"; 
print_r($matrizB);
echo "<br/>"; 
echo "<br/>"; 
print_r($matrizC);
echo "<br/>"; 
echo "<br/>"; 
 foreach ($matrizA	 as $i) {
    $somaLinha = array_sum($i);
    $somasSubArrays[] = $somaLinha; 
}

echo "\n";
$somaGeral = array_sum($somasSubArrays);
echo "A soma geral da matrizA é: " . $somaGeral; 

echo "<br/>"; 
echo "<br/>";

foreach ($matrizB	 as $i) {
    $somaLinha = array_sum($i);
    $somasSubArrays[] = $somaLinha; 
}

echo "\n";
$somaGeral = array_sum($somasSubArrays);
echo "A soma geral da matrizB é: " . $somaGeral; 

echo "<br/>"; 
echo "<br/>";

foreach ($matrizC	 as $i) {
    $somaLinha = array_sum($i);
    $somasSubArrays[] = $somaLinha; 
}

echo "\n";
$somaGeral = array_sum($somasSubArrays);
echo "A soma geral da matrizC é: " . $somaGeral; 
?>
	 
 

 
  