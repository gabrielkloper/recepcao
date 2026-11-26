<?php
include("./inc/conn.php");
include("./inc/validar-sessao.php");

switch ($_REQUEST["acao"]) {
    case 'chaves':

        //$visitante    = $_POST["id"];
        $data_saida = time();
        $res_baixar_chave = null;

        if (isset($_POST["chaves"])) {
            $totalchaves  = $_POST["chaves"];
            // $chaves       = serialize($_REQUEST["chave"]);


            $sql_status_chave = "SELECT * FROM tabela_chave WHERE status=1";
            $res_status_chave = $conn->query($sql_status_chave);
            $row_status_chave = $res_status_chave->fetch_assoc();
            //$ultima_acao = $row_status_cliente["stats"];

            if ($totalchaves != '') {

                $placeholders = implode(',', array_fill(0, count($totalchaves), '?'));
                $types = str_repeat('s', count($totalchaves));

                $stmt_busca_visitantes = $conn->prepare("SELECT chave, visitante FROM tabela_chave WHERE chave IN ($placeholders) AND status = 1");
                $stmt_busca_visitantes->bind_param($types, ...$totalchaves);
                $stmt_busca_visitantes->execute();
                $res_visitantes = $stmt_busca_visitantes->get_result();

                $visitantes = [];
                if ($res_visitantes && $res_visitantes->num_rows > 0) {
                    while ($row = $res_visitantes->fetch_assoc()) {
                        $visitantes[$row['chave']] = $row['visitante'];
                    }
                }
                $stmt_busca_visitantes->close();

                $stmt_saida = $conn->prepare("UPDATE tabela_horario SET data_saida = ?, chaves = '', stats = 0 WHERE id_visitante = ? AND stats = 1");
                $stmt_saida_chave = $conn->prepare("UPDATE entrada_chave SET status = 0, data_saida = ? WHERE id_chave = ?");
                $stmt_baixar_chave = $conn->prepare("UPDATE tabela_chave SET status = 0, visitante = '' WHERE chave = ? AND status = 1");

                foreach ($totalchaves as $key => $value) {
                    if (isset($visitantes[$value])) {
                        $id_visitante = $visitantes[$value];

                        $stmt_saida->bind_param("ss", $data_saida, $id_visitante);
                        $res = $stmt_saida->execute();

                        $stmt_saida_chave->bind_param("ss", $data_saida, $value);
                        $stmt_saida_chave->execute();

                        $stmt_baixar_chave->bind_param("s", $value);
                        $res_baixar_chave = $stmt_baixar_chave->execute();
                    }
                }

                $stmt_saida->close();
                $stmt_saida_chave->close();
                $stmt_baixar_chave->close();
            }

            if ($res_baixar_chave === true) {

                echo "<script>alert('Chaves liberadas!')
        ;location.href='menu.php';</script>";
            } else {
                echo "<script>alert('Erro: Tente novamente!')
        ;location.href='menu.php';</script>";
            }
        } else {
            echo "<script>alert('Escolha pelo menos uma chave!')
    ;location.href='menu.php';</script>";
        }


        break;
}
