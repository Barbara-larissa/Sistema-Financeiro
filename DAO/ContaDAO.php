<?php

require_once 'Conexao.php';
require_once 'UtilDAO.php';

class ContaDAO extends Conexao
{

    public function CadastrarConta($banco, $agencia, $numero, $saldo)
    {
        if (trim($banco) == '' || trim($agencia) == '' || trim($numero) == '' || trim($saldo) == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'INSERT INTO tb_conta
                    (banco_conta, agencia_conta, numero_banco, saldo_conta, id_usuario)
                    VALUES (?, ?, ?, ?, ?)';
        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $banco);
        $sql->bindValue(2, $agencia);
        $sql->bindValue(3, $numero);
        $sql->bindValue(4, $saldo);
        $sql->bindValue(5, UtilDAO::CodigoLogado());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            return -1;
        }
    }
    public function ConsultarConta()
    {
        $conexao = parent::retornaConexao();

        $comando_sql = 'SELECT 
                        id_conta,
                        banco_conta,
                        agencia_conta,
                        numero_banco,
                        saldo_conta
                    FROM tb_conta
                    WHERE id_usuario = ? order by banco_conta ASC';
        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();

        return $sql->fetchAll();
    }


public function DetalharConta($idConta)
{
    if ($idConta == '') {
        return 0;
    }

    $conexao = parent::retornaConexao();

    $comando_sql = 'SELECT id_conta,
                           banco_conta,
                           agencia_conta,
                           numero_banco,
                           saldo_conta
                    FROM tb_conta
                    WHERE id_conta = ?
                    AND id_usuario = ?';

    $sql = $conexao->prepare($comando_sql);
    $sql->bindValue(1, $idConta);
    $sql->bindValue(2, UtilDAO::CodigoLogado());

    $sql->execute(); // Primeiro executa...

    // Retorna todos os registros em um array para que o índice [0] no HTML funcione
    return $sql->fetchAll(PDO::FETCH_ASSOC); 
}
    public function AlterarConta($idConta, $banco, $agencia, $numero, $saldo)
    {
        if (trim($banco) == '' || trim($agencia) == '' || trim($numero) == '' || trim($saldo) == '' || trim($idConta) == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql =  'UPDATE tb_conta 
                    SET banco_conta   = ?,
                        agencia_conta = ?,
                        numero_banco  = ?,
                        saldo_conta   = ?
                    WHERE id_conta = ?
                    AND id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $banco);
        $sql->bindValue(2, $agencia);
        $sql->bindValue(3, $numero);
        $sql->bindValue(4, $saldo);
        $sql->bindValue(5, $idConta);
        $sql->bindValue(6, UtilDAO::CodigoLogado());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            return -1;
        }
    }

    public function ExcluirConta($idConta)
    {

        if ($idConta == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql =  'DELETE 
                    FROM tb_conta
                    WHERE id_conta = ?
                    AND id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $idConta);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            return -1;
        }
    }
}
