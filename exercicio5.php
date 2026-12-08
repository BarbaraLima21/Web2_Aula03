<form method="post">
    Texto:
    <input type="text" name="texto"><br>

    Cor de fundo:
    <input type="color" name="fundo"><br>

    Cor do texto:
    <input type="color" name="cor" value="#ffffff"><br>

    <input type="submit" value="Mostrar">
</form>

<?php
if (isset($_POST["texto"])) {
    $texto = htmlspecialchars($_POST["texto"]);
    $fundo = $_POST["fundo"];
    $cor = $_POST["cor"];

    echo "<p style='background-color: $fundo; color: $cor;'>$texto</p>";
}
?>