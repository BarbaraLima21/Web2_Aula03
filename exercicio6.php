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

    Quantidade:
    <input type="number" name="quantidade" min="1" max="9" required>

    <br><br>

    <input type="submit" value="Calcular">
</form>

<?php
if (isset($_POST["tipo"])) {
    $tipo = $_POST["tipo"];
    $tamanho = $_POST["tamanho"];
    $quantidade = $_POST["quantidade"];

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

    $total = $valor * $quantidade;
    $desconto = $quantidade * 3;
    $total = $total - ($total * $desconto / 100);

    echo "Desconto: $desconto% <br>";
    echo "Valor final: R$ " . number_format($total, 2, ",", ".");
}
?>