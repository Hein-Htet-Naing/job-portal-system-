<?php

require __DIR__ . '/../../vendor/autoload.php';

use Lupid\JobSeeker\Controller\PostJobController;

session_start();

$userId = $_SESSION['user']['id'];
try {
      $controller = new PostJobController();
      $controller->handle($userId);
} catch (Exception $e) {
      $_SESSION['error'] = "Error:" . $e->getMessage();
      var_dump($e->getMessage());
}
