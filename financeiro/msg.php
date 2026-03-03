<?php
if (isset($_GET['ret'])){
    $ret = $_GET['ret'];
}

if (isset($ret)) {
    switch ($ret) {
        case 0:
            echo '<div class="alert alert-warning">
                    Preencha o(s) campo(s) obrigatório(s)
                  </div>';
            break;

        case 1:
            echo '<div class="alert alert-success">
                    Ação realizada com sucesso
                  </div>';
            break;

        case -1:
            echo '<div class="alert alert-danger">
                    Ocorreu um erro na operação. Tente mais tarde.
                  </div>';
            break;

        case -2:
            echo '<div class="alert alert-danger">
                    A senha deverá conter no mínimo 6 caracteres.
                  </div>';
            break;


        case -3:
            echo '<div class="alert alert-danger">
                    A senha e a repetir senha não confere.
                  </div>';

            break;
    

        case -4:
            echo '<div class="alert alert-danger">
                   O registo não poderá ser excluido pois esta em uso.
                  </div>';

            break;
        

            case -5:
            echo '<div class="alert alert-danger">
                  E-mail já cadastrado.Coloque outro E-mail.
                  </div>';

            break;
         
 case -6:
            echo '<div class="alert alert-danger">
                 Usuario não encontrado!
                  </div>';

            break;
         
    }

}
