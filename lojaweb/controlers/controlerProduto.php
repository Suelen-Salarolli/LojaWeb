<?php
require_once '../classes/produto.inc.php';
require_once '../dao/produtoDAO.inc.php';

//session_start();

$opcao = $_REQUEST['opcao'] ?? 0;

function uploadFotos($ref){
    $imagem = $_FILES["imagem"];
    $nome = $ref; // será colocado a Referência do produto como nome do arquivo

    if($imagem != NULL) {
        $nome_temporario=$_FILES["imagem"]["tmp_name"];
        copy($nome_temporario,"../views/imagens/produtos/$nome.jpg");
    }
    else {
        echo "Você não realizou o upload de forma satisfatória.";
    }
}

function deletarFoto($ref){
    $arquivo = "../views/imagens/produtos/$ref.jpg";

    if(file_exists($arquivo)){ // verifica se o arquivo existe
        if (!unlink($arquivo)){ // aqui que se remove o arquivo retornando true, senão mostra mensagem
            echo "Não foi possível deletar o arquivo!";
        }
    }
}



if($opcao == 1){ // inserir produto

    $produto = new Produto();
    $produto->setProduto($_REQUEST['pNome'],$_REQUEST['pDescricao'], $_REQUEST['pResumo'],$_REQUEST['pDataFabricacao'], $_REQUEST['pPreco'], $_REQUEST['pEstoque'], $_REQUEST['pReferencia'], $_REQUEST['pFabricante']);

    $produtoDao = new ProdutoDao();
    $produtoDao->inserirProduto($produto);


    //CHAMADA DA FUNÇÃO DE UPLOAD DO TUTORIAL
    uploadFotos($_REQUEST['pReferencia']);

    // header('Location: ../views/exibirProdutos.php');
    header('Location: controlerProduto.php?opcao=2');
}
else{
    if($opcao == 2 || $opcao==6){ // selecionar todos
        $produtoDao = new ProdutoDao();
        $lista = $produtoDao->getProdutos();

        session_start();
        $_SESSION['produtos'] = $lista;

       if($opcao==2){
        header("Location: ../views/exibirProdutos.php");
       }
       else{
         header("Location: ../views/produtosVenda.php");
       }
    }
    else{
        if($opcao == 3){ // deletar
            $id = (int)$_REQUEST['id'];

            $produtoDao = new ProdutoDao();

            // CHAMADA DA FUNÇÃO DE DELETAR FOTO DO TUTORIAL
            // Buscamos a referência do produto antes de excluí-lo do banco de dados
            deletarFoto($produtoDao->getProduto($id)->getReferencia());

            $produtoDao->excluirProduto($id);

            header('Location: controlerProduto.php?opcao=2');
        }
        else{
            if($opcao == 4){ // buscar o produto
                $id = $_REQUEST['id'];
                $produtoDao = new ProdutoDao();
                $produto = $produtoDao->getProduto($id);
                session_start();
                $_SESSION['produto'] = $produto;
                header('Location: ../views/formProdutoAtualizar.php');
            }
            else{
                if($opcao == 5){ //alterar
                    $produto =  new Produto();
                    $produto->setProduto($_REQUEST['pNome'],$_REQUEST['pDescricao'], $_REQUEST['pResumo'],$_REQUEST['pDataFabricacao'], $_REQUEST['pPreco'], $_REQUEST['pEstoque'], $_REQUEST['pReferencia'], $_REQUEST['pFabricante']);
                    $produto->setProduto_id($_REQUEST['pId']);

                    $produtoDao = new ProdutoDao();
                    $produtoDao->alterarProduto($produto);

                    header('Location: controlerProduto.php?opcao=2');
                    
                }
            }
        }
    }
}




?>