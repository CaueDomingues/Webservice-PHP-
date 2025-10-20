<?php
  include_once("cabec.php");
?>

<div class="container d-flex align-items-center justify-content-center min-vh-100">
  <div class="alert alert-danger text-center p-4 shadow" role="alert" style="max-width: 500px; width: 100%;">
    <h4 class="alert-heading">Erro na Autenticação</h4>
    <p>E-mail ou senha inválidos. Tente novamente.</p>
    <hr>
    <a href="login.php" class="btn btn-outline-danger mt-2">Voltar para o Login</a>
  </div>
</div>

<?php
  include_once("rodape.php");
?>
