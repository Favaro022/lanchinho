<?php
$lanches = [
    ["nome"=>"Mega Burger","preco"=>"R$ 24,90","img"=>"img/grandão.jpg"],
    ["nome"=>"Chicken Supreme","preco"=>"R$ 22,90","img"=>"img/frango.jpg"],
    ["nome"=>"Duplo Bacon","preco"=>"R$ 27,90","img"=>"img/bacon.jpg"]
];

$acompanhamentos = [
    ["nome"=>"Batata Frita","preco"=>"R$ 12,90","img"=>"img/batata.jpg"],
    ["nome"=>"Onion Rings","preco"=>"R$ 14,90","img"=>"img/cebola.jpg"],
    ["nome"=>"Nuggets","preco"=>"R$ 15,90","img"=>"img/negg.jpg"]
];

$refrigerantes = [
    ["nome"=>"Coca-Cola","preco"=>"R$ 8,90","img"=>"img/coca cola.jpg"],
    ["nome"=>"Guaraná","preco"=>"R$ 7,90","img"=>"img/guaraná.jpg"],
    ["nome"=>"Sprite","preco"=>"R$ 7,90","img"=>"img/2.jpg"]
];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MeuLanchão</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">🍔</div>
    <h1>MeuLanchão</h1>
    <p>Os melhores sabores da cidade</p>
</header>

<main>

<section>
    <h2>Lanches</h2>
    <div class="grid">

        <?php foreach($lanches as $item): ?>
            <div class="card">
                <img src="<?= $item['img'] ?>">
                <h3><?= $item['nome'] ?></h3>
                <span><?= $item['preco'] ?></span>
                <button>Comprar</button>
            </div>
        <?php endforeach; ?>

    </div>
</section>

<section>
    <h2>Acompanhamentos</h2>
    <div class="grid">

        <?php foreach($acompanhamentos as $item): ?>
            <div class="card">
                <img src="<?= $item['img'] ?>">
                <h3><?= $item['nome'] ?></h3>
                <span><?= $item['preco'] ?></span>
                <button>Comprar</button>
            </div>
        <?php endforeach; ?>

    </div>
</section>

<section>
    <h2>Refrigerantes</h2>
    <div class="grid">

        <?php foreach($refrigerantes as $item): ?>
            <div class="card">
                <img src="<?= $item['img'] ?>">
                <h3><?= $item['nome'] ?></h3>
                <span><?= $item['preco'] ?></span>
                <button>Comprar</button>
            </div>
        <?php endforeach; ?>

    </div>
</section>

</main>

<footer>
    <p>© 2026 MeuLanchão - Todos os direitos reservados</p>
</footer>

</body>
</html>