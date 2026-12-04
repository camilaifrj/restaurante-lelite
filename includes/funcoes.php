<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function protegerPagina() {
    if (!isset($_SESSION["usuario_id"])) {
        header("Location: login.php");
        exit;
    }
}

function protegerAdmin() {
    if (!isset($_SESSION["usuario_id"]) || $_SESSION["usuario_tipo"] != "admin") {
        header("Location: ../login.php");
        exit;
    }
}

function moeda($valor) {
    return "R$ " . number_format($valor, 2, ",", ".");
}

function fotoProduto($foto) {
    if (!empty($foto)) {
        return "uploads/pratos/" . rawurlencode($foto);
    }
    return "imagens/prato-padrao.svg";
}
?>