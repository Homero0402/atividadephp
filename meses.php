<?php 
$meses = array ('1' => 'Janeiro', '2' => 'Fevereiro', '3' => 'Marco','4' => 'Abril','5' => 'Maio','6' => 'Junho','7' => 'Julho','8' => 'Agosto','9' => 'Setembro','10' => 'Outubro','11' => 'Novembro','12' => 'Dezembro');
		$num = 11;
		foreach ($meses as $numero => $nome) {
		      	if ($numero == $num){
		      		echo "O nome do mes correspondente ao numero $num é: $nome";
		      	}
		      }      
 ?>