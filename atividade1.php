<?php 

    $emp = array(
          array(1,"José",4000),
          array(2,"Maria",5000),
          array(3, "João", 3000),
    );
  
   for ($linha=0; $linha<3 ; $linha++) { 
  		for ($coluna=0; $coluna <3 ; $coluna++) { 
  			var_dump($emp[$linha][$coluna]. " ");
  		}
  		echo "<br/>";


   }	

 ?>
 <?php 
 echo "<br/>";
$arr = array ('v' => 'Vermelho', 'v' => 'Verde', 'a' => 'Azul',
		array ('azul', 'marrom', 'preto'));
	
		echo json_encode($arr);

  ?>
  <?php 
      echo "<br/>";
      echo "<br/>";
      $arr = array (1,2,3,4,5);
      echo json_encode($arr);

   ?>
   <?php 
      echo "<br/>";
      echo "<br/>";
      $arr = array (1,2,3,4,5);
      foreach ($arr as $value) {
      	echo $value . " ";
      }

   ?>
   <?php 
      echo "<br/>";
      echo "<br/>";
      $arr = array ('v' => 'Verde', 'e' => 'Verde', 'z' => 'Azul');
		foreach ($arr as $key => $value) {
		      	echo $key . "=>" . $value . "\n";
		      }      

   ?>