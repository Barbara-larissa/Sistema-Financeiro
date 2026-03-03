<?php
require_once '../DAO/usuarioDAO.php';

if (isset($_POST['btnGravar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $objdao = new UsuarioDAO();
    $objdao->gravarMeusDados($nome, $email);
    $ret = $objdao->gravarMeusDados($nome, $email, $senha);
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
                        <?php require_once 'msg.php'; ?>
                        <h2>Meus Dados</h2>
                        <h5>Nesta página, você poderá alterar seus dados</h5>
                    </div>
                </div>
                <hr />
                <form action="meus_dados.php" method="POST">
                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Digite seu Nome:</label>
                                <div class="ajuste">
                                    <input type="text"
                                        class="form-control tmh"
                                        placeholder="Digite seu NOME aqui..."
                                        name="nome"
                                        id="nome"
                                        value="<?php echo isset($dados[0]['nome_usuario']) ? $dados[0]['nome_usuario'] : ''; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Digite seu E-mail:</label>
                                <div class="ajuste">
                                    <input type="email"
                                        class="form-control tmh"
                                        placeholder="Digite seu E-mail aqui..."
                                        name="email"
                                        id="email"
                                        value="<?php echo isset($dados[0]['email_usuario']) ? $dados[0]['email_usuario'] : ''; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Digite uma Senha:</label>
                                <div class="ajuste">
                                    <input type="password"
                                        class="form-control tmh"
                                        placeholder="Digite uma nova Senha aqui..."
                                        name="senha"
                                        id="senha">
   
                                    <img src="./assets/img/img_senha.png"
                                        id="olho"
                                        class="iconSenha"
                                        alt="Icone de Ver Senha"
                                        title="Clique para ver sua SENHA!">
                                </div>
                            </div>
                        </div>

                    </div>


                    <div class="col-md-12 alignBtn">
                        <button type="submit"
                            class="btn btn-success"
                            name="btnSalvar"
                            onclick="return ValidarMeusDados();">
                            Salvar
                        </button>
                    </div>

            </div>
            </form>

        </div>
    </div>
    </div>


</body>

<!-- Javascript de Manipulação de Senha! -->
<script>
    const olho = document.getElementById('olho');
    const senha = document.getElementById('senha');

    let visivel = false;

    olho.addEventListener('click', function() {
        visivel = !visivel;

        if (visivel) {
            senha.type = 'text';
        } else {
            senha.type = 'password';
        }
    });
</script>

</html>