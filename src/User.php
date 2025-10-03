<?php 

    class User {
        private $con;

        public function __construct($db) {
            $this->con = $db;
        }



        public function register($name, $email, $password) {
            // Verifica se o email já existe
            $sqlCheck = "SELECT id FROM usuarios WHERE email = :email";
            $stmtCheck = $this->con->prepare($sqlCheck);
            $stmtCheck->bindParam(':email', $email);
            $stmtCheck->execute();
            if ($stmtCheck->fetch(PDO::FETCH_ASSOC)) {
                return ["error" => "Email já cadastrado!"];
            }
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (nome, email, senha_hash) VALUES (:nome, :email, :senha_hash)";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':nome', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':senha_hash', $hash);
            return $stmt->execute();
        }

        public function login($email, $password) {
            $sql = "SELECT * FROM usuarios WHERE email = :email";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['senha_hash'])) {
                return $user;
            } else {
                return false;
            }
        }

        public function getUserById($id) {
            $sql = "SELECT * FROM usuarios WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':id', $userId);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function getById($id) {
            $sql = "SELECT * FROM usuarios WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function updateProfilePicture($userId, $filename) {
            $sql = "UPDATE usuarios SET foo_perfil = :foo_perfil WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':foo_perfil', $filename);
            $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
            
            return $stmt->execute();
        }
    }
?>