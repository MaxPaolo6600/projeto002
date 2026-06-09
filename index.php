<?php
include_once("./componentes/Header.php")
?>

<main>
    <form action="<?= BASE_URL ?>php/postagem.php" method="POST">
        <input type="text" name="titulo">
        <textarea name="mensagem"></textarea>
        <button type="submit">Postar Mensagem</button>
    </form>
</main>

<?php
include_once("./componentes/Footer.php")
?>