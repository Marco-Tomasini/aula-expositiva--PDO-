<?php

    include "../includes/db_connect.php";
    include "../src/User.php";
    include "../src/Auth.php";

    session_start();

    if($_SERVER['REQUEST_METHOD'] == "POST"){

        $user = new User($conn);
        $auth = new Auth();

        $loggedInUser = $user -> login($_POST['email'], $_POST['password']);
        if($loggedInUser){
            $auth -> loginUser($loggedInUser);
            header("Location: index.php");
        }else{
            echo "Login Falhou";
        }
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
    

    <form action="login.php" method="POST">

        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="password" placeholder="Senha" required>

        <button type="submit">Login</button>

    </form>
</body>
</html>