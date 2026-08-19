
<?php
require __DIR__ . '/../../vendor/autoload.php';

use Lupid\JobSeeker\Controller\CompanyApplicationController;

session_start();

$userId = $_SESSION['user']['id'];
try {
      $controller = new CompanyApplicationController();
      $controller->handle();
} catch (Exception $e) {
      $_SESSION['error'] = "Error:" . $e->getMessage();
      var_dump($e->getMessage());
}
