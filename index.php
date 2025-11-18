<?php
// Inicializa variáveis
$resultado = "";
$classificacao = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $peso = floatval($_POST["peso"]);
    $altura = floatval($_POST["altura"]);

    if ($peso > 0 && $altura > 0) {
        $imc = $peso / ($altura * $altura);
        $resultado = "Seu IMC é: " . number_format($imc, 2, ",", ".");

        if ($imc < 18.5) $classificacao = "Abaixo do peso";
        elseif ($imc < 24.9) $classificacao = "Peso normal";
        elseif ($imc < 29.9) $classificacao = "Sobrepeso";
        elseif ($imc < 34.9) $classificacao = "Obesidade grau I";
        elseif ($imc < 39.9) $classificacao = "Obesidade grau II";
        else $classificacao = "Obesidade grau III";
    } else {
        $resultado = "Por favor, insira valores válidos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Calculadora de IMC</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f4f8;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .container {
      background: #fff;
      padding: 20px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      max-width: 350px;
      width: 100%;
    }

    @media (max-width: 480px) {
      .container {
      padding: 15px;
      max-width: 95%;
    }
    h1 {
      font-size: 1.4rem;
    }
    input, button {
      font-size: 1rem;
      padding: 12px;
    }
    }
    .container img {
    width: 100%;   /* ocupa toda a largura da div */
    height: 100%;  /* mantém proporção da imagem */
    display: block; /* remove espaçamento extra */
    padding: 70px 5px; 
    
    }
    .container p{
      font-size: 10px;
      color: #697681ff;
    }
    h1 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    label {
      display: block;
      margin: 10px 0 5px;
      color: #555;
    }
    input {
      width: 100%;
      padding: 8px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      width: 100%;
      padding: 10px;
      background: #0077ff;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }
    button:hover {
      background: #005fcc;
    }
    .resultado {
      margin-top: 20px;
      text-align: center;
      font-size: 18px;
      font-weight: bold;
    }
    .classificacao {
      margin-top: 10px;
      text-align: center;
      font-size: 16px;
      color: #444;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Calculadora de IMC</h1>
    <form method="post">
      <label for="peso">Peso (kg):</label>
      <input type="number" name="peso" id="peso" step="0.1" required>

      <label for="altura">Altura (m):</label>
      <input type="number" name="altura" id="altura" step="0.01" required>
      
      <button type="submit">Calcular</button>
    </form>

    <?php if ($resultado): ?>
      <div class="resultado"><?= $resultado ?></div>
      <div class="classificacao">Classificação: <?= $classificacao ?></div>
    <?php endif; ?>
  </div>
  <div class="container">
      <img src="tabela_IMC.jpg" alt="">
      <p>Fonte: https://abran.org.br/calculadoras/imc</p>
  </div>
</body>
</html>
