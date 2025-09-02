<?php
include('db.conexão.php');

// Consulta todos os produtos
$sql = "SELECT * FROM produtos";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Produtos</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; }
        table {
            width: 90%; margin: 30px auto;
            border-collapse: collapse; background: white;
            box-shadow: 0px 3px 8px rgba(0,0,0,0.1);
        }
        th, td { padding: 12px; text-align: center; border-bottom: 1px solid #ddd; }
        th { background: #4CAF50; color: white; }
        tr:hover { background: #f1f1f1; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Lista de Produtos</h2>
    <table>
        <tr>
            <th>Código</th>
            <th>Produto</th>
            <th>Data de Validade</th>
            <th>Preço</th>
        </tr>
       <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['codigo']; ?></td>
            <td><?php echo $row['produto']; ?></td>
            <td><?php echo $row['data_validade']; ?></td>
            <td><?php echo $row['preco']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>