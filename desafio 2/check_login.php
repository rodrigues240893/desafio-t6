<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Verificação de Login</title>
</head>

<body>
    <?php
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = $_post['username'];
        $password = $_post['password'];
        if ($username === "admin" && $password === "admin123") {
            echo " <h2>login bem-sucedido!|</h2>";
        } else {
            echo "<h2> nomede usuario ou senha invalidos.</h2>";
        }

    }
    ?>
</body>

</html>