<?=$this->extend("layouts/default") ?>

<?= $this->section("title") ?>Articles<?= $this->endSection() ?>

<?= $this->section("content") ?>

    <h1>bienvenido a la opcion de compra</h1>
    <p>Que desea comprar</p>

    <?php foreach ($articles as $article): ?>

    <article>
        <h2><?= $article["title"] ?></h2>
        <p><?= $article["content"] ?></p>
    </article>

    <?php endforeach; ?>

<?= $this->endSection() ?>
