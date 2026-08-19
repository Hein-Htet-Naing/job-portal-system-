<?php
session_start();
$email = $_SESSION['reset_email'] ?? "";
$success = $_SESSION['success'] ?? "";
$error = $_SESSION['error'] ?? "";


?>

<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark | Verify OTP</title>
      <script src="https://cdn.tailwindcss.com"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
      <style>
            * {
                  font-family: 'Poppins', sans-serif;
            }

            .gradient-bg {
                  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }

            .card-shadow {
                  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            }

            .input-focus:focus {
                  border-color: #4f46e5;
                  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            }

            .alert-error {
                  background-color: #fee2e2;
                  border-color: #f87171;
                  color: #991b1b;
            }

            .alert-success {
                  background-color: #d1fae5;
                  border-color: #34d399;
                  color: #065f46;
            }

            .otp-input {
                  width: 60px;
                  height: 60px;
                  text-align: center;
                  font-size: 24px;
                  font-weight: bold;
            }

            .timer {
                  font-size: 14px;
                  color: #666;
            }
      </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">
      <!-- Navigation -->
      <?php require(__DIR__ . '/../../View/Component/header.php') ?>

      <!-- Main Content -->
      <main class="flex-1 flex items-center justify-center">
            <div class="max-w-md w-full mx-4">
                  <div class="text-center mb-10">
                        <h1 class="text-3xl font-bold text-gray-800 mb-3">Verify OTP</h1>
                        <p class="text-gray-600">Enter the 6-digit code sent to your email</p>
                        <p class="text-sm text-gray-500">Sent to: <?php echo htmlspecialchars($email); ?></p>
                  </div>

                  <!-- Error/Success Messages -->
                  <?php if ($error): ?>
                        <div class="mb-6 p-4 rounded-lg border alert-error">
                              <div class="flex items-center">
                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                    <span><?php echo htmlspecialchars($error); ?></span>
                              </div>
                        </div>
                  <?php endif;
                  unset($_SESSION['error']) ?>

                  <?php if ($success): ?>
                        <div class="mb-6 p-4 rounded-lg border alert-success">
                              <div class="flex items-center">
                                    <i class="fas fa-check-circle mr-3"></i>
                                    <span><?php echo htmlspecialchars($success); ?></span>
                              </div>
                        </div>
                  <?php endif;
                  unset($_SESSION['success']);
                  ?>

                  <!-- OTP Verification Card -->
                  <div class="bg-white rounded-xl card-shadow p-8">
                        <form method="POST" action="/../jobSeeker/src/EndPoint/OTPverificationProcess.php">
                              <div class="mb-8 text-center">
                                    <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-6">
                                          <i class="fas fa-mobile-alt text-white text-2xl"></i>
                                    </div>

                                    <p class="text-gray-600 mb-4">Enter the 6-digit verification code sent to your email address.</p>

                                    <!-- OTP Input -->
                                    <div class="flex justify-center space-x-3 mb-6">
                                          <?php for ($i = 1; $i <= 6; $i++): ?>
                                                <input type="text"
                                                      name="otp[]"
                                                      maxlength="1"
                                                      class="otp-input border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                      onkeyup="moveToNext(this, <?php echo $i; ?>)"
                                                      onkeydown="handleBackspace(this, <?php echo $i; ?>, event)"
                                                      data-index="<?php echo $i; ?>">
                                          <?php endfor; ?>
                                    </div>

                                    <!-- Hidden field for complete OTP -->
                                    <input type="hidden" name="otp" id="fullOtp">

                                    <!-- Timer -->
                                    <div class="mb-6">
                                          <p class="timer" id="timer">
                                                OTP expires in: <span id="countdown">10:00</span>
                                          </p>
                                    </div>
                              </div>

                              <div class="space-y-4">
                                    <button type="submit" name="verify"
                                          class="w-full gradient-bg text-white font-bold py-3 px-4 rounded-lg hover:opacity-90 transition duration-300">
                                          <i class="fas fa-check-circle mr-2"></i>Verify OTP
                                    </button>

                                    <div class="text-center">
                                          <p class="text-gray-600 mb-2">Didn't receive the code?</p>
                                          <button type="submit" name="resend"
                                                class="text-indigo-600 font-medium hover:text-indigo-800">
                                                <i class="fas fa-redo mr-1"></i>Resend OTP
                                          </button>
                                    </div>
                              </div>
                        </form>
                  </div>

                  <!-- Security Information -->
                  <div class="mt-8 p-6 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-start">
                              <i class="fas fa-exclamation-triangle text-yellow-500 mt-1 mr-3"></i>
                              <div>
                                    <h3 class="font-bold text-gray-800 mb-2">Important</h3>
                                    <ul class="text-gray-600 text-sm space-y-1">
                                          <li>• Do not share this OTP with anyone</li>
                                          <li>• OTP expires in 10 minutes</li>
                                          <li>• Make sure you have access to the email account</li>
                                          <li>• Check spam folder if you don't see the email</li>
                                    </ul>
                              </div>
                        </div>
                  </div>
            </div>
      </main>

      <!-- Footer -->
      <?php require(__DIR__ . '/../../View/Component/footer.php') ?>

      <!-- JavaScript for OTP Input and Timer -->
      <script>
            // Combine individual OTP inputs into full OTP
            document.querySelector('form').addEventListener('submit', function(e) {


                  const clickedButton = e.submitter?.name;
                  if (clickedButton === 'verify') {

                        const otpInputs = document.querySelectorAll('input[name="otp[]"]');

                        let fullOtp = '';

                        otpInputs.forEach(input => {
                              fullOtp += input.value;
                        });

                        document.getElementById('fullOtp').value = fullOtp;

                        // Validate OTP length
                        if (fullOtp.length !== 6) {
                              e.preventDefault();
                              alert('Please enter all 6 digits of the OTP');
                              return false;
                        }
                  }
            });

            // Auto-move to next input
            function moveToNext(current, index) {
                  if (current.value.length === 1 && index < 6) {
                        const nextInput = document.querySelector(`input[data-index="${index + 1}"]`);
                        nextInput.focus();
                  }

                  // Also auto-submit if all fields filled
                  const allInputs = document.querySelectorAll('input[name="otp[]"]');
                  let allFilled = true;
                  allInputs.forEach(input => {
                        if (input.value.length === 0) allFilled = false;
                  });

                  if (allFilled) {
                        // Auto-focus verify button
                        document.querySelector('button[name="verify"]').focus();
                  }
            }

            // Handle backspace
            function handleBackspace(current, index, event) {
                  if (event.key === 'Backspace' && current.value.length === 0 && index > 1) {
                        const prevInput = document.querySelector(`input[data-index="${index - 1}"]`);
                        prevInput.focus();
                        prevInput.value = ''; // Clear the previous input
                  }
            }

            // Timer countdown
            let timeLeft = 600; // 10 minutes in seconds
            const timerElement = document.getElementById('countdown');

            function updateTimer() {
                  const minutes = Math.floor(timeLeft / 60);
                  const seconds = timeLeft % 60;

                  timerElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

                  if (timeLeft > 0) {
                        timeLeft--;
                        setTimeout(updateTimer, 1000);
                  } else {
                        timerElement.textContent = "00:00";
                        timerElement.style.color = "#ef4444";
                        // Optionally disable verify button
                        document.querySelector('button[name="verify"]').disabled = true;
                  }
            }

            // Start timer when page loads
            document.addEventListener('DOMContentLoaded', function() {
                  updateTimer();
                  document.querySelector('input[data-index="1"]').focus();
            });
      </script>
</body>

</html>