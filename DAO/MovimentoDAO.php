<?php
require_once 'Conexao.php';
require_once 'UtilDAO.php';

class MovimentoDAO extends Conexao
{

    public function RealizarMovimento($tipo, $data, $valor, $obs, $categoria, $empresa, $conta)
    {
        if ($tipo == '' || $data == '' || $valor == '' || $categoria == '' || $empresa == '' || $conta == '') {
            return 0;
        } else {
            // return 1;

            $conexao = parent::retornaConexao();

            $comando_sql = 'INSERT INTO tb_movimento
                                (tipo_movimento, data_movimento, valor_movimento, obs_movimento, id_categoria, id_empresa, id_conta, id_usuario)
                                VALUES
                                (?, ?, ?, ?, ?, ?, ?, ?)';

            $sql = new PDOStatement();

            $sql = $conexao->prepare($comando_sql);

            $i = 1;

            $sql->bindValue($i++, $tipo);
            $sql->bindValue($i++, $data);
            $sql->bindValue($i++, $valor);
            $sql->bindValue($i++, $obs);
            $sql->bindValue($i++, $categoria);
            $sql->bindValue($i++, $empresa);
            $sql->bindValue($i++, $conta);
            $sql->bindValue($i++, UtilDAO::CodigoLogado());

            $conexao->beginTransaction();

            try {
                $sql->execute();

                if ($tipo == 1) {
                    $comando_sql = 'UPDATE tb_conta SET saldo_conta = saldo_conta + ? WHERE id_conta = ?';
                } else if ($tipo == 2) {
                    $comando_sql = 'UPDATE tb_conta SET saldo_conta = saldo_conta - ? WHERE id_conta = ?';
                }

                $sql = $conexao->prepare($comando_sql);

                $sql->bindValue(1, $valor);
                $sql->bindValue(2, $conta);

                $sql->execute();

                // Essa linha de comando valida e executa a ação na Tabela Conta.
                $conexao->commit();

                return 1;
            } catch (Exception $ex) {
                echo $ex->getMessage();

                // Caso algum problema aconteça, todo o processo sera cancelado e a integridade dos dados mantida!
                $conexao->rollBack();

                return -1;
            }
        }
    }


    public function ConsultarMovimento($tipoMov, $dtInicio, $dtFinal)
    {
        if ($tipoMov == '' || $dtInicio == '' || $dtFinal == '') {
            return 0;
        } else {
            // return 1;

            $conexao = parent::retornaConexao();

            // Esse comando SQL realiza a consulta de forma GENERICA (Consulta GERAL)!
            $comando_sql = 'SELECT id_movimento,
                                        tb_movimento.id_conta,
                                        tipo_movimento, 
                                        DATE_FORMAT(data_movimento, "%d/%m/%Y") AS data_movimento,
                                        valor_movimento, 
                                        nome_categoria, 
                                        nome_empresa, 
                                        banco_conta, 
                                        numero_banco, 
                                        agencia_conta, 
                                        saldo_conta,
                                        obs_movimento FROM tb_movimento
                                    INNER JOIN tb_categoria
                                        ON tb_categoria.id_categoria = tb_movimento.id_categoria
                                    INNER JOIN tb_empresa
                                        ON tb_empresa.id_empresa = tb_movimento.id_empresa
                                    INNER JOIN tb_conta
                                        ON tb_conta.id_conta = tb_movimento.id_conta
                                    WHERE tb_movimento.id_usuario = ? AND tb_movimento.data_movimento BETWEEN ? AND ?';

            if ($tipoMov != 0) {
                $comando_sql = $comando_sql . ' AND tipo_movimento = ?';
            }

            $sql = new PDOStatement();

            $sql = $conexao->prepare($comando_sql);

            $sql->bindValue(1, UtilDAO::CodigoLogado());
            $sql->bindValue(2, $dtInicio);
            $sql->bindValue(3, $dtFinal);

            if ($tipoMov != 0) {
                $sql->bindValue(4, $tipoMov);
            }

            $sql->setFetchMode(PDO::FETCH_ASSOC);

            $sql->execute();

            return $sql->fetchAll();
        }
    }

    // =========================
    // CONSULTAR MOVIMENTO
    // =========================
    // public function ConsultarMovimento($tipo, $dt_inicial, $dt_final){
    //     if (trim($dt_inicial) == '' || trim($dt_final) == '') {
    //         return 0;
    //     }else{
    //          $conexao = parent::retornaConexao();

    //         // Mudei de $sqlStr para $comando_sql aqui:
    //         // $comando_sql = '
    //         //     SELECT 
    //         //         tb_movimento.id_movimento,
    //         //         tb_conta.id_conta,
    //         //         tipo_movimento,
    //         //         data_movimento,
    //         //         valor_movimento,
    //         //         nome_categoria,
    //         //         nome_empresa,
    //         //         banco_conta,
    //         //         numero_banco,
    //         //         agencia_conta,
    //         //         obs_movimento
    //         //     FROM tb_movimento
    //         //     INNER JOIN tb_categoria ON tb_categoria.id_categoria = tb_movimento.id_categoria
    //         //     INNER JOIN tb_empresa ON tb_empresa.id_empresa = tb_movimento.id_empresa
    //         //     INNER JOIN tb_conta ON tb_conta.id_conta = tb_movimento.id_conta
    //         //     WHERE tb_movimento.id_usuario = ?
    //         //     AND tb_movimento.data_movimento BETWEEN ? AND ?
    //         // ';

