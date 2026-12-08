<form method="post">
    Tipo:<br>
    <input type="radio" name="tipo" value="masculino" required> Masculino
    <input type="radio" name="tipo" value="feminino"> Feminino

    <br><br>

    Tamanho:<br>
    <input type="radio" name="tamanho" value="P" required> P
    <input type="radio" name="tamanho" value="M"> M
    <input type="radio" name="tamanho" value="G"> G

    <br><br>

    <input type="submit" value="Calcular">
</form>

<?php
if (isset($_POST["tipo"])) {
    $tipo = $_POST["tipo"];
    $tamanho = $_POST["tamanho"];

    if ($tipo == "masculino") {
        $valor = 30;
    } else {
        $valor = 25;
    }

    if ($tamanho == "P") {
        $valor -= 5;
    } elseif ($tamanho == "M") {
        $valor += 1;
    } else {
        $valor += 10;
    }

    echo "Valor da camiseta: R$ $valor";
}
?>