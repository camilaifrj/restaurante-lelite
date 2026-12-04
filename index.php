<?php
session_start();
include "includes/conexao.php";
include "includes/funcoes.php";

$categorias = ["Entradas", "Pratos principais", "Pizzas artesanais", "Sobremesas"];
$produtos = [];
$sql = "SELECT * FROM produtos WHERE ativo = 1 ORDER BY categoria, nome";
$resultado = mysqli_query($conexao, $sql);
if ($resultado) {
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $produtos[] = $linha;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cardápio Lelité</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
    
<?php include "includes/cabecalho.php"; ?>

<div id="popupApresentacao" class="popup-fundo">
    <div class="popup">
        <button type="button" class="fechar-popup" id="fecharPopup">×</button>
        <img src="imagens/lua-estrela.webp" alt="" class="popup-simbolo">
        <img src="imagens/logo-lelite.webp" alt="Lelité" class="popup-logo">
        <p class="sobretitulo">GASTRONOMIA • AMOR • EXPERIÊNCIA</p>
        <h1>Uma experiência de sabores,<br>feita para compartilhar.</h1>
        <p>Na Lelité, cada detalhe é preparado com carinho. Conheça nosso cardápio e escolha seus momentos favoritos.</p>
        <a href="#cardapio" class="botao botao-vinho" id="verCardapio">Conhecer o cardápio</a>
    </div>
</div>

<main>
    <section class="hero">
        <div class="hero-conteudo">
            <p class="sobretitulo">GASTRONOMIA • AMOR • EXPERIÊNCIA</p>
            <h1>Uma experiência de sabores, <br> feita para compartilhar.</h1>
            <p>Entradas quentes, massas artesanais, pizzas de fermentação natural e sobremesas da casa preparadas na hora.</p>
            <a href="#cardapio" class="botao botao-claro">Explorar cardápio →</a>
        </div>
    </section>

    <section id="sobre" class="apresentacao">
        <div>
            <h2>Feito na nossa cozinha, servido com carinho</h2>
            <p>Cada receita do Cardápio Lelité valoriza o tempo certo de preparo, ingredientes frescos e o prazer de uma boa refeição. Escolha seus pratos, adicione ao carrinho e finalize seu pedido.</p>
        </div>
        <div class="diferencial"><strong>Ingredientes frescos</strong><span>Seleção diária de ervas, queijos e tomates.</span></div>
        <div class="diferencial"><strong>Feito na hora</strong><span>Receitas preparadas com cuidado em nossa cozinha.</span></div>
    </section>

    <section id="cardapio" class="secao-cardapio">
        <div class="titulo-cardapio">
            <div>
                <p class="sobretitulo">DESCUBRA NOSSOS SABORES</p>
                <h2>Cardápio Lelité</h2>
            </div>
            <input type="search" id="pesquisaPrato" placeholder="Buscar prato ou ingrediente...">
        </div>
        <div class="filtros">
            <button class="filtro ativo" data-categoria="Todas">Todas</button>
            <?php foreach ($categorias as $categoria): ?>
                <button class="filtro" data-categoria="<?php echo htmlspecialchars($categoria); ?>"><?php echo htmlspecialchars($categoria); ?></button>
            <?php endforeach; ?>
        </div>

        <?php foreach ($categorias as $categoria): ?>
            <section class="grupo-cardapio" data-grupo="<?php echo htmlspecialchars($categoria); ?>">
                <h3 class="titulo-grupo"><?php echo htmlspecialchars($categoria); ?></h3>
                <div class="grade-pratos">
                <?php foreach ($produtos as $produto): ?>
                    <?php if ($produto["categoria"] == $categoria): ?>
                    <article class="prato" data-categoria="<?php echo htmlspecialchars($produto["categoria"]); ?>" data-busca="<?php echo htmlspecialchars($produto["nome"] . " " . $produto["descricao"]); ?>">
                        <img src="<?php echo htmlspecialchars(fotoProduto($produto["foto"])); ?>" alt="<?php echo htmlspecialchars($produto["nome"]); ?>" class="foto-prato">
                        <div class="prato-conteudo">
                            <div class="prato-titulo">
                                <h4><?php echo htmlspecialchars($produto["nome"]); ?></h4>
                                <strong><?php echo moeda($produto["preco"]); ?></strong>
                            </div>
                            <p><?php echo htmlspecialchars($produto["descricao"]); ?></p>
                            <form action="carrinho.php" method="POST">
                                <input type="hidden" name="acao" value="adicionar">
                                <input type="hidden" name="produto_id" value="<?php echo (int)$produto["id"]; ?>">
                                <button type="submit" class="botao-adicionar">Adicionar ao carrinho +</button>
                            </form>
                        </div>
                    </article>
                    <?php endif; ?>
                <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
        <p id="semResultado" class="mensagem-vazia">Nenhum prato encontrado.</p>
    </section>
</main>

<?php include "includes/rodape.php"; ?>

<script src="js/script.js"></script>

</body>
</html>