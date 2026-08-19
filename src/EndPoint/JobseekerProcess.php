<?php
date_default_timezone_set('Asia/Bangkok');
require __DIR__ . '/../../vendor/autoload.php';

use Lupid\JobSeeker\Controller\JobseekerProfileController;

session_start();

$userId = $_SESSION['user']['id'];
try {

      $controller = new JobseekerProfileController();
      $controller->handle($userId);
} catch (Exception $e) {
      $_SESSION['error'] = "Error:" . $e->getMessage();
      var_dump($e->getMessage());
}
