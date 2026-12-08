<form method="post">
    Digite o transporte:
    <input type="text" name="transporte">
    <input type="submit" value="Enviar">
</form>

<?php
if (isset($_POST["transporte"])) {
    $transporte = strtolower(trim($_POST["transporte"]));

    if ($transporte == "carro") {
        echo "<img src='carro.jpg' width='200'>";
    } elseif ($transporte == "moto") {
        echo "<img src='moto.jpg' width='200'>";
    } elseif ($transporte == "bicicleta") {
        echo "<img src='bicicleta.jpg' width='200'>";
    } else {
        echo "Transporte não encontrado!";
    }
}
?>