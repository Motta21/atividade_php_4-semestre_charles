<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Produtos</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; }
        form {
            max-width: 400px; margin: 50px auto; padding: 20px;
            background: white; border-radius: 10px;
            box-shadow: 0px 3px 8px rgba(0,0,0,0.1);
        }
        input, button {
            width: 100%; padding: 10px; margin: 8px 0;
            border: 1px solid #ccc; border-radius: 6px;
        }
        button {
            background: #4CAF50; color: white; border: none;
            cursor: pointer; font-size: 16px;
        }
        button:hover { background: #45a049; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Cadastro de Produtos</h2>
    <form method="POST" action="cadastrar.php">
        <input type="text" name="produto" placeholder="Produto" required>
        <input type="text" name="data_validade" placeholder="Data de Validade" required>
        <input type="number" step="0.01" name="preco" placeholder="Preço" required>
        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>