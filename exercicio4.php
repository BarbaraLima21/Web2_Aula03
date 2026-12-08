<form method="post">
    E-mail:
    <input type="email" name="email" required><br>

    <input type="checkbox" name="noticias"> Receber notícias<br>
    <input type="checkbox" name="promocoes"> Receber promoções<br>

    <input type="submit" value="Inscrever">
</form>

<?php
if (isset($_POST["email"])) {
    if (!isset($_POST["noticias"]) && !isset($_POST["promocoes"])) {
        echo "Assinatura recusada!";
    } else {
        echo "E-mail: " . htmlspecialchars($_POST["email"]) . "<br>";

        if (isset($_POST["noticias"])) {
            echo "Notícias: Sim<br>";
        } else {
            echo "Notícias: Não<br>";
        }

        if (isset($_POST["promocoes"])) {
            echo "Promoções: Sim<br>";
        } else {
            echo "Promoções: Não<br>";
        }
    }
}
?>