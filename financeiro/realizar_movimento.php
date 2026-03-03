<?php

require_once '../DAO/movimentoDAO.php';
require_once '../DAO/categoriaDAO.php';
require_once '../DAO/EmpresaDAO.php';
require_once '../DAO/ContaDAO.php';

$dao_cat = new CategoriaDAO();
$dao_emp = new EmpresaDAO();
$dao_con = new ContaDAO();

if (isset($_POST['btnGravar'])) {

    $tipo = $_POST['tipo'];
    $data = $_POST['data'];
    $valor = $_POST['valor'];
    $categoria = $_POST['categoria'];
    $empresa = $_POST['empresa'];
    $conta = $_POST['conta'];
    $obs = $_POST['obs'];

    $objdao = new MovimentoDAO();
    $ret = $objdao->RealizarMovimento($tipo, $data, $valor, $obs, $categoria, $empresa, $conta);
}

$categoria = $dao_cat->ConsultarCategoria();
$empresa = $dao_emp->ConsultarEmpresa();
$conta = $dao_con->ConsultarConta();

?>
<!DOCTYPE html>
<html lang="pt-br">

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
                        <?php include_once 'msg.php'; ?>
                        <h2>Realizar movimento</h2>
                        <h5>Aqui você poderá realizar seus movimentos de entrada e saída</h5>
                    </div>
                </div>

                <hr />

                <form action="realizar_movimento.php" method="POST">

                    <div class="col-md-6">

                        <div class="form-group">
                            <label>Tipo do movimento*</label>
                            <select class="form-control" name="tipo">
                                <option value="">Selecione</option>
                                <option value="1">Entrada</option>
                                <option value="2">Saída</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Data*</label>
                            <input type="date" class="form-control" name="data">
                        </div>

                        <div class="form-group">
                            <label>Valor*</label>
                            <input type="text" class="form-control" name="valor">
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group">
                            <label>Categoria*</label>
                            <select class="form-control" name="categoria">
                                <option value="">Selecione</option>
                                <?php foreach ($categoria as $item) { ?>
                                    <option value="<?= $item['id_categoria'] ?>">
                                        <?= $item['nome_categoria'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Empresa*</label>
                            <select class="form-control" name="empresa">
                                <option value="">Selecione</option>
                                <?php foreach ($empresa as $item) { ?>
                                    <option value="<?= $item['id_empresa'] ?>">
                                        <?= $item['nome_empresa'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Conta *</label>
                            <select class="form-control" name="conta">
                                <option value="">Selecione</option>

                                <?php foreach ($conta as $item) { ?>
                                    <option value="<?= $item['id_conta'] ?>">
                                        <?=
                                        $item['banco_conta'] .
                                            ' - Agência: ' . $item['agencia_conta'] .
                                            ' / Conta: ' . $item['numero_banco'] .
                                            ' / Saldo: R$ ' . number_format($item['saldo_conta'], 2, ',', '.')
                                        ?>
                                    </option>

                                <?php } ?>

                            </select>
                        </div>


                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Observação (opcional)</label>
                            <textarea class="form-control" rows="3" name="obs"></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success" name="btnGravar">
                        Finalizar movimento
                    </button>

                </form>

            </div>
        </div>
    </div>
</body>

</html>