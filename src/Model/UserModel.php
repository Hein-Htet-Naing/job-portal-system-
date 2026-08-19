<?php

namespace Lupid\JobSeeker\Model;

use Lupid\JobSeeker\Config\Database;
use PDO;

class UserModel
{
      private $pdo;
      public int $userId;
      private string $email;
      private string $password;
      private string $userType;
      private int $status = 1;

      public function __construct()
      {
            $this->pdo = (new Database())->getPdo();
      }

      public function setUserData(array $data)
      {
            $this->email = trim($data['email'] ?? '');
            $this->password = password_hash(trim($data['password']) ?? '', PASSWORD_BCRYPT);
            $this->userType = $data['user_type'];
      }

      public function validateEmail(string $email)
      {
            $regex = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
            return preg_match($regex, $email);
      }

      public function validatePassword(string $password)
      {
            $regex = "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[!@#$%^&*]).{8,}$/";
            return preg_match($regex, $password);
      }
      //
      public function getUserId()
      {
            return $this->userId;
      }

      public function getuserType()
      {
            return $this->userType;
      }

      public function getuserEmail()
      {
            return $this->email;
      }
      //
      public function emailDuplicate()
      {
            $query = "SELECT COUNT(*) FROM users WHERE email = :email";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':email', $this->email);
            $stmt->execute();
            return $stmt->fetchColumn() > 0;
      }

      public function saveUser()
      {
            $query = "INSERT INTO users (email, password, user_type, is_active) 
             VALUES (:email, :password, :user_type, 1)";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':email', $this->email);
            $stmt->bindParam(':password', $this->password);
            $stmt->bindParam(':user_type', $this->userType);
            if ($stmt->execute()) {
                  $this->userId = $this->pdo->lastinsertId();
                  return true;
            }
            return false;
      }
   


      //for frogot password process
      public function getEmail(string $email)
      {
            $query = "SELECT email FROM users WHERE email = :email AND is_active = :status LIMIT 1 ";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':status', $this->status);
            $stmt->execute();
            return $stmt->Fetch(PDO::FETCH_ASSOC);
      }

      public function verifyOTP(string $email, string $otp)
      {
            $query = "SELECT id FROM users WHERE email = :email AND reset_otp = :otp AND otp_expires > NOW()";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':otp', $otp);
            $stmt->execute();
      }
      public function updateNewPassword(string $email, string $newPassword)
      {
            $query = "UPDATE users SET password = :password, reset_otp = NULL, otp_expires = NULL WHERE email = :email";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $newPassword);
            return $stmt->execute();
      }
}
