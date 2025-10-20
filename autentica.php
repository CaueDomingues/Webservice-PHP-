<?php
$data = $_REQUEST;
extract($data);

include_once("config.php");

$conexao = db_connect();

// Corrigido: nome da tabela agora é "usuarios"
$sql = "SELECT id, email 
        FROM usuarios
        WHERE email = :email
          AND senha = MD5(:senha)";

$comando = $conexao->prepare($sql);
$comando->bindParam(':email', $email);
$comando->bindParam(':senha', $senha);
$comando->execute();

if ($comando->rowCount() == 1) {
    $dados = $comando->fetch(PDO::FETCH_OBJ);

    session_start();
    $_SESSION['logged_in'] = true;
    $_SESSION['usuCodigo'] = $dados->id;
    $_SESSION['usuNome']   = $dados->email;
    $_SESSION['TEMPO'] = time();
    
    header('location: index.php');
    exit;
} else {
    header('location: login_erro.php');
    exit;
}
?>
