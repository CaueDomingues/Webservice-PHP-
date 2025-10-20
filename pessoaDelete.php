<?php
include_once("cabec.php");
include_once("config.php");

if (!isset($_GET['id'])) {
  echo "ID não fornecido.";
  exit;
}

$id = $_GET['id'];

try {
  $conexao = db_connect();

  $sql = "DELETE FROM pessoa WHERE pesNome = :id";
  $comando = $conexao->prepare($sql);
  $comando->bindParam(':id', $id);
  $comando->execute();

  echo "<script>
    alert('Pessoa excluída com sucesso!');
    window.location.href = 'pessoa.php';
  </script>";

} catch (PDOException $e) {
  echo "<p>Erro ao excluir: " . $e->getMessage() . "</p>";
}
?>