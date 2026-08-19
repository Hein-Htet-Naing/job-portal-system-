<?php

namespace Lupid\JobSeeker\Controller;

use Helper\HTTP;
use Lupid\JobSeeker\Model\UserModel;
use Lupid\JobSeeker\Model\ForgotPasswordModel;
use Helper\EmailHelper;

class ForgotPasswordController
{

      public function handle()
      {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                  $email = $_POST['email'] ?? "";
                  // var_dump($email);

                  $userModel = new UserModel();
                  $userEmail = $userModel->getEmail($email);
                  // var_dump($userEmail);
                  if (!$userEmail) {
                        $_SESSION['error'] = "Email does not exist!";
                        HTTP::redirect('View/Auth/forgotPassword.php');
                        return;
                  }
                  $forgotPasswordModel = new ForgotPasswordModel();

                  $forgotPasswordModel->setEmail($email);
                  $forgotPasswordModel->generateOTP();
                  $otp = $forgotPasswordModel->saveOTP();

                  // var_dump($otp);
                  if ($otp) {
                        if (EmailHelper::sendOTPEmail($email, $otp, "user")) {
                              $_SESSION['reset_email'] = $email;
                              $_SESSION['otp_sent_time'] = time();
                              $_SESSION['success'] = "OTP has been sent to your email.";
                              HTTP::redirect('View/Auth/otpVerificationPage.php');
                              return;
                        } else {
                              $_SESSION['error'] = "Failed to generate OTP. Please try again.";
                              HTTP::redirect('View/Auth/forgotPassword.php');
                              return;
                        }
                  }
            }
      }
}
