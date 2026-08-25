<?php

namespace Model;

use Model\Connection;

use PDO;
use PDOException;

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Connection::getInstance();
    }

    /** 
     * Criar usuário
     * @param string $user_fullname Nome do usuário ou nickname
     * @param string $email email
     * @param string $password senha
     * @param mixed $profilePhoto foto de perfil (opcional)
     * @return bool Cadastro concluído com sucesso ou falha
     */

    public function registerUser(string $user_fullname, string $email, string $password, ?string $profilePhoto)
    {
        try {

            $sql = "INSERT INTO user(user_fullname, password, created_at, profile_photo) VALUES (:user_fullname, :email, :passowrd, NOW(), :profile_photo)";

            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":user_fullname", $user_fullname, PDO::PARAM_STR);
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            $stmt->bindParam(":password", $password, PDO::PARAM_STR);
            $stmt->bindParam(":profile_photo", $profilePhoto, PDO::PARAM_STR);



        } catch (PDOException $error) {
            error_log("Erro ao registrar usuário: " . $error->getMessage());
            return false;

        }
    }

    /**
     * Buscar usuário pelo email (login)
     * @param string $email E-mail cadastrado
     * @return array|bool Retorno com todas as informações do usuário caso credênciais corretas ou falha
     */

    public function getUserByEmail(string $email): array|bool
    {
        try {

            $sql = "SELECT * FROM user WHERE email = :email";

            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":email", $email, PDO::PARAM_STR);

            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $error) {
            error_log("Erro ao buscar usuário: " . $error->getMessage());
            return false;
        }
    }

    /**
     * Buscar nome, email e foto de usuário (pós-login)
     * @param int $id Identificador de usuário
     * @return array|bool Retorno com todas as informações do usuário caso credenciais correta ou falha 
     */

    public function getUserInfo(int $id): array|bool
    {
        try {
            $sql = "SELECT user_fullname, email, profile_photo FROM users WHERE id = :id";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $error) {
            error_log("Erro ao obter informações: " . $error->getMessage());
            return false;
        }

    }

}