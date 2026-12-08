<form method="post">
    E-mail:
    <input type="email" name="email"><br>

    Senha:
    <input type="password" name="senha"><br>

    <input type="submit" value="Entrar">
    <input type="reset" value="Limpar">
</form>

<?php
if (isset($_POST["email"])) {
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    if ($email == "fulano@email.com" && $senha == "1234Thanos") {
        echo "Login realizado com sucesso!";
    } else {
        echo "E-mail ou senha incorretos!";
    }
}
?>