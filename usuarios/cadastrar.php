<?php
session_start();
require_once '../config/conexao.php';
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); // Criptografa
    $telefone = $_POST['telefone'];

    // LÓGICA DO ADMIN: Se o email for admin@torque.com, cria como funcionário
    $tipo_usuario = ($email === 'admin@torque.com') ? 'funcionario' : 'cliente';

    // Verifica se o email já existe
    $check = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $mensagem = "<div class='erro'>Este e-mail já está cadastrado.</div>";
    } else {
        // Insere já com o tipo definido
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha, telefone, tipo_usuario) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nome, $email, $senha, $telefone, $tipo_usuario);

        if ($stmt->execute()) {
            $_SESSION['mensagem_sucesso'] = "Usuário cadastrado com sucesso! Faça seu login.";
            header("Location: login.php");
            exit;
        } else {
            $mensagem = "<div class='erro'>Erro ao cadastrar: " . $stmt->error . "</div>";
        }
        $stmt->close();
    }
}
include_once '../includes/header.php';
?>

<div style="display: flex; flex-direction: column; align-items: center; width: 100%;">
    <h2 style="width: 100%; max-width: 500px;">Criar Conta</h2>
    <div style="width: 100%; max-width: 500px; margin-bottom: 20px; text-align: center;">
        <?php echo $mensagem; ?>
    </div>

    <form action="cadastrar.php" method="POST" style="display: flex; flex-direction: column; width: 100%; max-width: 500px; gap: 15px; margin: 0 auto;">
        <label>Nome Completo:</label>
        <input type="text" name="nome" required>
        
        <label>E-mail:</label>
        <input type="email" name="email" required>
        
        <label>Senha:</label>
        <input type="password" name="senha" required>
        
        <label>Telefone:</label>
        <input type="text" name="telefone" required>
        
        <button type="submit" style="margin-top: 10px;">Cadastrar</button>
    </form>
</div>

<?php include_once '../includes/footer.php'; ?>