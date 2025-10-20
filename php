<?php include_once("cabec.php"); ?>

<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(to right, #f0f4f7, #d9e2ec);
    margin: 0;
    padding: 0;
  }

  #container {
    max-width: 600px;
    margin: 80px auto;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    padding: 40px;
    text-align: center;
  }

  h3 {
    font-size: 24px;
    color: #2c3e50;
    margin-bottom: 20px;
  }

  h4 {
    font-size: 20px;
    color: #2980b9;
    margin-top: 30px;
  }

  @media (max-width: 600px) {
    #container {
      padding: 20px;
    }

    h3 {
      font-size: 20px;
    }

    h4 {
      font-size: 18px;
    }
  }
</style>

<div id="container">
  <h3>Técnicas Avançadas de Programação Web e Mobile</h3>

  <p>&nbsp;</p>

  <h4>
    <?php
      if (isset($_SESSION['nome'])) {
        echo "Usuário: " . htmlspecialchars($_SESSION['nome']);
      } else {
        echo "Usuário Desconectado";
      }
    ?>
  </h4>
</div>

<?php include_once("rodape.php"); ?>
