<?php

    include "../includes/db_connect.php";
    include "../src/User.php";
    include "../src/Auth.php";

    session_start();
    $auth = new Auth();
    $user = new User($conn);

    if(!$auth->isLoggedIn()){
        header("Location: login.php");
        exit();
    }

    $currentUser = $user->getUserById($_SESSION['user_id']);

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div>

        <h1>Bem-Vindo, 
        <?php echo htmlspecialchars($_SESSION['username']); ?>!
        </h1>

        <br><br>
        <img src="../uploads/<?php echo htmlspecialchars($currentUser['foto_perfil']); ?>" alt="Foto_Perfil" class="img-perfil">
        <br>
            <div>
                <a href="upload_foto.php">Trocar foto de Perfil</a>
                <br><br>
                <a href="logout.php">Sair</a>
                <br><br>
                <a href="index.php">Home</a>

            </div>
    </div>
    
</body>
</html>