<?php
session_start();
require_once '../config/conexao.php';
$mensagem = "";

// Mensagem de sucesso vinda do cadastro
if (isset($_SESSION['mensagem_sucesso'])) {
    $mensagem = "<div class='sucesso'>" . $_SESSION['mensagem_sucesso'] . "</div>";
    unset($_SESSION['mensagem_sucesso']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $conn->prepare("SELECT id, nome, senha, tipo_usuario FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();
        
        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];

            if ($_SESSION['tipo_usuario'] == 'funcionario') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../dashboard.php");
            }
            exit;
        } else {
            $mensagem = "<div class='erro'>Senha incorreta.</div>";
        }
    } else {
        $mensagem = "<div class='erro'>E-mail não encontrado.</div>";
    }
    $stmt->close();
}
include_once '../includes/header.php';
?>

<div style="display: flex; flex-direction: column; align-items: center; width: 100%;">
    <h2 style="width: 100%; max-width: 500px;">Login no Torque+</h2>
    <div style="width: 100%; max-width: 500px; margin-bottom: 20px; text-align: center;">
        <?php echo $mensagem; ?>
    </div>

    <form action="login.php" method="POST" style="display: flex; flex-direction: column; width: 100%; max-width: 500px; gap: 15px; margin: 0 auto;">
        <label>E-mail:</label>
        <input type="email" name="email" required>
        
        <label>Senha:</label>
        <input type="password" name="senha" required>
        
        <button type="submit" style="margin-top: 10px;">Entrar</button>
    </form>

    <p style="margin-top: 20px;">Ainda não tem conta? <a href="cadastrar.php">Cadastre-se aqui</a></p>
</div>

<?php include_once '../includes/footer.php'; ?>