<?php 

    include "../includes/db_connect.php";
    include "../src/User.php";
    include "../src/Auth.php";

    session_start();

    $auth = new Auth();
    $user = new User($con);

    if (!$auth -> isLoggedIn()) {
        header("Location: login.php");
        exit();
    }

    $currentUser = $user->getById($_SESSION['user_id']);

?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            background: #111;
            color: #fff;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .dashboard-container {
            background: rgba(30,30,30,0.95);
            padding: 48px 36px;
            border-radius: 16px;
            box-shadow: 0 6px 32px rgba(0,0,0,0.6);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        h1 {
            font-size: 2rem;
            margin-bottom: 24px;
        }
        .dashboard-links {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-top: 24px;
        }
        a {
            color: #00bfff;
            background: #222;
            padding: 12px 0;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.2s;
        }
        a:hover {
            background: #00bfff;
            color: #111;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h1>Bem vindo, <?php echo $currentUser ? htmlspecialchars($currentUser['nome']) : 'Usuário'; ?>!</h1>
        <br><br>
        <?php if ($currentUser && !empty($currentUser['foo_perfil'])): ?>
            <img src="../uploads/<?php echo htmlspecialchars($currentUser['foo_perfil']); ?>" alt="Foto de perfil" style="max-width:120px;border-radius:50%;">
        <?php else: ?>
            <img src="../uploads/neycalvo.webp" alt="Foto padrão" style="max-width:120px;border-radius:50%;">
        <?php endif; ?>

        <div class="dashboard-links">
            <a href="upload_imagem.php">Upload de Imagem</a>
            <a href="logout.php">Sair</a>
            <a href="index.php">Voltar ao Início</a>
        </div>
    </div>
</body>
</html>