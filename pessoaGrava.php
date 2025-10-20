<?php
include_once("cabec.php");
include_once("config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $cidade = $_POST['cidade'] ?? '';

    // Checkbox: se estiver marcado, recebe 1; senão, 0
    $cliente = isset($_POST['cliente']) ? 1 : 0;
    $fornecedor = isset($_POST['fornecedor']) ? 1 : 0;
    $func = isset($_POST['func']) ? 1 : 0;
    $transp = isset($_POST['transp']) ? 1 : 0;

    try {
        $conexao = db_connect();

        $sql = "INSERT INTO pessoa 
                  (pesNome, pesTipo, pesCliente, pesFornecedor, pesFunc, pesTransp, pesCidade)
                VALUES 
                  (:nome, :tipo, :cliente, :fornecedor, :func, :transp, :cidade)";

        $comando = $conexao->prepare($sql);
        $comando->bindParam(':nome', $nome);
        $comando->bindParam(':tipo', $tipo);
        $comando->bindParam(':cliente', $cliente);
        $comando->bindParam(':fornecedor', $fornecedor);
        $comando->bindParam(':func', $func);
        $comando->bindParam(':transp', $transp);
        $comando->bindParam(':cidade', $cidade);

        $comando->execute();

        echo "<script>
            alert('Cadastro realizado com sucesso!');
            window.location.href = 'pessoa.php';
        </script>";
    } catch (PDOException $e) {
        echo "<p>Erro ao gravar: " . $e->getMessage() . "</p>";
    }
} else {
    echo "Acesso inválido.";
}
?>
