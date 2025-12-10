<?php
require("conexao.php");
$id = $_POST["id"];
$nome = $_POST["nome"];
$ano = $_POST["ano"];
$idade = $_POST["idade"];
$sql = "UPDATE usuario
SET Nome = '$nome', ano = '$ano', idade = '$idade'
WHERE id = $id";
if(mysqli_query($conn, $sql)){
    echo "<script>alert('Registro atualizado com sucesso!');</script>";
} else {
    echo "Erro ao atualizar: " . mysqli_error($conn);
}
?>