<?php
// Conexão com o banco
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "banco_nataly";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}

// Inserir novo usuário
if (isset($_POST['adicionar'])) {
    $cpf = $_POST['cpf'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];

    $sql = "INSERT IGNORE INTO usuarios (cpf, nome, email, telefone) VALUES ('$cpf', '$nome', '$email', '$telefone')";
    mysqli_query($conn, $sql);
}

// Atualizar usuário
if (isset($_POST['editar'])) {
    $cpf = $_POST['cpf'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];

    $sql = "UPDATE usuarios SET nome='$nome', email='$email', telefone='$telefone' WHERE cpf='$cpf'";
    mysqli_query($conn, $sql);
}

// Excluir usuário
if (isset($_GET['excluir'])) {
    $cpf = $_GET['excluir'];
    mysqli_query($conn, "DELETE FROM usuarios WHERE cpf='$cpf'");
}

// Função para exibir tabela formatada
function exibir_tabela($conn) {
    $result = mysqli_query($conn, "SELECT * FROM usuarios");
    $html = "<table>
            <tr><th>CPF</th><th>Nome</th><th>Email</th><th>Telefone</th><th>Ações</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        $html .= "<tr>
                    <td>{$row['cpf']}</td>
                    <td>{$row['nome']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['telefone']}</td>
                    <td>
                        <a href='?editar={$row['cpf']}'>✏️ Editar</a> | 
                        <a href='?excluir={$row['cpf']}' onclick=\"return confirm('Tem certeza que deseja excluir?');\">🗑 Excluir</a>
                    </td>
                  </tr>";
    }
    return $html . "</table>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestão de Usuários</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Gestão de Usuários</h1>

    <?php
    // Formulário de edição ou adição
    if (isset($_GET['editar'])) {
        $cpf_edit = $_GET['editar'];
        $res = mysqli_query($conn, "SELECT * FROM usuarios WHERE cpf='$cpf_edit'");
        $usuario = mysqli_fetch_assoc($res);
        ?>
        <h3>Editar Usuário</h3>
        <form method="POST">
            <input type="hidden" name="cpf" value="<?= $usuario['cpf'] ?>">
            Nome: <input type="text" name="nome" value="<?= $usuario['nome'] ?>" required>
            Email: <input type="email" name="email" value="<?= $usuario['email'] ?>" required>
            Telefone: <input type="text" name="telefone" value="<?= $usuario['telefone'] ?>" required>
            <button type="submit" name="editar">Salvar Alterações</button>
        </form>
        <?php
    } else {
        ?>
        <h3>Adicionar Novo Usuário</h3>
        <form method="POST">
            CPF: <input type="text" name="cpf" maxlength="11" required>
            Nome: <input type="text" name="nome" required>
            Email: <input type="email" name="email" required>
            Telefone: <input type="text" name="telefone" required>
            <button type="submit" name="adicionar">Adicionar</button>
        </form>
        <?php
    }

    // Exibir tabela de usuários
    echo exibir_tabela($conn);

    mysqli_close($conn);
    ?>
</body>
</html>
