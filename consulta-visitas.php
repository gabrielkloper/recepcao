<?php
include("inc/validar-sessao.php");
include("inc/conn.php");
include("inc/header.php");

$data_inicio = $_GET["data_inicio"] ?? '';
$data_fim    = $_GET["data_fim"] ?? '';
$nome        = trim($_GET["nome"] ?? '');

$buscou = ($data_inicio !== '' && $data_fim !== '');
$res = null;

if ($buscou) {
    $inicio = strtotime($data_inicio . ' 00:00:00');
    $fim    = strtotime($data_fim . ' 23:59:59');

    $sql = "SELECT
                tabela_visitante.nome_visitante,
                tabela_visitante.nome_social,
                tabela_visitante.cpf,
                tabela_visitante.estrangeiro,
                tabela_visitante.documento,
                tabela_horario.data_entrada,
                tabela_horario.data_saida,
                tabela_horario.setor,
                tabela_horario.observacao
            FROM tabela_horario
            INNER JOIN tabela_visitante ON tabela_visitante.id = tabela_horario.id_visitante
            WHERE tabela_horario.data_entrada BETWEEN ? AND ?";

    $tipos = "ii";
    $params = [$inicio, $fim];

    if ($nome !== '') {
        $sql .= " AND tabela_visitante.nome_visitante LIKE ?";
        $tipos .= "s";
        $params[] = '%' . $nome . '%';
    }

    $sql .= " ORDER BY tabela_horario.data_entrada DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($tipos, ...$params);
    $stmt->execute();
    $res = $stmt->get_result();
}
?>

<body>
    <?php
    include("inc/nav-bars.php");
    ?>

    <div class="main-container">
        <div class="xs-pd-20-10 pd-ltr-20">
            <div class="title pb-20">
                <h2 class="h3 mb-0">Consultar Visitas</h2>
            </div>

            <div class="pd-20 card-box mb-20">
                <form method="GET" action="consulta-visitas.php" class="form-row align-items-end">
                    <div class="col-md-3 col-sm-12 form-group">
                        <label for="data_inicio">De</label>
                        <input type="date" name="data_inicio" id="data_inicio" class="form-control" value="<?= htmlspecialchars($data_inicio) ?>" required>
                    </div>
                    <div class="col-md-3 col-sm-12 form-group">
                        <label for="data_fim">Até</label>
                        <input type="date" name="data_fim" id="data_fim" class="form-control" value="<?= htmlspecialchars($data_fim) ?>" required>
                    </div>
                    <div class="col-md-4 col-sm-12 form-group">
                        <label for="nome">Nome do Visitante (opcional)</label>
                        <input type="text" name="nome" id="nome" class="form-control" placeholder="Deixe em branco para ver todas as visitas no período" value="<?= htmlspecialchars($nome) ?>">
                    </div>
                    <div class="col-md-2 col-sm-12 form-group">
                        <input type="submit" class="btn btn-primary btn-block" value="Buscar">
                    </div>
                </form>
            </div>

            <div class="pd-20 card-box mb-20">
                <?php if (!$buscou) { ?>
                    <p>Escolha um período (e, se quiser, um nome) para ver as visitas.</p>
                <?php } elseif ($res->num_rows == 0) { ?>
                    <h4>Nenhuma visita encontrada no período informado.</h4>
                <?php } else { ?>
                    <table class="data-table table nowrap">
                        <thead>
                            <tr>
                                <th scope="col">Nome</th>
                                <th scope="col">Nome Social</th>
                                <th scope="col">Documento</th>
                                <th scope="col">Dia</th>
                                <th class="datatable-nosort" scope="col">Entrada</th>
                                <th class="datatable-nosort" scope="col">Saída</th>
                                <th scope="col">Setor</th>
                                <th class="datatable-nosort" scope="col">Observação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $res->fetch_assoc()) { ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['nome_visitante']) ?></td>
                                    <td><?= $row['nome_social'] == '' ? '-' : htmlspecialchars($row['nome_social']) ?></td>
                                    <td>
                                        <?php
                                        $documento_exibido = $row['estrangeiro'] ? $row['documento'] : $row['cpf'];
                                        echo htmlspecialchars(substr($documento_exibido, 0, 3) . "*****" . substr($documento_exibido, -3));
                                        ?>
                                    </td>
                                    <td data-sort="<?= $row['data_entrada'] ?>">
                                        <span class='badge badge-pill' data-bgcolor='#e7ebf5' data-color='#265ed7'>
                                            <?= date('d/m/Y', $row['data_entrada']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class='badge badge-pill' data-bgcolor='#e7ebf5' data-color='#2E8B57'>
                                            <?= date('H:i:s', $row['data_entrada']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['data_saida'] == null) { ?>
                                            O cliente ainda está na biblioteca
                                        <?php } else { ?>
                                            <span class='badge badge-pill' data-bgcolor='#e7ebf5' data-color='#e95959'>
                                                <?= date('H:i:s', $row['data_saida']) ?>
                                            </span>
                                        <?php } ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['setor']) ?></td>
                                    <td><?= htmlspecialchars($row['observacao']) ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } ?>
            </div>

            <?php
            include("inc/footer.php");
            ?>
        </div>
    </div>
</body>

</html>
