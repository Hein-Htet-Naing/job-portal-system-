<?php
require __DIR__ . '/../../vendor/autoload.php';

use Lupid\JobSeeker\Controller\ForgotPasswordController;

date_default_timezone_set('Asia/Bangkok');
session_start();
try {

      $controller = new ForgotPasswordController();
      $controller->handle();
} catch (Exception $e) {
      $_SESSION['error'] = "Error:" . $e->getMessage();
      var_dump($e->getMessage());
}
