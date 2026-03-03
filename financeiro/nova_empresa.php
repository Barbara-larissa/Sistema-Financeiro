<?php 
 require_once '../DAO/empresaDAO.php';

if(isset($_POST['btnGravar'])){
    $nome =$_POST['nome'];
    $telefone = $_POST ['telefone'];
    $endereco=$_POST['endereco'];

    $objdao = new empresaDAO();
    $ret = $objdao-> CadastrarEmpresa($nome,$telefone,$endereco);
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
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                      <?php include_once 'msg.php'?>
                        <h2>Nova empresa </h2>
                        <h5> Aqui você poderar cadastrar todas as suas empresas </h5>

                    </div>
                </div>

                <hr />
                <form method="POST" action="nova_empresa.php">
                    <div class="form-group">
                        <label>Nome da empresa* </label>
                        <input class="form-control" placeholder="Digite o nome da empresa " name="nome"/>
                    </div>
                    <div class="form-group">
                        <label>Telefone </label>
                        <input class="form-control" placeholder="Digite o telefone da empresa (opçional)" name="telefone"/>
                    </div>
                    <div class="form-group">
                        <label>Endereço </label>
                        <input class="form-control" placeholder="Digite o endereço da empresa(opçional)" name="endereco" />
                    </div>
                    <button type="submit" class="btn btn-success" name="btnGravar" onclick="return ValidarEmpresa();  " >gravar</button>
                </form>
            </div>

        </div>

    </div>


</body>

</html>