<?php
ini_set('session.gc_maxlifetime', 3600);
session_start();

if (!isset($_SESSION['usuario'])) {
    echo "<script>alert('É necessário estar logado para acessar essa página')
    ;location.href='index.php'</script>";
    exit;
}

$tempo_limite_sessao = 1800; // 30 minutos de inatividade
if (isset($_SESSION['ultima_atividade']) && (time() - $_SESSION['ultima_atividade']) > $tempo_limite_sessao) {
    session_unset();
    session_destroy();
    echo "<script>alert('Sua sessão expirou por inatividade. Faça login novamente.')
    ;location.href='index.php'</script>";
    exit;
}

$_SESSION['ultima_atividade'] = time();
?>