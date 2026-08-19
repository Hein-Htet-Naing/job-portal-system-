
<?php
require __DIR__ . '/../../vendor/autoload.php';

use Lupid\JobSeeker\Controller\JobApprovalController;

session_start();

try {
      $controller = new JobApprovalController();
      $controller->handle();
} catch (Exception $e) {
      $_SESSION['error'] = "Error:" . $e->getMessage();
      var_dump($e->getMessage());
}
