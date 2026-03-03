<?php
require_once '../DAO/ContaDAO.php';
$dao = new ContaDAO();

$contas = $dao->ConsultarConta();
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
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <?php require_once 'msg.php' ?>
                        <h2>Consultar contas</h2>
                        <h5>Consulte todas as suas contas aqui </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <span>Aqui estão todos os resultados da Consulta realizada:</span>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th>Nome do Banco </th>
                                        <th>Num. Agência </th>
                                        <th>Num. Conta</th>
                                        <th>Saldo(R$)</th>
                                        <th>Ação</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($contas as $item) { ?>
                                        <tr class="odd gradeX">
                                            <td><?= $item['banco_conta'] ?></td>
                                            <td><?= $item['agencia_conta'] ?></td>
                                            <td><?= $item['numero_banco'] ?></td>
                                            <td>R$<?= $item['saldo_conta'] ?></td>
                                            <td>
                                                <a href="alterar_conta.php?cod=<?= $item['id_conta'] ?>" class="btn btn-warning btn-sm">Alterar</a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>

                                </tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
</body>

</html>