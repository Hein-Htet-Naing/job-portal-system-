<?php

namespace Lupid\JobSeeker\Model;

use Lupid\JobSeeker\Config\Database;
use PDO;

class ForgotPasswordModel
{
      private $pdo;
      private string $email;
      private string $otp;
      private string $expiryTime;
      private int $status = 1;
      public function __construct()
      {
            $this->pdo = (new Database())->getPdo();
      }

      public function setEmail(string $Email)
      {
            $this->email = $Email;
      }

      public function generateOTP()
      {
            $this->otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $this->clearPreviousOTP();
            $this->expiryTime = date("Y-m-d H:i:s", strtotime("+10 minutes"));
      }

      public function saveOTP()
      {
            $query = "UPDATE users SET reset_otp = :otp, otp_expires=:expiry WHERE email= :email";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':otp', $this->otp);
            $stmt->bindParam(':expiry', $this->expiryTime);
            $stmt->bindParam(':email', $this->email);
            if ($stmt->execute()) {
                  return $this->otp;
            };
      }
      private function clearPreviousOTP()
      {
            $query = "UPDATE users SET reset_otp = NULL, otp_expires = NULL WHERE email= :email";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':email', $this->email);
            $stmt->execute();
      }

      public function verifyOTP(string $email, string $otp)
      {
            $query = "SELECT reset_otp FROM users WHERE email= :email 
            AND reset_otp = :otp 
            AND otp_expires > NOW() 
            AND is_active = :status
            LIMIT 1";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':otp', $otp);
            $stmt->bindParam(':status', $this->status);

            if ($stmt->execute()) {
                  return $stmt->fetch(PDO::FETCH_ASSOC);
            };
            return false;
      }
}
