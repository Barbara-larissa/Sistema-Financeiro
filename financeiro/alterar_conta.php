<?php
require_once '../DAO/ContaDAO.php';
$dao = new ContaDAO();

if (isset($_GET['cod']) && is_numeric($_GET['cod'])) {

    $idConta = $_GET['cod'];
    $dados = $dao->DetalharConta($idConta);

    if (!$dados || count($dados) == 0) {
        header('location:consultar_conta.php');
        exit;
    }

} else if (isset($_POST['btnSalvar'])) {

    $idConta = $_POST['cod'];
    $banco   = trim($_POST['banco']);
    $numero  = trim($_POST['numero']);
    $agencia = trim($_POST['agencia']);
    $saldo   = trim($_POST['saldo']);

    if ($banco == '' || $numero == '' || $agencia == '') {
        header("location:alterar_conta.php?cod=$idConta&ret=campos");
        exit;
    }

    $ret = $dao->AlterarConta($idConta, $banco, $agencia, $numero, $saldo);

    header('location:consultar_conta.php?ret=' . $ret);
    exit;

} else if (isset($_POST['btnExcluir'])) {

    $idConta = $_POST['cod'];
    $ret = $dao->ExcluirConta($idConta);

    header('location:consultar_conta.php?ret=' . $ret);
    exit;

} else {
    header('location:consultar_conta.php');
    exit;
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php include_once '_head.php'; ?>

<body>
<div id="wrapper">
<?php
include_once '_topo.php';
include_once '_menu.php';
?>

<div id="page-wrapper">
<div id="page-inner">

<div class="row">
    <div class="col-md-12">
        <h2>Alterar conta</h2>
        <h5>Altere os dados da sua conta</h5>
    </div>
</div>

<hr />

<form method="POST" action="alterar_conta.php">
<input type="hidden" name="cod" value="<?= $dados[0]['id_conta'] ?>">

<div class="form-group">
    <label>Nome do banco*</label>
    <input class="form-control" name="banco" value="<?= $dados[0]['banco_conta'] ?>">
</div>

<div class="form-group">
    <label>Agência*</label>
    <input class="form-control" name="agencia" value="<?= $dados[0]['agencia_conta'] ?>">
</div>

<div class="form-group">
    <label>Número da conta*</label>
    <input class="form-control" name="numero" value="<?= $dados[0]['numero_banco'] ?>">
</div>

<div class="form-group">
    <label>Saldo</label>
    <input class="form-control" name="saldo" value="<?= $dados[0]['saldo_conta'] ?>">
</div>

<button type="submit" class="btn btn-success" name="btnSalvar">Salvar</button>

<button type="button" data-toggle="modal" data-target="#ModalExcluir" class="btn btn-danger">
    Excluir
</button>

<!-- MODAL -->
<div class="modal fade" id="ModalExcluir" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Confirmação de exclusão</h4>
            </div>

            <div class="modal-body">
                Deseja excluir a conta:<br>
                <b>
                    <?= $dados[0]['banco_conta'] ?> |
                    Agência: <?= $dados[0]['agencia_conta'] ?> |
                    Conta: <?= $dados[0]['numero_banco'] ?>
                </b>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="submit" name="btnExcluir" class="btn btn-danger">Sim, excluir</button>
            </div>

        </div>
    </div>
</div>

</form>

</div>
</div>
</div>

</body>
</html>