    //         $comando_sql = 'SELECT id_movimento,
    //                     tb_movimento.id_conta,
    //                     tipo_movimento, 
    //                     DATE_FORMAT(data_movimento, "%d/%m/%Y") AS data_movimento,
    //                     valor_movimento, 
    //                     nome_categoria, 
    //                     nome_empresa, 
    //                     banco_conta, 
    //                     numero_banco, 
    //                     agencia_conta, 
    //                     saldo_conta,
    //                     obs_movimento FROM tb_movimento
    //                 INNER JOIN tb_categoria
    //                     ON tb_categoria.id_categoria = tb_movimento.id_categoria
    //                 INNER JOIN tb_empresa
    //                     ON tb_empresa.id_empresa = tb_movimento.id_empresa
    //                 INNER JOIN tb_conta
    //                     ON tb_conta.id_conta = tb_movimento.id_conta
    //                 WHERE tb_movimento.id_usuario = ? AND tb_movimento.data_movimento BETWEEN ? AND ?';

    //         if ($tipo != 0) {

    //             $comando_sql = $comando_sql = " AND tipo_movimento = ? ";
    //         }

    //         $sql = $conexao->prepare($comando_sql);

    //         $sql->bindValue(1, UtilDAO::CodigoLogado());
    //         $sql->bindValue(2, $dt_inicial);
    //         $sql->bindValue(3, $dt_final);

    //         if ($tipo != 0) {
    //             $sql->bindValue(4, $tipo);
    //         }

    //         $sql->setFetchMode(PDO::FETCH_ASSOC);

    //         $sql->execute();

    //         return $sql->fetchAll();
    //     }
    // }




    /*============== EXCLUIR===================== */
    public function ExcluirMovimento($idMov, $idConta, $valor, $tipo)
    {

        if ($idMov == '' || $idConta == '' || $valor == '' || $tipo == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();
        $comando_sql = 'delete from tb_movimento where id_movimento = ?';
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $idMov);

        $conexao->beginTransaction();

        try {

            // Delete o registro
            $sql->execute();

            // Atualiza o saldo da conta
            if ($tipo == 1) {
                $comando_sql = 'update tb_conta set saldo_conta = saldo_conta - ? where id_conta = ?';
            } else if ($tipo == 2) {
                $comando_sql = 'update tb_conta set saldo_conta = saldo_conta + ? where id_conta = ?';
            }

            $sql = $conexao->prepare($comando_sql);
            $sql->bindValue(1, $valor);
            $sql->bindValue(2, $idConta);

            $sql->execute();

            $conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $conexao->rollBack();
            echo $ex->getMessage();
            return -1;
        }
    }


    public function TotalEntrada()
    {

        $conexao = parent::retornaConexao();
        $comando_sql = 'SELECT sum(valor_movimento) as total
                 FROM tb_movimento
                 Where tipo_movimento = 1
                 AND id_usuario = ?';

        $sql = new PDOStatement();
        $sql =  $conexao->prepare($comando_sql);

        $sql->bindValue(1, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        return $sql->fetchAll();
    }

    public function TotalSaida()
    {

        $conexao = parent::retornaConexao();
        $comando_sql = 'SELECT sum(valor_movimento) as total
                 FROM tb_movimento
                 Where tipo_movimento = 2
                 AND id_usuario = ?';

        $sql = new PDOStatement();
        $sql =  $conexao->prepare($comando_sql);

        $sql->bindValue(1, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        return $sql->fetchAll();
    }

    public function MostrarLancamento()
    {
        $conexao = parent::retornaConexao();

        $comando_sql = 'SELECT id_movimento,
                            tb_movimento.id_conta,
                            tipo_movimento, 
                            DATE_FORMAT(data_movimento, "%d/%m/%Y") AS data_movimento,
                            valor_movimento, 
                            nome_categoria, 
                            nome_empresa, 
                            banco_conta, 
                            numero_banco, 
                            agencia_conta, 
                            saldo_conta,
                            obs_movimento 
                    FROM tb_movimento
                    INNER JOIN tb_categoria
                        ON tb_categoria.id_categoria = tb_movimento.id_categoria
                    INNER JOIN tb_empresa
                        ON tb_empresa.id_empresa = tb_movimento.id_empresa
                    INNER JOIN tb_conta
                        ON tb_conta.id_conta = tb_movimento.id_conta
                    WHERE tb_movimento.id_usuario = ?
                    order  by tb_movimento.id_movimento DESC limit 10';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        return $sql->fetchAll();
    }


}
