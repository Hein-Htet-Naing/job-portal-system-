<?php
require __DIR__ . '/../../vendor/autoload.php';

use Lupid\JobSeeker\Controller\LoginController;

session_start();
try {

      $controller = new LoginController();
      $controller->handle();
} catch (Exception $e) {
      $_SESSION['error'] = "Error:" . $e->getMessage();
      var_dump($e->getMessage());
}
