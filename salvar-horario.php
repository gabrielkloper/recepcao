<?php
include("inc/validar-sessao.php");
include("inc/conn.php");

$id = (int) $_REQUEST["id"];

$sql_listar_id_visitante = "SELECT * FROM tabela_visitante WHERE id=" . $id;
$res = $conn->query($sql_listar_id_visitante);
$row = $res->fetch_object();


switch ($_REQUEST["acao"]) {
    case 'entrada':

        $idCliente    = $id;
        $data_entrada = time();
        $setor        = $_REQUEST["setor"];
        $observacao        = $_REQUEST["observacao"];
        $totalchaves  = explode(',', substr($_REQUEST["totalchaves"], 0, -1));
        // $chaves       = serialize($_REQUEST["chave"]);


        $sql_status_cliente = "SELECT stats FROM tabela_horario WHERE stats=1 and id_visitante=" . $id . " ORDER BY id DESC LIMIT 1";
        $res_status_cliente = $conn->query($sql_status_cliente);

        if ($res_status_cliente->num_rows >0) {
            $ultima_acao = 1;
        } else {
            $ultima_acao = 0;
        }




        if ($ultima_acao == 0) {
            $idUsuario = $_SESSION['id'];

            $stmt_entrada = $conn->prepare("INSERT INTO tabela_horario (id_usuario, id_visitante, data_entrada, setor, observacao, stats) VALUES (?, ?, ?, ?, ?, 1)");
            $stmt_entrada->bind_param("iiiss", $idUsuario, $idCliente, $data_entrada, $setor, $observacao);
            $res_entrada = $stmt_entrada->execute();

            $id_entrada = $stmt_entrada->insert_id;
            $stmt_entrada->close();

            if ($totalchaves != '') {

                $stmt_entrada_chave = $conn->prepare("INSERT INTO entrada_chave (id_entrada, id_chave, data_entrada) VALUES (?, ?, ?)");
                $stmt_update_chave = $conn->prepare("UPDATE tabela_chave SET visitante = ?, status = 1 WHERE chave = ?");

                foreach ($totalchaves as $key => $value) {
                    $stmt_entrada_chave->bind_param("sss", $id_entrada, $value, $data_entrada);
                    $stmt_entrada_chave->execute();

                    $stmt_update_chave->bind_param("ss", $idCliente, $value);
                    $stmt_update_chave->execute();
                }

                $stmt_entrada_chave->close();
                $stmt_update_chave->close();
            }
        } else {
            echo "<script>alert('Erro: Ultima ação registrada foi entrada')
            ;location.href='buscar-visitante.php'</script>";
        }

        if ($res_entrada === true) {

            echo "<script>alert('Entrada autorizada!');location.href='buscar-visitante.php'</script>";


        }
        break;



    case 'saida':


        $idCliente = $id;
        $data_saida = time();

        $sql_status = "SELECT stats FROM tabela_horario WHERE id_visitante=" . $id . " ORDER BY id DESC LIMIT 1";
        $res = $conn->query($sql_status);
        $row = $res->fetch_assoc();
        $ultima_acao = $row["stats"];


        if ($ultima_acao == 1) {
            $stmt_saida = $conn->prepare("UPDATE tabela_horario SET data_saida = ?, chaves = '', stats = 0 WHERE id_visitante = ? AND stats = 1");
            $stmt_saida->bind_param("ii", $data_saida, $id);
            $res = $stmt_saida->execute();
            $stmt_saida->close();
        } else {
            echo "<script>alert('Erro: Ultima ação registrada foi saída')
            ;location.href='buscar-visitante.php'</script>";
        }
        if ($res === true) {

            echo "<script>alert('Saída autorizada!');location.href='menu.php';</script>";
        }

        break;

}
