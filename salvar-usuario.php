<?php
include("inc/conn.php");
include("inc/validar-sessao.php");


function limpar_dados($valor)
{
    $valor = trim($valor);
    $valor = str_replace(array('.', '(', ')', '-', '/', " "), "", $valor);
    return $valor;
}



switch ($_REQUEST["acao"]) {
    case 'cadastrar':
        if ($_SESSION['perfil'] != 1) {
            echo "<script>alert('Sem permissão');location.href='menu.php'</script>";
            exit;
        }
        $nome = $conn->real_escape_string($_POST["nome"]);
        $cpf = $conn->real_escape_string($_POST["cpf"]);
        $usuario = $conn->real_escape_string($_POST["usuario"]);
        $senha = md5(htmlentities($_POST["senha"]));

        $sql = "INSERT INTO login_usuario (nome_completo, cpf, usuario, senha, perfil) VALUES ('{$nome}','{$cpf}','{$usuario}','{$senha}', 2)";
        try {
            $res = $conn->query($sql);
            } catch (Exception $e){
                if($e->getCode() ==1062){ 
                    echo "<script>alert('Nome de usuário ou CPF já cadastrado! Tente novamente');location.href='cadastro.php';</script>";
            }
        }
        if ($res === true) {

            echo "<script>alert('Cadastro realizado com sucesso!')
            ;location.href='menu.php';</script>";
        } else {

            echo "<script>alert('Não foi possível realizar o seu cadastro');location.href='menu.php';</script>";
        }
        break;

    case 'cadastrar_visitante':
        $nome_visitante = $_POST["nome-visitante"];
        $nome_social = $_POST["nome-social"];
        $rg = $_POST["rg"];
        $telefone = limpar_dados($_POST["telefone"]);
        $email = $_POST["email"];
        $cep = $_POST["cep"];
        $rua = $_POST["rua"];
        $cidade = $_POST["cidade"];
        $bairro = $_POST["bairro"];
        $numero = $_POST["numero"];
        $uf = $_POST["uf"];
        $sexo = $_POST["sexo"];
        $data_nascimento = $_POST["nascimento"];
        $nome_responsavel = $_POST["nome-responsavel"];
        $cpf_responsavel = limpar_dados($_POST["cpf-responsavel"]);
        $nome_responsavel2 = $_POST["nome-responsavel2"];
        $cpf_responsavel2 = limpar_dados($_POST["cpf-responsavel2"]);
        $foto = $_POST["txtfoto"];
        $data_cadastro = time();

        $estrangeiro = isset($_POST["estrangeiro"]) ? 1 : 0;
        if ($estrangeiro) {
            $cpf = null;
            $documento = trim($_POST["documento"]);
        } else {
            $cpf = limpar_dados($_POST["cpf"]);
            $documento = null;
        }

        $sql = "INSERT INTO tabela_visitante (nome_visitante, nome_social, cpf, estrangeiro, documento, rg, email, telefone, sexo, data_nascimento, cep, rua, cidade, bairro, numero, uf, nome_responsavel, cpf_responsavel, nome_responsavel2, cpf_responsavel2, data_cadastro, foto)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

        $stmt = $conn->prepare($sql);
        $tipos_visitante = "sss" . "i" . str_repeat("s", 18);
        $stmt->bind_param(
            $tipos_visitante,
            $nome_visitante,
            $nome_social,
            $cpf,
            $estrangeiro,
            $documento,
            $rg,
            $email,
            $telefone,
            $sexo,
            $data_nascimento,
            $cep,
            $rua,
            $cidade,
            $bairro,
            $numero,
            $uf,
            $nome_responsavel,
            $cpf_responsavel,
            $nome_responsavel2,
            $cpf_responsavel2,
            $data_cadastro,
            $foto
        );
        try {
            $res = $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                echo "<script>alert('Pessoa já cadastrada! Não foi possível realizar o seu cadastro');location.href='menu.php';</script>";
                exit;
            }
            throw $e;
        }

        if ($res) {

            echo "<script>alert('Cadastro realizado com sucesso!');location.href='menu.php';</script>";
        } else {

            echo "<script>alert('Não foi possível realizar o seu cadastro');location.href='menu.php';</script>";
        }
        break;


    case 'alterar-senha':


        $usuario = $_SESSION["usuario"];

        $nova_senha = md5(htmlentities($_POST["alterar-senha"]));

        $sql_nova_senha = "UPDATE login_usuario SET
                        senha ='{$nova_senha}'
                    WHERE usuario='{$usuario}'";

        $res = $conn->query($sql_nova_senha);
        // die($sql_nova_senha);

        if ($res === true) {

            echo "<script>alert('Editado com sucesso!');location.href='menu.php';</script>";
        } else {

            echo "<script>alert('Não foi possível realizar o edição.');</script>";
        }

        break;


    case '2':

        if ($_SESSION['perfil'] != 1) {
            echo "<script>alert('Sem permissão');location.href='menu.php'</script>";
            exit;
        }

        $id = (int) $_GET["id"];
        $sql_excluir = "UPDATE login_usuario SET perfil = 0 WHERE id=" . $id;

        $res = $conn->query($sql_excluir);
        // $sql = "DELETE FROM tabela_visitante WHERE id=" . $_POST["id"];

        // $res = $conn->query($sql);

        if ($res === true) {
            echo "<script>alert('Cliente excluido com sucesso!');location.href='buscar-usuario.php';</script>";
            
        } else {
            echo "<script>alert('Não foi possível realizar a exclusão!');location.href='menu.php';</script>";
        }
        break;
}

?>