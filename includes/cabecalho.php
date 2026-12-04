<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }

$fotoTopo = "imagens/perfil-padrao.svg";

if (!empty($_SESSION["usuario_foto"])) {
    $arquivoTopo = __DIR__ . "/../uploads/perfis/" . basename($_SESSION["usuario_foto"]);
    if (file_exists($arquivoTopo)) {
        $fotoTopo = "uploads/perfis/" . rawurlencode(basename($_SESSION["usuario_foto"]));
    }
}

?>

<header class="topo">
    <a href="index.php" class="marca">
        <img src="imagens/logo-lelite.webp" alt="Lelité">
    </a>
    <nav class="menu-topo">
        <a href="index.php#cardapio">Cardápio</a>
        <a href="index.php#sobre">Nossa história</a>
        <?php if (isset($_SESSION["usuario_id"])): ?>
            <a href="meus_pedidos.php">Meus pedidos</a>
            <a href="conta.php">Minha conta</a>
            <a href="conta.php" class="atalho-perfil">
                <img src="<?php echo htmlspecialchars($fotoTopo); ?>" alt="Foto de perfil">
                <span>Minha conta</span>
        </a>
            <?php if ($_SESSION["usuario_tipo"] == "admin"): ?>
                <a href="admin/index.php">Administração</a>
            <?php endif; ?>
        <?php endif; ?>
    </nav>
    <div class="acoes-topo">
        <a class="link-carrinho" href="carrinho.php">Carrinho (<?php echo isset($_SESSION["carrinho"]) ? array_sum($_SESSION["carrinho"]) : 0; ?>)</a>
        <?php if (isset($_SESSION["usuario_id"])): ?>
            <a href="logout.php" class="link-entrar">Sair</a>
        <?php else: ?>
            <a href="login.php" class="link-entrar">Entrar</a>
        <?php endif; ?>
    </div>
</header>