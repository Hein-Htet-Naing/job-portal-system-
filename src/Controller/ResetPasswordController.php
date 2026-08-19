<?php


namespace Lupid\JobSeeker\Controller;

use Helper\EmailHelper;
use Helper\HTTP;
use Lupid\JobSeeker\Model\UserModel;

class ResetPasswordController
{
      public function handle()
      {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                  // Process the reset password form submission
                  $email = $_SESSION['reset_email'] ?? '';

                  foreach (['password', 'confirm_password'] as $fields) {
                        if (empty($_POST[$fields] or !isset($_POST[$fields]))) {
                              $_SESSION['error'] = "Please fill in all fields.";
                              HTTP::redirect('View/Auth/resetPassword.php');
                              return;
                        }
                  }
                  $newPassword = $_POST['password'] ?? '';
                  $confirmPassword = $_POST['confirm_password'] ?? '';

                  if ($newPassword !== $confirmPassword) {
                        $_SESSION['error'] = "Passwords do not match.";
                        HTTP::redirect('View/Auth/resetPassword.php');
                        return;
                  }

                  // Update password in the database
                  $userModel = new UserModel();
                  if (!$userModel->validatePassword($newPassword)) {
                        $_SESSION['error'] = "Invalid Password! Password must be at least 8 characters long, 
                  contain at least one uppercase letter, one lowercase letter, and one number.";
                        HTTP::redirect('View/Auth/resetPassword.php');
                        return;
                  };
                  $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
                  $updateSuccess = $userModel->updateNewPassword($email, $hashedPassword);
                  // var_dump($updateSuccess);

                  if ($updateSuccess) {
                        $_SESSION['success'] = "Password has been reset successfully. You can now log in.";
                        HTTP::redirect('View/Auth/login.php');
                        EmailHelper::sendPasswordResetConfirmation($email, "user");
                        return;
                  } else {
                        $_SESSION['error'] = "Failed to reset password. Please try again.";
                        HTTP::redirect('View/Auth/resetPassword.php');
                        return;
                  }
            } else {
                  // If not a POST request, redirect to reset password page
                  HTTP::redirect('View/Auth/resetPassword.php');
                  return;
            }
      }
}
