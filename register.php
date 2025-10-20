<?php
// register.php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recebe e limpa
    $nome = isset($_POST['nome']) ? limpa_texto($_POST['nome']) : '';
    $sobrenome = isset($_POST['sobrenome']) ? limpa_texto($_POST['sobrenome']) : '';
    $cpf = isset($_POST['cpf']) ? formata_cpf($_POST['cpf']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $telefone = isset($_POST['telefone']) ? limpa_texto($_POST['telefone']) : '';
    $senha = isset($_POST['senha']) ? $_POST['senha'] : '';
    $senha2 = isset($_POST['senha2']) ? $_POST['senha2'] : '';
    $endereco = isset($_POST['endereco']) ? limpa_texto($_POST['endereco']) : '';
    $cidade = isset($_POST['cidade']) ? limpa_texto($_POST['cidade']) : '';
    $estado = isset($_POST['estado']) ? limpa_texto($_POST['estado']) : '';
    $cep = isset($_POST['cep']) ? limpa_texto($_POST['cep']) : '';

    // Validações
    if (empty($nome)) $errors[] = "Nome é obrigatório.";
    if (empty($cpf) || !cpf_valido($cpf)) $errors[] = "CPF inválido.";
    if (!$email || !valida_email($email)) $errors[] = "E-mail inválido.";
    if (empty($senha) || strlen($senha) < 6) $errors[] = "Senha deve ter ao menos 6 caracteres.";
    if ($senha !== $senha2) $errors[] = "As senhas não coincidem.";

    // Verifica duplicados (email / cpf)
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM pessoas WHERE email = :email OR cpf = :cpf LIMIT 1");
        $stmt->execute([':email' => $email, ':cpf' => $cpf]);
        $exists = $stmt->fetch();
        if ($exists) {
            $errors[] = "Já existe um usuário com esse e-mail ou CPF.";
        }
    }

    if (empty($errors)) {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO pessoas 
            (nome, sobrenome, cpf, email, telefone, senha_hash, endereco, cidade, estado, cep)
            VALUES (:nome, :sobrenome, :cpf, :email, :telefone, :senha_hash, :endereco, :cidade, :estado, :cep)";

        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([
                ':nome' => $nome,
                ':sobrenome' => $sobrenome,
                ':cpf' => $cpf,
                ':email' => $email,
                ':telefone' => $telefone,
                ':senha_hash' => $senha_hash,
                ':endereco' => $endereco,
                ':cidade' => $cidade,
                ':estado' => $estado,
                ':cep' => $cep
            ]);
            $success = true;
        } catch (PDOException $e) {
            $errors[] = "Erro ao salvar no banco: " . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Cadastro de Pessoa</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    /* Estilinho simples para deixar apresentável */
    body { font-family: Arial, sans-serif; padding: 20px; max-width: 800px; margin: auto; }
    label { display:block; margin-top:10px; }
    input[type="text"], input[type="email"], input[type="password"] { width:100%; padding:8px; box-sizing:border-box; }
    .row { display:flex; gap:10px; }
    .row > div { flex:1; }
    .errors { background:#ffe5e5; padding:10px; border:1px solid #ffcccc; margin-bottom:10px; }
    .success { background:#e6ffe6; padding:10px; border:1px solid #ccffcc; margin-bottom:10px; }
    button { margin-top:10px; padding:10px 20px; }
  </style>
</head>
<body>
  <h1>Cadastro de Pessoa</h1>

  <?php if ($success): ?>
    <div class="success">Cadastro realizado com sucesso.</div>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div class="errors">
      <ul>
        <?php foreach ($errors as $err): ?>
          <li><?= htmlspecialchars($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="">
    <label>Nome
      <input type="text" name="nome" required value="<?= isset($nome) ? htmlspecialchars($nome) : '' ?>">
    </label>

    <label>Sobrenome
      <input type="text" name="sobrenome" value="<?= isset($sobrenome) ? htmlspecialchars($sobrenome) : '' ?>">
    </label>

    <div class="row">
      <div>
        <label>CPF
          <input type="text" name="cpf" required placeholder="000.000.000-00" value="<?= isset($cpf) ? htmlspecialchars($cpf) : '' ?>">
        </label>
      </div>
      <div>
        <label>E-mail
          <input type="email" name="email" required value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
        </label>
      </div>
    </div>

    <label>Telefone
      <input type="text" name="telefone" value="<?= isset($telefone) ? htmlspecialchars($telefone) : '' ?>">
    </label>

    <label>Senha
      <input type="password" name="senha" required>
    </label>

    <label>Repita a senha
      <input type="password" name="senha2" required>
    </label>

    <label>Endereço
      <input type="text" name="endereco" value="<?= isset($endereco) ? htmlspecialchars($endereco) : '' ?>">
    </label>

    <div class="row">
      <div>
        <label>Cidade
          <input type="text" name="cidade" value="<?= isset($cidade) ? htmlspecialchars($cidade) : '' ?>">
        </label>
      </div>
      <div>
        <label>Estado
          <input type="text" name="estado" value="<?= isset($estado) ? htmlspecialchars($estado) : '' ?>">
        </label>
      </div>
      <div style="flex:0 0 140px;">
        <label>CEP
          <input type="text" name="cep" value="<?= isset($cep) ? htmlspecialchars($cep) : '' ?>">
        </label>
      </div>
    </div>

    <button type="submit">Cadastrar</button>
  </form>
</body>
</html>
