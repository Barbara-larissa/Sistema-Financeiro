<?php
require_once 'Conexao.php';
require_once 'UtilDAO.php';

class UsuarioDAO extends Conexao
{

    public function CarregarMeusDados() {}

    public function gravarMeusDados($nome, $email)
    {
        if (trim($nome) == '' || trim($email) == "") {
            return 0;
        }
        if ($this->VerificarEmailDuplicadoAlteracao($email) != 0) {
            return -5;
        }
    }

    public function validarLogin($email, $senha)
    {
        if (trim($email) == '' || trim($senha) == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'SELECT id_usuario, nome_usuario FROM tb_usuario WHERE email_usuario = ? AND senha_usuario = ?;';

        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $email);
        $sql->bindValue(2, $senha);
        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        // Vamos criar uma Variável de Tipo Array para manipular as posições de acordo com os dados necessários!
        $user = $sql->fetchAll();

        if(count($user) == 0){
            return -6;
        }else{
            $cod = $user[0]['id_usuario'];
            $nome = $user[0]['nome_usuario'];

            UtilDAO::CriarSessao($cod, $nome);

            header('location: inicial.php');
            exit;
        }
    }
    public function CriarCadastro($nome, $email, $senha, $rsenha)
    {
        if (
            trim($nome) == '' ||
            trim($email) == '' ||
            trim($senha) == '' ||
            trim($rsenha) == ''
        ) {
            return 0; // Campos vazios
        }

        if (strlen($senha) < 6) {
            return -2; // Senha curta
        }

        if (trim($senha) !== trim($rsenha)) {
            return -3; // Senhas diferentes
        }

        if ($this->VerificarEmailDuplicadoCadastro($email) != 0)
            return -5;

        $conexao = parent::retornaConexao();
        $comando_sql = 'INSERT INTO tb_usuario
        (nome_usuario, email_usuario, senha_usuario, data_cadastro)
        VALUES (?,?,?,?)';



        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $nome);
        $sql->bindValue(2, $email);
        $sql->bindValue(3, $senha);
        $sql->bindValue(4, date('Y-m-d'));


        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();
            return -1;
        }
    }

    public function VerificarEmailDuplicadoCadastro($email)
    {
        if (trim($email) == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'SELECT COUNT(email_usuario) as contar 
                    FROM tb_usuario 
                    WHERE email_usuario = ?';


        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $email);

        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        $contar = $sql->fetchAll();
        return $contar[0]['contar'];
    }

    public function VerificarEmailDuplicadoAlteracao($email)
    {
        if (trim($email) == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();
        $comando_sql = 'SELECT COUNT(email_usuario) as contar 
                FROM tb_usuario 
                WHERE email_usuario = ? AND id_usuario != ?';


        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $email);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        $contar = $sql->fetchAll();
        return $contar[0]['contar'];
    }
}
