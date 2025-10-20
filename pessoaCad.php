<?php include_once("cabec.php"); ?>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Custom Styling -->
<style>
  body {
    background-color: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
  }

  .form-container {
    background: #ffffff;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
    max-width: 700px;
    margin: 60px auto;
  }

  .form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
  }

  .form-header h2 {
    font-weight: bold;
    color: #2d3436;
    margin: 0;
  }

  .btn-cancel {
    background-color: #dfe6e9;
    color: #2d3436;
  }

  .btn-cancel:hover {
    background-color: #b2bec3;
  }

  .btn-submit {
    background-color: #6c5ce7;
    color: white;
  }

  .btn-submit:hover {
    background-color: #5a4bcf;
  }

  .form-label {
    font-weight: 500;
    color: #2d3436;
  }

  .form-check-label {
    font-weight: 400;
  }

  .form-check-input:checked {
    background-color: #6c5ce7;
    border-color: #6c5ce7;
  }

  .form-section {
    margin-bottom: 24px;
  }

  .form-switch {
    display: flex;
    align-items: center;
    gap: 10px;
  }
</style>

<div class="form-container">
  <div class="form-header">
    <h2>📝 Cadastro de Pessoa</h2>
    <a href="pessoa.php" class="btn btn-cancel">⬅ Voltar</a>
  </div>

  <form action="pessoaGrava.php" method="POST">
    
    <div class="form-section">
      <label for="nome" class="form-label">Nome Completo</label>
      <input type="text" name="nome" id="nome" class="form-control" required>
    </div>

    <div class="form-section">
      <label for="tipo" class="form-label">Tipo de Pessoa</label>
      <input type="text" name="tipo" id="tipo" list="optipo" class="form-control" required>
      <datalist id="optipo">
        <option value="F">Física</option>
        <option value="J">Jurídica</option>
      </datalist>
    </div>

    <div class="form-section">
      <label class="form-label d-block mb-2">Categoria</label>
      <div class="d-flex flex-wrap gap-3">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="cliente" id="cliente" value="1">
          <label class="form-check-label" for="cliente">Cliente</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="fornecedor" id="fornecedor" value="1">
          <label class="form-check-label" for="fornecedor">Fornecedor</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="func" id="func" value="1">
          <label class="form-check-label" for="func">Funcionário</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="transp" id="transp" value="1">
          <label class="form-check-label" for="transp">Transportador</label>
        </div>
      </div>
    </div>

    <div class="form-section">
      <label for="cidade" class="form-label">Cidade</label>
      <input type="text" name="cidade" id="cidade" class="form-control" required>
    </div>

    <div class="d-flex justify-content-end gap-3">
      <a href="pessoa.php" class="btn btn-cancel px-4">Cancelar</a>
      <input type="submit" value="Salvar" class="btn btn-submit px-4">
    </div>
  </form>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php include_once("rodape.php"); ?>
