<?php

require_once '../dao/fabricanteDAO.inc.php';

$opcao = $_REQUEST['opcao'];

if($opcao == 1){ // inserir fabricante
   
}
else{
    if($opcao == 2){ // buscar todos
        $fabricanteDao = new FabricanteDao();
        $lista = $fabricanteDao->getFabricantes();

        session_start();
        $_SESSION['fabricantes'] = $lista;

        header("Location: ../views/formProduto.php");
    }
}
?>