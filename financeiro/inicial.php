<?php
require_once '../DAO/MovimentoDAO.php';
require_once '../DAO/UtilDAO.php';
require_once '../DAO/usuarioDAO.php';

UtilDAO::VerificarLogado();

$dao = new MovimentoDAO();

$total_entrada = $dao->TotalEntrada();
$total_saida = $dao->TotalSaida();
$movs = $dao->MostrarLancamento();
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
                        <h2>Pagina Inicial, este é o seu controle financeiro</h2>
                        <h5>Seja bem-vindo(a) <strong><?= UtilDAO::NomeLogado() ?></strong></h5>
                    </div>
                </div>
                <hr />

                <!-- CARDS DE TOTALIZADORES -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="panel panel-primary text-center no-border bg-color-green">
                            <div class="panel-body">
                                <i class="fa fa-bar-chart-o fa-5x"></i>
                                <h3> R$ <?= number_format($total_entrada[0]['total'] ?? 0, 2, ',', '.') ?></h3>
                            </div>
                            <div class="panel-footer back-footer-green">Total de Entrada</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="panel panel-primary text-center no-border bg-color-red">
                            <div class="panel-body">
                                <i class="fa fa-bar-chart-o fa-5x"></i>
                                <h3> R$ <?= number_format($total_saida[0]['total'] ?? 0, 2, ',', '.') ?></h3>
                            </div>
                            <div class="panel-footer back-footer-red">Total de Saída</div>
                        </div>
                    </div>
                </div>

                <hr />

                <!-- TABELA DE MOVIMENTOS -->
                <?php if (count($movs) > 0) { ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">Ultimos 10 lançamentos de Movimento</div>
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Data</th>
                                                    <th>Tipo</th>
                                                    <th>Categoria</th>
                                                    <th>Empresa</th>
                                                    <th>Conta</th>
                                                    <th>Valor</th>
                                                    <th>observação</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $total = 0;

                                                for ($i = 0; $i < count($movs); $i++) {

                                                    if ($movs[$i]['tipo_movimento'] == 1) {
                                                        $total = $total + $movs[$i]['valor_movimento'];
                                                    } else {
                                                        $total = $total - $movs[$i]['valor_movimento'];
                                                    }
                                                ?>
                                                    <tr>
                                                        <td><?= $movs[$i]['data_movimento'] ?></td>

                                                        <td>
                                                            <?= $movs[$i]['tipo_movimento'] == 1
                                                                ? '<strong style="color: #006400;">Entrada</strong>'
                                                                : '<strong style="color: #ff0000;">Saída</strong>' ?>
                                                        </td>

                                                        <td><?= $movs[$i]['nome_categoria'] ?></td>
                                                        <td><?= $movs[$i]['nome_empresa'] ?></td>

                                                        <td>
                                                            <?= $movs[$i]['banco_conta'] ?> |
                                                            N. Agen: <?= $movs[$i]['agencia_conta'] ?> |
                                                            N. Conta: <?= $movs[$i]['numero_banco'] ?>
                                                        </td>

                                                        <td>R$ <?= number_format($movs[$i]['valor_movimento'], 2, ',', '.') ?></td>

                                                        <td><?= $movs[$i]['obs_movimento'] ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>

                                        <div class="text-right">
                                            <h4 style="color: green;">
                                                <strong>SALDO ATUAL: R$<?= number_format($total, 2, ',', '.') ?></strong>
                                            </h4>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } else { ?>
                    <center>
                        <div class=" alert alert-info col-md-12">
                            Não existe nenhum movimento a ser exibido
                        </div>
                    </center>
                <?php } ?>
            </div>
        </div>
    </div>
</body>

</html>