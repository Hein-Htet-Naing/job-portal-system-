<?php
require __DIR__ . '/../../vendor/autoload.php';

use Lupid\JobSeeker\Controller\CompanyPendingController;

session_start();

try {
      $controller = new CompanyPendingController();
      $controller->handle();
} catch (Exception $e) {
      $_SESSION['error'] = "Error:" . $e->getMessage();
      var_dump($e->getMessage());
}
