<?php
require_once '../utils/funcoesUteis.php';
require_once 'conexao.inc.php';
require_once '../classes/produto.inc.php';

class ProdutoDao{
    private $con;

    function __construct(){
        $conexao = new Conexao();
        $this->con = $conexao->getConexao();
    }

    public function inserirProduto(Produto $produto){
        $sql = $this->con->prepare("insert into produtos (nome, descricao, data_fabricacao, resumo, preco, estoque, referencia, cod_fabricante) 
        values (:nom, :desc, :data, :res, :preco, :est, :ref, :fab) ");
            $sql->bindValue(':nom', $produto->getNome());
            $sql->bindValue(':desc', $produto->getDescricao());
            $sql->bindValue(':res', $produto->getResumo());
            $sql->bindValue(':preco', $produto->getPreco());
            $sql->bindValue(':est', $produto->getEstoque());
            $sql->bindValue(':ref', $produto->getReferencia());
            $sql->bindValue(':fab', $produto->getFabricante());
            $sql->bindValue(':data', converterDataMysql($produto->getDataFabricacao()));
            $sql->execute();        
    }

    public function getProdutos(){
        $rs = $this->con->query("select * from produtos");

        $lista = array();
        // $lista = $rs->fetchAll('Produto');
        while($registro = $rs->fetch(PDO::FETCH_OBJ)){
                $produto = new Produto();
                $produto->setProduto_id($registro->produto_id);
                $produto->setReferencia($registro->referencia);
                $produto->setNome($registro->nome);
                $produto->setDescricao($registro->descricao);
                $produto->setResumo($registro->resumo);
                $produto->setEstoque($registro->estoque);
                $produto->setDataFabricacao($registro->data_fabricacao);
                $produto->setfabricante($this->getNomeFabricante($registro->cod_fabricante));                                         
                $produto->setPreco($registro->preco);
            $lista[] = $produto;
        }
        return $lista;
    }

    public function excluirProduto($id){
        $sql = $this->con->prepare("delete from produtos where produto_id = :id");
        $sql->bindValue(':id', $id);
        $sql->execute();
    }

    public function getProduto($id){
        $rs = $this->con->prepare("select * from produtos where produto_id = :id");
        $rs->bindValue(':id', $id);
        $rs->execute();

            $registro = $rs->fetch(PDO::FETCH_OBJ);
                $produto = new Produto();
                $produto->setProduto_id($registro->produto_id);
                $produto->setReferencia($registro->referencia);
                $produto->setNome($registro->nome);
                $produto->setDescricao($registro->descricao);
                $produto->setResumo($registro->resumo);
                $produto->setEstoque($registro->estoque);
                $produto->setDataFabricacao($registro->data_fabricacao);
                $produto->setfabricante($registro->cod_fabricante);                                         
                $produto->setPreco($registro->preco);
           
        return $produto;
    }

    public function alterarProduto(Produto $produto){
        $sql = $this->con->prepare("update produtos set nome = :nom, descricao = :desc, data_fabricacao = :data, resumo = :res, preco = :preco, estoque = :est, cod_fabricante = :fab where produto_id = :id");
            $sql->bindValue(':nom', $produto->getNome());
            $sql->bindValue(':desc', $produto->getDescricao());
            $sql->bindValue(':res', $produto->getResumo());
            $sql->bindValue(':preco', $produto->getPreco());
            $sql->bindValue(':est', $produto->getEstoque());            
            $sql->bindValue(':fab', $produto->getFabricante());
            $sql->bindValue(':data', converterDataMysql($produto->getDataFabricacao()));
            $sql->bindValue(':id', $produto->getProduto_id());
            $sql->execute(); 
    }

    public function getNomeFabricante($codigo){
        $sql=$this->con->prepare("SELECT nome FROM fabricantes WHERE codigo = :cod");
        $sql->bindValue(':cod', $codigo);
        $sql->execute();

        $fab = $sql->fetch(PDO::FETCH_OBJ);
        return $fab->nome;
    }

}


?>