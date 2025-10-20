<?php
include_once("cabec.php");
include_once("config.php");

$conexao = db_connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome_antigo = $_POST['nome_antigo'];
  $novo_nome = $_POST['pesNome'];
  $tipo = $_POST['pesTipo'];
  $cliente = isset($_POST['pesCliente']) ? 1 : 0;
  $fornecedor = isset($_POST['pesFornecedor']) ? 1 : 0;
  $func = isset($_POST['pesFunc']) ? 1 : 0;
  $transp = isset($_POST['pesTransp']) ? 1 : 0;
  $cidade = $_POST['pesCidade'];

  $sql = "UPDATE pessoa SET 
            pesNome = :novo_nome,
            pesTipo = :tipo,
            pesCliente = :cliente,
            pesFornecedor = :fornecedor,
            pesFunc = :func,
            pesTransp = :transp,
            pesCidade = :cidade
          WHERE pesNome = :nome_antigo";

  $comando = $conexao->prepare($sql);
  $comando->bindParam(':novo_nome', $novo_nome);
  $comando->bindParam(':tipo', $tipo);
  $comando->bindParam(':cliente', $cliente);
  $comando->bindParam(':fornecedor', $fornecedor);
  $comando->bindParam(':func', $func);
  $comando->bindParam(':transp', $transp);
  $comando->bindParam(':cidade', $cidade);
  $comando->bindParam(':nome_antigo', $nome_antigo);

  $comando->execute();

  echo "<script>
    alert('Registro atualizado com sucesso!');
    window.location.href = 'pessoa.php';
  </script>";
  exit;
}

if (!isset($_GET['id'])) {
  echo "ID não fornecido.";
  exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM pessoa WHERE pesNome = :id";
$comando = $conexao->prepare($sql);
$comando->bindParam(':id', $id);
$comando->execute();

$pessoa = $comando->fetch(PDO::FETCH_OBJ);

if (!$pessoa) {
  echo "Pessoa não encontrada.";
  exit;
}
?>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<div class="container mt-4">
  <h3 class="text-center mb-4">Editar Pessoa</h3>

  <form method="POST" action="pessoaEdit.php">
    <!-- Campo escondido para guardar o nome original -->
    <input type="hidden" name="nome_antigo" value="<?= htmlspecialchars($pessoa->pesNome) ?>">

    <div class="mb-3">
      <label class="form-label">Nome</label>
      <input type="text" name="pesNome" class="form-control" value="<?= htmlspecialchars($pessoa->pesNome) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Tipo</label>
      <input type="text" name="pesTipo" class="form-control" list="optipo" value="<?= $pessoa->pesTipo ?>" required>
      <datalist id="optipo">
        <option value="F">Física</option>
        <option value="J">Jurídica</option>
      </datalist>
    </div>

    <div class="form-check form-switch mb-2">
      <input class="form-check-input" type="checkbox" name="pesCliente" id="cliente"
        <?= $pessoa->pesCliente ? 'checked' : '' ?>>
      <label class="form-check-label" for="cliente">Cliente</label>
    </div>

    <div class="form-check form-switch mb-2">
      <input class="form-check-input" type="checkbox" name="pesFornecedor" id="fornecedor"
        <?= $pessoa->pesFornecedor ? 'checked' : '' ?>>
      <label class="form-check-label" for="fornecedor">Fornecedor</label>
    </div>

    <div class="form-check form-switch mb-2">
      <input class="form-check-input" type="checkbox" name="pesFunc" id="func"
        <?= $pessoa->pesFunc ? 'checked' : '' ?>>
      <label class="form-check-label" for="func">Funcionário</label>
    </div>

    <div class="form-check form-switch mb-4">
      <input class="form-check-input" type="checkbox" name="pesTransp" id="transp"
        <?= $pessoa->pesTransp ? 'checked' : '' ?>>
      <label class="form-check-label" for="transp">Transportador</label>
    </div>

    <div class="mb-4">
      <label class="form-label">Cidade</label>
      <input type="text" name="pesCidade" class="form-control" value="<?= htmlspecialchars($pessoa->pesCidade) ?>" required>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-success">Salvar</button>
      <a href="pessoa.php" class="btn btn-secondary">Cancelar</a>
    </div>
  </form>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php include_once("rodape.php"); ?>
