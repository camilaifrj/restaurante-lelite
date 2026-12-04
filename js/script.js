document.addEventListener("DOMContentLoaded", function () {
    var popup = document.getElementById("popupApresentacao");
    var fechar = document.getElementById("fecharPopup");
    var verCardapio = document.getElementById("verCardapio");

    if (popup && !sessionStorage.getItem("popupLeliteFechado")) {
        popup.style.display = "flex";
    } else if (popup) {
        popup.style.display = "none";
    }

    function fecharApresentacao() {
        if (popup) {
            popup.style.display = "none";
            sessionStorage.setItem("popupLeliteFechado", "sim");
        }
    }
    if (fechar) fechar.addEventListener("click", fecharApresentacao);
    if (verCardapio) verCardapio.addEventListener("click", fecharApresentacao);

    var pesquisa = document.getElementById("pesquisaPrato");
    var filtros = document.querySelectorAll(".filtro");
    var pratos = document.querySelectorAll(".prato");
    var grupos = document.querySelectorAll(".grupo-cardapio");
    var semResultado = document.getElementById("semResultado");
    var categoriaAtual = "Todas";

    function filtrarCardapio() {
        var termo = pesquisa ? pesquisa.value.toLowerCase().trim() : "";
        var encontrados = 0;

        pratos.forEach(function (prato) {
            var categoria = prato.getAttribute("data-categoria");
            var texto = prato.getAttribute("data-busca").toLowerCase();
            var categoriaOk = categoriaAtual === "Todas" || categoria === categoriaAtual;
            var textoOk = texto.indexOf(termo) !== -1;

            if (categoriaOk && textoOk) {
                prato.style.display = "grid";
                encontrados++;
            } else {
                prato.style.display = "none";
            }
        });

        grupos.forEach(function (grupo) {
            var visiveis = grupo.querySelectorAll('.prato[style*="grid"]');
            grupo.style.display = visiveis.length > 0 ? "block" : "none";
        });

        if (semResultado) {
            semResultado.style.display = encontrados === 0 ? "block" : "none";
        }
    }

    if (pesquisa) pesquisa.addEventListener("input", filtrarCardapio);
    filtros.forEach(function (botao) {
        botao.addEventListener("click", function () {
            filtros.forEach(function (item) { item.classList.remove("ativo"); });
            botao.classList.add("ativo");
            categoriaAtual = botao.getAttribute("data-categoria");
            filtrarCardapio();
        });
    });

    var formCadastro = document.getElementById("formCadastro");
    if (formCadastro) {
        formCadastro.addEventListener("submit", function (evento) {
            var senha = document.getElementById("senhaCadastro").value;
            if (senha.length < 6) {
                evento.preventDefault();
                alert("A senha precisa ter pelo menos 6 caracteres.");
            }
        });
    }
});