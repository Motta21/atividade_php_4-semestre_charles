<?php
// Inclui a conexão (ajuste o caminho dependendo da pasta real)
include('db.conexão.php'); 

if (isset($_POST['produto'], $_POST['data_validade'], $_POST['preco'])) {
    $produto = $_POST['produto'];
    $data_validade = $_POST['data_validade'];
    $preco = $_POST['preco'];

    $sql = "INSERT INTO produtos (produto, data_validade, preco) 
            VALUES ('$produto', '$data_validade', '$preco')";

    if (mysqli_query($con, $sql)) {
        echo "<script> alert('Produto cadastrado com sucesso!');
        window.location.href='menu.php'; </script>";

    } else {
        echo "Erro: " . mysqli_error($con);
    }

    mysqli_close($con);
} else {
    echo "Formulário não enviado corretamente.";
}
?>
