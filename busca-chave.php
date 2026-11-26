<?php
include("./inc/conn.php");
include("./inc/validar-sessao.php");

$nomechave = $_POST["nomechave"];
$stmt_busca_chave = $conn->prepare("SELECT * FROM tabela_chave WHERE status=0 and chave=?");
$stmt_busca_chave->bind_param("s", $nomechave);
$stmt_busca_chave->execute();
$res_busca_chave = $stmt_busca_chave->get_result();

if ($res_busca_chave->num_rows>0) {
    echo "ok";
}

$stmt_busca_chave->close();

//$row_busca_chave = $res_busca_chave ->fetch_object();
?>
