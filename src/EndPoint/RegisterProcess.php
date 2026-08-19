<?php
require __DIR__ . '/../../vendor/autoload.php';

use Lupid\JobSeeker\Controller\RegisterController;

session_start();
try {
      $controller = new RegisterController();
      $controller->handle();
} catch (Exception $e) {
      $_SESSION['error'] = "Error:" . $e->getMessage();
      var_dump($e->getMessage());
}
