<?php

namespace Helper;

session_start();

use Helper\HTTP;

class Auth
{
      static function isUser(): void
      {
            if (!$_SESSION['user']) {
                  $_SESSION['error'] = "Please login first.";
                  HTTP::redirect("View/Auth/login.php");
                  exit;
            }
      }

      static function checkUser(string $type): void
      {
            self::isUser();
            if ($type !== $_SESSION['user']['user_type']) {
                  $_SESSION['error'] = "Access Denied!";
                  HTTP::redirect("View/Auth/login.php");
                  exit;
            }
      }

      static function logout(): void
      {
            $_SESSION = [];
            session_destroy();
            HTTP::redirect("View/Auth/login.php");
            exit;
      }
}
