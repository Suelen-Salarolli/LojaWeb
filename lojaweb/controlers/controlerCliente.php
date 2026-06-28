<?php

require_once '../dao/clienteDAO.inc.php';

$opcao = $_REQUEST['pOpcao'];

if($opcao == 1){ // autenticar
    $email = $_REQUEST['pEmail'];
    $senha = $_REQUEST['pSenha'];

    $clienteDao = new ClienteDao();
    $cli = $clienteDao->autenticar($email, $senha);

    if($cli != NULL){ // achei
        session_start();
        $_SESSION['cliente'] =  $cli;
        header('Location: controlerProduto.php?opcao=6');
    }
    else{ // não logou/achou
        header('Location: ../views/formLogin.php?erro=1');
    }

}
else{
    if($opcao == 2){ // logout
        session_start();

        unset($_SESSION['cliente']);

        header('Location: ../views/index.php');
    }
}



?>