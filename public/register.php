<?php

    include "../includes/db_connect.php";
    include "../src/User.php";

    session_start();

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $user = new User($conn);

        $user -> register($_POST['nome'], $_POST['email'], $_POST['password']);
        header("Location: index.php");
    }

?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    

    <form action="register.php" method="POST">

        <input type="text" name="nome" placeholder="Seu Nome" required>
        <input type="email" name="email" placeholder="Seu Email" required>
        <input type="text" name="password" placeholder="Sua Senha" required>

        <button type="submit">Registrar</button>

    </form>
</body>
</html>