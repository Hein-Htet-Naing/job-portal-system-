<?php

namespace Lupid\JobSeeker\Controller;

use Helper\HTTP;
use Lupid\JobSeeker\Model\ForgotPasswordModel;
use Helper\EmailHelper;

class OTPverificationController
{

      public function handle()
      {
            // Check OTP expiration (10 minutes)
            if (isset($_SESSION['otp_sent_time'])) {
                  $otpAge = time() - $_SESSION['otp_sent_time'];
                  if ($otpAge > 600) {
                        unset($_SESSION['reset_email']);
                        unset($_SESSION['otp_sent_time']);
                        HTTP::redirect('View/Auth/forgotPassword.php?error=OTP+expired.+Please+request+a+new+one.');
                        return;
                  }
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                  $email = $_SESSION['reset_email'];
                  $ForgotPasswordModel = new ForgotPasswordModel();
                  if (isset($_POST['resend'])) {
                        $ForgotPasswordModel->setEmail($email);
                        $ForgotPasswordModel->generateOTP();
                        $otp = $ForgotPasswordModel->saveOTP();

                        if ($otp) {
                              EmailHelper::sendOTPEmail($email, $otp, "user");
                              $_SESSION['success'] = "OTP has been sent to your email.";
                              $_SESSION['otp_sent_time'] = time();
                        }
                  } else if (isset($_POST['verify'])) {
                        $email = $_SESSION['reset_email'];
                        $otp = $_POST['otp'] ?? "";

                        var_dump($otp);
                        var_dump($email);
                        var_dump($ForgotPasswordModel->verifyOTP($email, $otp));
                        if ($ForgotPasswordModel->verifyOTP($email, $otp)) {
                              $_SESSION['success'] = "OTP verified Successfully. You can now reset your password.";

                              HTTP::redirect('View/Auth/resetPassword.php');
                              return;
                        } else {
                              $_SESSION['error'] = "Invalid or expired OTP. Please try again.";
                              HTTP::redirect('View/Auth/forgotPassword.php');
                              return;
                        }
                  }
            }
      }
}
