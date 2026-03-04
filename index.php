<!doctype html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pizzaria</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="icon" href="favicon.ico">
</head>

<body>

  <div class="overlay"></div>

  <main>
    <div class="container">

      <div class="novo-pedido">
        <form action="" method="POST" class="novo-pedido-form">
          <h1>Pizza Tech</h1>
          <h3>Novo Pedido</h3>

          <label>Nome:</label>
          <input type="text" name="nome" required>

          <label>Escolha o sabor da Pizza:</label>
          <select name="sabor">
            <option value="Mussarela (R$ 50,00)">Mussarela - R$ 50,00</option>
            <option value="Calabresa (R$ 52,00)">Calabresa - R$ 52,00</option>
            <option value="Portuguesa (R$ 60,00)">Portuguesa - R$ 60,00</option>
          </select>

          <label>Borda recheada:</label>
          <div class="radio-group">
            <label>
              <input type="radio" name="borda" value="Sim (R$ 5,00)">
              Sim (+ R$5,00)
            </label>

            <label>
              <input type="radio" name="borda" value="Não" checked>
              Não
            </label>
          </div>

          <label>Bebidas (você pode escolher mais de uma):</label>
          <div class="checkbox-group">
            <label><input type="checkbox" name="bebidas[]" value="Refrigerante (R$ 8,00)"> Refrigerante lata -
              R$8,00</label>
            <label><input type="checkbox" name="bebidas[]" value="Suco (R$ 12,00)"> Suco 500ml - R$12,00</label>
            <label><input type="checkbox" name="bebidas[]" value="Água (R$ 5,00)"> Água 500ml - R$5,00</label>
          </div>

          <input type="submit" value="Finalizar Pedido">
        </form>
      </div>

      <?php
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        /* ENTRADA DE DADOS */
        $nome = $_POST['nome'];
        $sabor = $_POST['sabor'];
        $borda = $_POST['borda'] ?? "Não";
        $bebidas = $_POST['bebidas'] ?? [];

        $total = 0;

        /* VALOR DA PIZZA */
        switch ($sabor) {
          case 'Mussarela (R$ 50,00)':
            $total = 50;
            break;
          case 'Calabresa (R$ 52,00)':
            $total = 52;
            break;
          case 'Portuguesa (R$ 60,00)':
            $total = 60;
            break;
        }

        /* BORDA (+5 no total)*/
        if ($borda == "Sim (R$ 5,00)") {
          $total += 5;
        }

        /* BEBIDAS */
        foreach ($bebidas as $bebida) {
          if ($bebida == "Refrigerante (R$ 8,00)") {
            $total += 8;
          } elseif ($bebida == "Suco (R$ 12,00)") {
            $total += 12;
          } elseif ($bebida == "Água (R$ 5,00)") {
            $total += 5;
          }
        }

        /* SAÍDA DE DADOS */
        echo "<div class='resumo-pedido'>";
        echo "<h2>Resumo do Pedido</h2>";
        echo "<p><strong>Nome:</strong> $nome</p>";
        echo "<p><strong>Sabor:</strong> $sabor</p>";
        echo "<p><strong>Borda recheada:</strong> $borda</p>";

        if (empty($bebidas)) {
          echo "<p><strong>Bebidas:</strong> Nenhuma bebida selecionada</p>";
        } else {
          echo "<p><strong>Bebidas:</strong> " . implode(", ", $bebidas) . "</p>";
        }

        echo "<p><strong>Total a pagar:</strong> R$ " . number_format($total, 2, ',', '.') . "</p>";
        echo "</div>";
      }
      ?>

    </div>
  </main>

</body>

</html>