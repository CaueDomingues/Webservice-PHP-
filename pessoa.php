<?php
  include_once("cabec.php");

  $data = $_REQUEST;
  extract($data);

  $pesquisa = isset($pesquisa) ? "%" . $pesquisa . "%" : "%";

  include_once("config.php");
  $conexao = db_connect();

  $sql = "SELECT pesNome, pesTipo, 
                 pesCliente, pesFornecedor, pesFunc, pesTransp,
                 pesCidade
          FROM pessoa
          WHERE pesNome LIKE :pesquisa
          ORDER BY pesNome";

  $comando = $conexao->prepare($sql);
  $comando->bindParam(':pesquisa', $pesquisa);
  $comando->execute();

  $dados = $comando->fetchAll(PDO::FETCH_OBJ);
?>

<!-- Bootstrap + Custom Style -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  body {
    background-color: #f7f9fc;
    font-family: 'Inter', sans-serif;
  }

  .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid #e0e6ed;
    margin-bottom: 2rem;
  }

  .page-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: #4a4a4a;
  }

  .action-buttons .btn {
    margin-left: 0.5rem;
    border-radius: 8px;
    padding: 0.5rem 1.2rem;
    font-weight: 500;
    transition: all 0.2s ease-in-out;
  }

  .btn-new {
    background-color: #6c5ce7;
    color: #fff;
  }

  .btn-new:hover {
    background-color: #5a4bcf;
  }

  .btn-clear {
    background-color: #dfe6e9;
    color: #2d3436;
  }

  .btn-clear:hover {
    background-color: #b2bec3;
  }

  .search-section {
    max-width: 500px;
    margin: 0 auto 2rem auto;
  }

  .search-section input {
    border-radius: 10px;
    padding: 0.75rem;
    font-size: 1rem;
  }

  .table-custom thead {
    background-color: #f0f0f0;
  }

  .table-custom th {
    text-transform: uppercase;
    font-size: 0.85rem;
    color: #636e72;
    border-bottom: 2px solid #ccc;
  }

  .table-custom td {
    vertical-align: middle;
    font-size: 0.95rem;
  }

  .table-custom tbody tr:hover {
    background-color: #f1f2f6;
  }

  .btn-edit {
    background-color: #00cec9;
    color: #fff;
  }

  .btn-edit:hover {
    background-color: #00b2af;
  }

  .btn-delete {
    background-color: #ff7675;
    color: white;
  }

  .btn-delete:hover {
    background-color: #d63031;
  }

  .actions {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    flex-wrap: wrap;
  }
</style>

<div class="container mt-5">
  <!-- Cabeçalho -->
  <div class="page-header">
    <div class="page-title">👥 Gestão de Pessoas</div>
    <div class="action-buttons">
      <a href="pessoaCad.php?op=I" class="btn btn-new">➕ Novo</a>
      <a href="pessoa.php" class="btn btn-clear">🧹 Limpar</a>
    </div>
  </div>

  <!-- Busca -->
  <div class="search-section mb-4">
    <form action="pessoa.php" method="GET">
      <div class="input-group">
        <input 
          type="text" 
          class="form-control" 
          name="pesquisa" 
          placeholder="Pesquisar por nome..." 
          value="<?= htmlspecialchars($_GET['pesquisa'] ?? '') ?>"
        >
        <button class="btn btn-primary" type="submit">🔍 Buscar</button>
      </div>
    </form>
  </div>

  <!-- Tabela -->
  <div class="table-responsive">
    <table class="table table-custom table-bordered align-middle text-center">
      <thead>
        <tr>
          <th>Nome</th>
          <th>Tipo</th>
          <th>Cliente</th>
          <th>Fornecedor</th>
          <th>Funcionário</th>
          <th>Transportador</th>
          <th>Cidade</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($dados) === 0): ?>
          <tr>
            <td colspan="8" class="text-muted">Nenhum registro encontrado.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($dados as $linha): ?>
            <tr>
              <td><?= htmlspecialchars($linha->pesNome); ?></td>
              <td><?= $linha->pesTipo === 'F' ? 'Física' : 'Jurídica'; ?></td>
              <td><?= $linha->pesCliente; ?></td>
              <td><?= $linha->pesFornecedor; ?></td>
              <td><?= $linha->pesFunc; ?></td>
              <td><?= $linha->pesTransp; ?></td>
              <td><?= htmlspecialchars($linha->pesCidade); ?></td>
              <td>
                <div class="actions">
                  <a href="pessoaEdit.php?id=<?= urlencode($linha->pesNome); ?>" class="btn btn-sm btn-edit">Editar</a>
                  <a href="pessoaDelete.php?id=<?= urlencode($linha->pesNome); ?>" class="btn btn-sm btn-delete" onclick="return confirm('Confirma exclusão?')">Excluir</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php include_once("rodape.php"); ?>
