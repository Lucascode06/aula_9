<?php

    include "../includes/db_connect.php";
    include "../src/User.php";
    // Inclui a classe User
    session_start();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $user = new User($con);
        $user->register($_POST['name'], $_POST['email'], $_POST['password']);
        header("Location: login.php");
        exit();
    }

?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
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

    <form method="post" action = register.php class="container">

        <input type="text" name="name" placeholder="Nome" required><br>

        <input type="email" name="email" placeholder="Email" required><br>

        <input type="password" name="password" placeholder="Senha" required><br>
        
        <button type="submit">Registrar</button> 
        <br>
        <a href="index.php"><button type="button">Voltar para o início</button></a>

    
</body>
</html>