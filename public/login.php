<?php

    include "../includes/db_connect.php";
    include "../src/User.php";
    include "../src/Auth.php";

    session_start();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $user = new User($con);
    
        $loggedInUser = $user->login($_POST['email'], $_POST['password']);

        if ($loggedInUser) {
            $auth = new Auth();
            $auth->loginuser($loggedInUser);
            header("Location: dashboard.php");
        } else {
            echo "login falhou";
        }
    }

?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            background: #000;
            color: #fff;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: rgba(30,30,30,0.9);
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.5);
            text-align: center;
        }
        a {
            color: #00bfff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        input, button {
            padding: 10px;
            border-radius: 6px;
            border: none;
            margin: 8px 0;
            width: 80%;
            font-size: 1rem;
        }
        button {
            background: #00bfff;
            color: #fff;
            cursor: pointer;
            transition: background 0.2s;
        }
        button:hover {
            background: #0080ff;
        }
    </style>
</head>
<body>

    <form method="post" action="login.php" class="container">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Senha" required><br>
        <button type="submit">Entrar</button>
        <br>
        <a href="index.php"><button type="button">Voltar para o início</button></a>

    
</body>
</html>