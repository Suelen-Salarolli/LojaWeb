<?php

function array_search2($chave, $vetor){
   $index = -1;
   for($i=0; $i<count($vetor); $i++){
      if($chave == $vetor[$i]->getProduto()->getProduto_id()){
         $index = $i;
         break;
      }
   }
   return $index;
}

require_once '../classes/produto.inc.php';
require_once '../classes/item.inc.php';
require_once '../dao/produtoDAO.inc.php';

//session_start();

$opcao = $_REQUEST['opcao'];



if($opcao==1){//inserir no carrinho
   $id = (int)$_REQUEST['id'];

   $produtoDao = new ProdutoDao();
   $produto = $produtoDao->getProduto($id);

   $item = new Item($produto);

   //montagem do carrinho
   session_start();

   if(!isset($_SESSION['carrinho'])){
        $carrinho = array();
   }
   else{
      $carrinho = $_SESSION['carrinho'];
   }


   $key = array_search2($item->getProduto()->getProduto_id(), $carrinho);
   if($key != -1){

      $carrinho[$key]->setQuantidade();
      $carrinho[$key]->setValorItem();
   }
   else{
      $carrinho[]=$item;
   }


   // $carrinho[] = $item;
   $_SESSION['carrinho'] = $carrinho;

   header("Location: ../views/exibirCarrinho.php");
}


else{
   if($opcao==2){//remover item
      $index = $_REQUEST['index'];

      session_start();
      $carrinho = $_SESSION['carrinho'];
      unset($carrinho[$index]);
      sort($carrinho);

     $_SESSION['carrinho'] = $carrinho;

     header('Location: controlerCarrinho.php?opcao=4');
   }
         


      else{
         if($opcao==3){//matar o carrinho
            session_start();

            unset($_SESSION['carrinho']);
            header('Location: controlerCarrinho.php?opcao=4');
         }


      else{
         if($opcao==4){//carrinho vazio
            session_start();

            if(!isset($_SESSION['carrinho'])|| sizeof($_SESSION['carrinho'])==0){
               header('Location: ../views/exibirCarrinho.php?status=1');
            }
            else{
               header('Location: ../views/exibirCarrinho.php?');
            }
         }
      }
}
}


?>