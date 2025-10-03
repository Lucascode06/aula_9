<?php 

    include "../includes/db_connect.php";
    include "../src/User.php";
    include "../src/Auth.php";
    session_start();

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $user = new User($con);
    $currentUser = $user->getById($_SESSION['user_id']);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_perfil'])) {
        $targetDir = "../uploads/";
        $targetFile = $targetDir . basename($_FILES['foto_perfil']['name']);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Verifica se é uma imagem
        $check = getimagesize($_FILES['foto_perfil']['tmp_name']);
        if ($check !== false) {
            echo "ok " . $check["mime"] . ".";
            $uploadOk = 1;
        } else {
            echo "Não é uma imagem.";
            $uploadOk = 0;
        }

        // Verifica tamanho
        if ($_FILES['foto_perfil']['size'] > 500000) {
            echo "Arquivo muito grande.";
            $uploadOk = 0;
        }

        // Verifica extensão
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
            echo "Apenas JPG, JPEG & PNG são permitidos.";
            $uploadOk = 0;
        }

        if ($uploadOk == 0) {
            echo "Arquivo não foi enviado.";
        } else {
            if (move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $targetFile)) {
                echo "O arquivo " . htmlspecialchars(basename($_FILES['foto_perfil']['name'])) . " foi enviado.";
                $user->updateProfilePicture($_SESSION['user_id'], basename($_FILES['foto_perfil']['name']));
                header("Location: dashboard.php");
                exit();
            } else {
                echo "Erro ao enviar o arquivo.";
            }
        }
    }

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload de Imagem</title>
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
        .upload-container {
            background: rgba(30,30,30,0.95);
            padding: 40px 32px;
            border-radius: 14px;
            box-shadow: 0 6px 32px rgba(0,0,0,0.6);
            text-align: center;
            max-width: 350px;
            width: 100%;
        }
        h2 {
            margin-bottom: 24px;
        }
        input[type="file"] {
            margin: 16px 0;
            background: #222;
            color: #fff;
            border-radius: 8px;
            border: none;
            padding: 8px;
        }
        button {
            background: #00bfff;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 24px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 12px;
            transition: background 0.2s;
        }
        button:hover {
            background: #0080ff;
        }
        a {
            color: #00bfff;
            text-decoration: none;
            display: block;
            margin-top: 18px;
        }
    </style>
</head>
<body>
    <div class="upload-container">
        <h2>Enviar Foto de Perfil</h2>
        <form method="post" enctype="multipart/form-data" action="upload_imagem.php">
            <input type="file" name="foto_perfil" accept="image/png, image/jpeg, image/jpg" required><br>
            <button type="submit">Enviar</button>
        </form>
        <a href="dashboard.php">Voltar ao Dashboard</a>
    </div>
</body>
</html>