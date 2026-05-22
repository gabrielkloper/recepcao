<?php
$year = isset($_GET['id']) ? $_GET['id'] : date('Y');

$months = array(
    "janeiro" => 31, "fevereiro" => 28, "março" => 31, "abril" => 30,
    "maio" => 31, "junho" => 30, "julho" => 31, "agosto" => 31,
    "setembro" => 30, "outubro" => 31, "novembro" => 30, "dezembro" => 31
);

$timestamp = strtotime($year . "-01-01");
$rowCountAnual = 0;
$rowCountVisitasAnual = 0;
?>

<table class="relatorio table table-hover table-bordered" data-ordering="false">
    <thead class="thead-dark">
        <tr>
            <th class="data">Meses</th>
            <th>Nº de Registros</th>
            <th>Nº de Visitas</th>
            <?php if ($_SESSION['perfil'] == 1) { ?>
                <!-- <th class="datatable-nosort">Editar</th> -->
            <?php } ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($months as $month => $days) {
            $start = $timestamp;
            $end = strtotime("+ $days days", $timestamp);
            $rowcount1 = getCount($conn, "tabela_visitante", "data_cadastro >= '$start' AND data_cadastro < '$end'");
            $rowcount2 = getCount($conn, "tabela_horario", "data_saida >= '$start' AND data_saida < '$end'");
        ?>
        <tr class="table-primary">
            <td><?php echo ucfirst($month); ?></td>
            <td><?php echo $rowcount1; ?></td>
            <td><?php echo $rowcount2; ?></td>
        </tr>
        <?php
            $timestamp = $end;
            $rowCountAnual += $rowcount1;
            $rowCountVisitasAnual += $rowcount2;
        } ?>
        <tr class="table-primary">
            <td><b>Total</b></td>
            <td><?php echo $rowCountAnual; ?></td>
            <td><?php echo $rowCountVisitasAnual; ?></td>
        </tr>
    </tbody>
</table>