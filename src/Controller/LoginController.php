<?php

namespace Lupid\JobSeeker\Controller;

use Helper\HTTP;
use Lupid\JobSeeker\Model\LoginModel;
use Lupid\JobSeeker\Model\CompanyModel;

class LoginController
{
      public  function handle()
      {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                  foreach (['email', 'password'] as $fields) {
                        if (empty($_POST[$fields])) {
                              if (empty($_POST[$fields])) {
                                    $_SESSION['error'] = $fields . 'is required!';
                                    HTTP::redirect('View/Auth/login.php');
                                    return;
                              }
                        }
                  }

                  $loginModel = new LoginModel();

                  $loginModel->setEmail($_POST['email']);
                  $user = $loginModel->checkEmailExists();
                  if (!$user) {
                        $_SESSION['error'] = 'Invalid Email!';
                        HTTP::redirect('View/Auth/login.php');
                        return;
                  }

                  if ($user && password_verify($_POST['password'], $user['password'])) {

                        switch ($user['user_type']) {
                              case 'admin':
                                    $_SESSION['user'] = [
                                          'id' => $user['id'],
                                          'user_type' => $user['user_type'],
                                          'email' => $user['email']
                                    ];
                                    HTTP::redirect('View/Admin/adminDashboard.php');
                                    break;
                              case 'jobseeker':
                                    $_SESSION['user'] = [
                                          'id' => $user['id'],
                                          'user_type' => $user['user_type'],
                                          'email' => $user['email']
                                    ];
                                    HTTP::redirect('View/JobSeeker/jobSeekerDashboard.php');
                                    break;
                              case 'company':
                                    $_SESSION['user'] = [
                                          'id' => $user['id'],
                                          'user_type' => $user['user_type'],
                                          'email' => $user['email']
                                    ];
                                    HTTP::redirect('View/Company/companyDashboard.php');
                                    break;
                        }
                  } else {
                        $_SESSION['error'] = 'Invalid email or password';
                        HTTP::redirect('View/Auth/login.php');
                        return;
                  }
            }
      }
}
