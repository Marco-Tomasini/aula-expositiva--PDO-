<?php

class User{

    private $conn;

    public function __construct($db)
    {
        $this -> conn = $db;
    }

    public function register($username, $email, $password){
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "insert into usuarios (nome, email, senha) VALUES (:username, :email, :password)";

        $stmt = $this -> conn->prepare($sql);

        $stmt -> bindParam(':username',$username);
        $stmt -> bindParam(':email',$email);
        $stmt -> bindParam(':password',$hash);

        return $stmt -> execute();
    }

    public function login($email, $password){
        $sql = "SELECT * FROM usuarios WHERE email = :email";


        $stmt = $this -> conn->prepare($sql);
        $stmt -> bindParam(':email',$email);
        $stmt -> execute();

        $user = $stmt -> fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password,$user['senha'])){
            return $user;
        }
        return false;
    }
}


?>