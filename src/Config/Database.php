<?php

namespace Lupid\JobSeeker\Config;

use PDO;
use PDOException;

class Database
{
      private  $host;
      private $user;
      private $password;
      private $dbname;
      private $pdo;

      public function __construct()
      {
            $this->host = getenv('DB_HOST') ?: 'localhost';
            $this->user = getenv('DB_USER') ?: 'root';
            $this->password = getenv('DB_PASSWORD') ?: '';
            $this->dbname = getenv('DB_NAME') ?: 'job_seeking';
      }


      protected function connect()
      {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->dbname;
            $options = [
                  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                  PDO::ATTR_EMULATE_PREPARES => false
            ];
            try {
                  $this->pdo = new PDO($dsn, $this->user, $this->password, $options);
                  return $this->pdo;
            } catch (PDOException $e) {
                  die("Connection failed:" . $e->getMessage());
            }
      }

      public function getPdo()
      {
            if (!$this->pdo) {
                  $this->connect();
            }
            return $this->pdo;
      }
}
