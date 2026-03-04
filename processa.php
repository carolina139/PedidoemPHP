<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nome = $_POST['nome'];
  $sabor = $_POST['sabor'];
  $borda = $_POST['borda']? true : false;
  $bebidas = isset($_POST['bebidas'])? $_POST['bebidas'] : [];
  

  switch ($sabor) {
    case 'Mussarela':
      $total = 50;
      break;
    case 'Calabresa':
      $total = 52;
      break;
    case 'Portuguesa':
      $total = 60;
      break;
  }
      if($borda==true){
        $total += 5;
      }
      foreach($bebidas as $bebida){
        if($bebida == "Refrigerante (R$ 8,00)"){
          $total += 8;
        } else if($bebida == "Suco (R$ 12,00)"){
          $total += 12;
        } else if($bebida == "Água (R$ 5,00)"){
          $total += 5;
        }
      }



  echo "<div class='pedido' >";
  echo "<h3>Resumo do Pedido</h3>";
  echo "<p><strong>Nome: </strong>" . $nome . "</p>";
  echo "<p><strong>Sabor: </strong>" . $sabor . "</p>";
  echo "<p><strong>Borda Recheada: </strong>" . ($borda == 'true' ? 'Sim' : 'Não') . "</p>";
  if(empty($bebidas)){
    echo "<p><strong>Bebidas: </strong>Nenhuma bebida selecionada</p>";
  }
  else {
    echo "<p><strong>Bebidas: </strong></p>";
    foreach($bebidas as $bebida){
      echo "<p><strong>Bebidas: </strong>" . $bebida . "</p>";
    }
  }
  echo "<p><strong>Total: </strong>R$ " . number_format($total, 2, ',', '.') . "</p>";
  echo "</div>";
}
?>