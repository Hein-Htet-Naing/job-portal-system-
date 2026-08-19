<?php

namespace Lupid\JobSeeker\Model;

use Lupid\JobSeeker\Config\Database;
use PDO;

class LoginModel
{
      private $pdo;
      private string $email;


      public function __construct()
      {
            $this->pdo = (new Database)->getPdo();
      }

      public function setEmail(string $email)
      {
            $this->email = $email;
      }

      public function checkEmailExists()
      {
            $query = "SELECT id,email,user_type,password FROM users WHERE email = :email AND is_active = 1 LIMIT 1 ";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':email', $this->email);
            $stmt->execute();
            return $stmt->FETCH(PDO::FETCH_ASSOC);
      }
}
