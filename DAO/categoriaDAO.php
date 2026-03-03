<?php

require_once 'Conexao.php';
require_once 'UtilDAO.php';

class CategoriaDAO extends Conexao
{
    public function CadastrarCategoria($nome)
    {
        if (trim($nome) == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'INSERT INTO tb_categoria (nome_categoria, id_usuario) VALUES (?, ?) ';

        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $nome);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            return -1;
        }
    }

    /* ALTERAR */
    public function AlterarCategoria($nome, $idCategoria)
    {
        if (trim($nome) == '' || $idCategoria == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'UPDATE tb_categoria
                        SET nome_categoria = ?
                        WHERE id_categoria = ?
                        AND id_usuario = ?' ;
        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $nome);
        $sql->bindValue(2, $idCategoria);
        $sql->bindValue(3, UtilDAO::CodigoLogado());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            return -1;
        }
    }

    /* EXCLUIR */
    public function ExcluirCategoria($idCategoria)
    {
        if ($idCategoria == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'delete
                        from tb_categoria
                        where id_categoria = ?
                        and id_usuario = ?';
        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $idCategoria);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            return -4;
        }
    }

    /* CONSULTAR CATEGORIA */
    public function ConsultarCategoria()
    {
        $conexao = parent::retornaConexao();

        $comando_sql = 'SELECT id_categoria, nome_categoria 
                        FROM tb_categoria 
                        WHERE id_usuario = ? order by nome_categoria ASC';
        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, UtilDAO::CodigoLogado());
        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

/* DETALHE CATEGORIA */

    public function DetalharCategoria($idCategoria)
    {
        $conexao = parent::retornaConexao();

        $comando_sql = 'SELECT id_categoria, nome_categoria
                        FROM tb_categoria
                        WHERE id_categoria = ?
                        AND id_usuario = ?';
        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, $idCategoria);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
}
