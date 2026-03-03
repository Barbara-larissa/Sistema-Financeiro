<?php
require_once '../DAO/contaDAO.php';

if (isset($_POST['btnGravar'])) {

    $banco   = trim($_POST['banco']);
    $agencia = trim($_POST['agencia']);
    $numero  = trim($_POST['numero']);
    $saldo   = trim($_POST['saldo']);

    $objdao = new ContaDAO();
    $ret = $objdao->CadastrarConta($banco, $agencia, $numero, $saldo);
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<?php
include_once '_head.php';
?>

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

                        <?php require_once 'msg.php' ?>

                        <h2>Nova conta</h2>
                        <h5>Aqui você poderá cadastrar todas as suas contas.</h5>

                    </div>
                </div>

                <hr />

                <form action="nova_conta.php" method="POST">

                    <div class="form-group">
                        <label>Nome do banco *</label>
                        <input type="text" class="form-control" placeholder="Digite o nome do banco" name="banco" required>
                    </div>

                    <div class="form-group">
                        <label>Agência *</label>
                        <input type="text" class="form-control" placeholder="Digite a agência" name="agencia" required>
                    </div>

                    <div class="form-group">
                        <label>Número da conta *</label>
                        <input type="text" class="form-control" placeholder="Digite o número da conta" name="numero" required>
                    </div>

                    <div class="form-group">
                        <label>Saldo *</label>
                        <input type="text" class="form-control" placeholder="Digite o saldo inicial" name="saldo" required>
                    </div>


                    <button type="submit" class="btn btn-success" name="btnGravar" onclick="return ValidarConta();" >Gravar</button>

                </form>

            </div>
        </div>

    </div>

</body>

</html>
