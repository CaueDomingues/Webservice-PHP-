<?php
  include_once("cabec.php");
?>

<div class="container d-flex align-items-center justify-content-center min-vh-100">
  <div class="card shadow p-4" style="max-width: 400px; width: 100%;">
    <h3 class="text-center mb-4">Acesso ao Sistema</h3>

    <form name="dados" action="autentica.php" method="GET">
      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" name="email" id="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="senha" class="form-label">Senha</label>
        <input type="password" name="senha" id="senha" class="form-control" required>
      </div>

      <div class="d-grid">
        <button type="submit" name="btnEnviar" class="btn btn-primary">Entrar</button>
      </div>
    </form>
  </div>
</div>

<?php
  include_once("rodape.php");
?>
