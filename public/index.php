<?php
    session_start();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
    </style>
</head>
<body>

    <div class="container">

        <?php if (isset($_SESSION['username'])):?>
            <p>Olá, <?php echo htmlspecialchars($_SESSION['username']); ?> </p>
        <?php else: ?>
            <h1>Bem vindo Crud</h1>
            <p>por favor faça seu <a href="login.php">Login</a> ou faça seu <a href="register.php">Registrar</a></p>
        <?php endif; ?>

    </div>
    
</body>
</html>