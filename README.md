
# Restaurante Lelité - Gastronomia, Amor e Experiência

O Lelité é um site de restaurante desenvolvido como trabalho final da disciplina de Tecnologias Computacionais.
O projeto tem como objetivo apresentar o cardápio do restaurante, permitir que os clientes criem suas contas, adicionem pratos ao carrinho e realizem pedidos.
O sistema também possui uma área administrativa, onde é possível gerenciar os pedidos e os itens disponíveis no cardápio.

## Estrutura do projeto

O projeto está organizado da seguinte forma:

```text
lelite/
│
├── admin/
│   ├── adicionar.php
│   ├── atualizar_pedido.php
│   ├── cardapio.php
│   ├── editar.php
│   ├── excluir.php
│   ├── index.php
│   └── pedidos.php
│
├── banco/
│   └── banco.sql
│
├── css/
│   └── style.css
│
├── imagens/
│   ├── logo-lelite.webp
│   ├── lua-estrela.webp
│   ├── prato-padrao.svg
│   └── restaurante.jpg
│
├── includes/
│   ├── cabecalho.php
│   ├── conexao.php
│   ├── funcoes.php
│   └── rodape.php
│
├── js/
│   └── script.js
│
├── uploads/
│   ├── perfis/
│   └── pratos/
│
├── cadastro.php
├── carrinho.php
├── conta.php
├── criar_admin.php
├── finalizar.php
├── index.php
├── login.php
├── logout.php
└── meus_pedidos.php
```

## Como executar o projeto??

Para executar o site Lelité localmente, é necessário ter o XAMPP instalado.

1. Abra o XAMPP e inicie o Apache e o MySQL.
2. Coloque a pasta "lelite" dentro da pasta "htdocs" do XAMPP.
3. Acesse o phpMyAdmin pelo navegador: http://localhost/phpmyadmin
4. Crie o banco de dados e importe o arquivo "banco/banco.sql".
5. Confira as informações de conexão com o banco no arquivo "includes/conexao.php".
6. Abra o projeto pelo seu navegador: http://localhost/lelite/

## Tecnologias utilizadas

- HTML5 — Estrutura das páginas.
- CSS3 — Estilização e organização visual.
- JavaScript — Interatividade e funcionalidades.
- PHP — Processamento das informações.
- MySQL — Armazenamento dos dados.

- IA apenas como auxilio em erros e dúvidas.

## Funcionalidades

- Visualização do cardápio.
- Cadastro e login de usuários.
- Edição dos dados da conta e foto de perfil.
- Carrinho de compras.
- Finalização de pedidos.
- Consulta dos pedidos realizados.
- Área administrativa.
- Gerenciamento dos pedidos.
- Cadastro, edição e exclusão de pratos.

## Referências e documentação

As referências utilizadas durante o desenvolvimento do projeto estão disponíveis no link abaixo:

**Google Docs:** https://docs.google.com/document/d/1x53r_JbdIvnr7OYvRUtMcAcq35h7R-FyvMQPjiC2Ajo/edit?usp=sharing

---

Desenvolvido como projeto acadêmico para a disciplina de Tecnologias Computacionais.
