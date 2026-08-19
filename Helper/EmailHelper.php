<?php

namespace Helper;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailHelper
{
    // Send OTP email
    public static function sendOTPEmail($to, $otp, $username = 'User')
    {
        $subject = "JobSpark - Password Reset OTP";
        $body = "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
                .otp-box { background: #ffffff; border: 2px dashed #667eea; padding: 20px; text-align: center; margin: 20px 0; font-size: 32px; font-weight: bold; color: #667eea; border-radius: 8px; }
                .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1 style='color: white; margin: 0;'>JobSpark</h1>
                </div>
                <div class='content'>
                    <h2>Password Reset Request</h2>
                    <p>Hello $username,</p>
                    <p>You have requested to reset your password. Use the OTP below to proceed:</p>
                    
                    <div class='otp-box'>$otp</div>
                    
                    <p><strong>This OTP is valid for 10 minutes only.</strong></p>
                    
                    <p>If you did not request this password reset, please ignore this email or contact support if you have concerns.</p>
                    
                    <div class='footer'>
                        <p>This is an automated email, please do not reply.</p>
                        <p>&copy; " . date('Y') . " JobConnect. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
        try {
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'jobspark359@gmail.com';
            $mail->Password = 'pclfhfmzwyjhqhyz';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('jobspark359@gmail.com', 'JobSpark');
            $mail->addAddress($to);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;

            return $mail->send();
        } catch (Exception $e) {
            error_log("Email error: " . $mail->ErrorInfo);
            return false;
        }
    }


    // Send password reset confirmation
    public static function sendPasswordResetConfirmation($to, $username = 'User')
    {
        $subject = "JobSpark - Password Reset Successful";

        $body = "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
                .success-icon { color: #10b981; font-size: 48px; text-align: center; margin: 20px 0; }
                .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1 style='color: white; margin: 0;'>JobConnect</h1>
                </div>
                <div class='content'>
                    <div class='success-icon'>✓</div>
                    <h2 style='text-align: center;'>Password Reset Successful</h2>
                    <p>Hello $username,</p>
                    <p>Your password has been successfully reset.</p>
                    <p>If you did not make this change, please contact our support team immediately.</p>
                    
                    <div style='background: #e0f2fe; padding: 15px; border-radius: 8px; margin: 20px 0;'>
                        <p><strong>Security Tips:</strong></p>
                        <ul>
                            <li>Use a strong, unique password</li>
                            <li>Never share your password with anyone</li>
                            <li>Enable two-factor authentication if available</li>
                            <li>Regularly update your password</li>
                        </ul>
                    </div>
                    
                    <div class='footer'>
                        <p>This is an automated email, please do not reply.</p>
                        <p>&copy; " . date('Y') . " JobSpark. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'jobspark359@gmail.com';
            $mail->Password = 'pclfhfmzwyjhqhyz';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('jobspark359@gmail.com', 'JobSpark');
            $mail->addAddress($to);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;

            return $mail->send();
        } catch (Exception $e) {
            error_log("Email error: " . $mail->ErrorInfo);
            return false;
        }
    }
}
