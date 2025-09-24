<?php
require "db.php";

$sql = "SELECT id, nome, email FROM usuarios ORDER BY id DESC";
$result = $conn->query($sql);

$usuarios = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $usuarios[] = $row;
    }
    $result->free();
}

$conn->close();
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Lista de usuários</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #1a1a2e; /* Fundo roxo escuro */
            color: #e0e0e0;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background-color: #162447; /* Fundo do formulário azul escuro */
            padding: 2.5em;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
            max-width: 900px;
            width: 100%;
        }

        h2 {
            text-align: center;
            color: #e0e0e0;
            margin-top: 0;
            margin-bottom: 0.5em;
            font-size: 1.8em;
            letter-spacing: 1px;
        }

        p {
            text-align: center;
            margin: 1.5em 0;
            font-size: 0.9em;
        }

        a {
            color: #e43a6d; /* Cor rosa vibrante para links */
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #fff;
            text-decoration: underline;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5em;
            background-color: #162447;
            color: #e0e0e0;
        }

        th, td {
            padding: 1em;
            text-align: left;
            border-bottom: 1px solid #2b3a58; /* Linhas divisórias mais escuras */
        }

        th {
            background-color: #1a2a4b;
            font-weight: 600;
            color: #a9a9a9;
        }

        tr:hover {
            background-color: #2b3a58;
        }

        .actions a {
            margin: 0 0.5em;
        }

        .actions .edit-link {
            color: #7b94ff; /* Um azul suave para "Editar" */
        }

        .actions .edit-link:hover {
            color: #fff;
        }

        .actions .delete-link {
            color: #e43a6d; /* O rosa vibrante para "Excluir" */
        }
        
        .actions .delete-link:hover {
            color: #fff;
        }

    </style>
</head>
<body>
    <div class="container">
        <h2>Usuários cadastrados</h2>
        <p><a href="form.html">Cadastrar novo</a></p>

        <?php if (empty($usuarios)): ?>
            <p>Ninguém cadastrado ainda.</p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th class="actions">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): ?>
                            <tr>
                                <td><?= (int)$u['id'] ?></td>
                                <td><?= htmlspecialchars($u['nome']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td class="actions">
                                    <a href="editar.php?id=<?= (int)$u['id'] ?>" class="edit-link">Editar</a> | 
                                    <a href="excluir.php?id=<?= (int)$u['id'] ?>" class="delete-link"
                                       onclick="return confirm('Tem certeza que deseja excluir este usuário?');">
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>