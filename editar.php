<?php
require "db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { die("ID inválido."); }

$sql = "SELECT id, nome, email FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$usuario = $res->fetch_assoc();

$stmt->close();
$conn->close();

if (!$usuario) { die("Usuário não encontrado."); }
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Editar usuário</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #1a1a2e; /* Fundo roxo escuro */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #e0e0e0; /* Cor do texto padrão */
        }

        .container {
            background-color: #162447; /* Fundo do formulário azul escuro */
            padding: 2.5em;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
            width: 100%;
            max-width: 450px;
            display: flex;
            flex-direction: column;
            gap: 1.5em;
        }
        
        h2 {
            text-align: center;
            color: #e0e0e0;
            margin-top: 0;
            margin-bottom: 0.5em;
            font-size: 1.8em;
            letter-spacing: 1px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1em;
        }

        label {
            font-weight: 600;
            color: #a9a9a9;
            font-size: 0.95em;
        }

        input[type="text"],
        input[type="email"] {
            background-color: #2b3a58;
            color: #e0e0e0;
            padding: 1em;
            border: 2px solid #3c4b69;
            border-radius: 6px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: #e43a6d; /* Borda rosa ao focar */
        }

        .actions {
            display: flex;
            gap: 1em;
            justify-content: flex-end;
            margin-top: 1em;
        }
        
        button, .btn {
            padding: 1em;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1em;
            font-weight: bold;
            letter-spacing: 1px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            text-align: center;
            text-decoration: none;
        }

        button[type="submit"] {
            background-color: #e43a6d; /* Botão rosa vibrante */
            color: white;
            flex-grow: 1;
        }

        button[type="submit"]:hover {
            background-color: #c9325c;
            transform: translateY(-2px);
        }

        .btn-cancel {
            background-color: #2b3a58;
            color: #a9a9a9;
            flex-grow: 1;
        }

        .btn-cancel:hover {
            background-color: #3c4b69;
            transform: translateY(-2px);
            color: #fff;
        }
        
    </style>
</head>
<body>
    <div class="container">
        <h2>Editar usuário #<?= (int)$usuario['id'] ?></h2>
        <form method="post" action="salvar.php">
            <input type="hidden" name="id" value="<?= (int)$usuario['id'] ?>">

            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>

            <div class="actions">
                <button type="submit">Salvar</button>
                <a href="listar.php" class="btn btn-cancel">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>