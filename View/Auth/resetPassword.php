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
      <title>JobSpark | Reset Password</title>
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

            .password-strength {
                  height: 4px;
                  transition: all 0.3s;
            }

            .glass-nav {
                  background: rgba(255, 255, 255, 0.8);
                  backdrop-filter: blur(10px);
            }
      </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">
      <!-- Navigation -->
      <?php require(__DIR__ . '/../Component/header.php'); ?>

      <!-- Main Content -->
      <main class="flex-1 flex items-center justify-center mt-20">
            <div class="max-w-md w-full mx-4">
                  <div class="text-center mb-10">
                        <h1 class="text-3xl font-bold text-gray-800 mb-3">Reset Password</h1>
                        <p class="text-gray-600">Create a new password for your account</p>
                        <p class="text-sm text-gray-500">Account: <?php echo htmlspecialchars($email); ?></p>
                  </div>

                  <!-- Error/Success Messages -->
                  <?php if ($error): ?>
                        <div class="mb-6 p-4 rounded-lg border alert-error">
                              <div class="flex items-center">
                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                    <span><?php echo htmlspecialchars($error); ?></span>
                              </div>
                        </div>
                  <?php endif; ?>

                  <?php if ($success): ?>
                        <div class="mb-6 p-4 rounded-lg border alert-success">
                              <div class="flex items-center">
                                    <i class="fas fa-check-circle mr-3"></i>
                                    <span><?php echo htmlspecialchars($success); ?></span>
                              </div>
                        </div>
                  <?php endif; ?>

                  <!-- Reset Password Card -->
                  <div class="bg-white rounded-xl card-shadow p-8">
                        <form method="POST" action="/../jobSeeker/src/EndPoint/ResetPasswordProcess.php">
                              <div class="mb-8 text-center">
                                    <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-6">
                                          <i class="fas fa-lock text-white text-2xl"></i>
                                    </div>

                                    <p class="text-gray-600 mb-6">Please create a new secure password for your account.</p>

                                    <!-- Password Input -->
                                    <div class="mb-6">
                                          <label for="password" class="block text-gray-700 mb-2 font-medium">New Password</label>
                                          <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                      <i class="fas fa-lock text-gray-400"></i>
                                                </div>
                                                <input type="password"
                                                      id="password"
                                                      name="password"
                                                      required
                                                      class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                      placeholder="Enter new password"
                                                      onkeyup="checkPasswordStrength(this.value)">
                                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                                      <button type="button" class="text-gray-400 hover:text-gray-600 toggle-password" data-target="password">
                                                            <i class="fas fa-eye"></i>
                                                      </button>
                                                </div>
                                          </div>

                                          <!-- Password Strength Meter -->
                                          <div class="mt-2">
                                                <div class="flex space-x-1 mb-1">
                                                      <div id="strength-bar-1" class="password-strength flex-1 bg-gray-200 rounded"></div>
                                                      <div id="strength-bar-2" class="password-strength flex-1 bg-gray-200 rounded"></div>
                                                      <div id="strength-bar-3" class="password-strength flex-1 bg-gray-200 rounded"></div>
                                                      <div id="strength-bar-4" class="password-strength flex-1 bg-gray-200 rounded"></div>
                                                </div>
                                                <p id="strength-text" class="text-sm text-gray-600">Password strength</p>
                                          </div>
                                    </div>

                                    <!-- Confirm Password Input -->
                                    <div class="mb-6">
                                          <label for="confirm_password" class="block text-gray-700 mb-2 font-medium">Confirm New Password</label>
                                          <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                      <i class="fas fa-lock text-gray-400"></i>
                                                </div>
                                                <input type="password"
                                                      id="confirm_password"
                                                      name="confirm_password"
                                                      required
                                                      class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                      placeholder="Confirm new password">
                                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                                      <button type="button" class="text-gray-400 hover:text-gray-600 toggle-password" data-target="confirm_password">
                                                            <i class="fas fa-eye"></i>
                                                      </button>
                                                </div>
                                          </div>
                                          <div id="password-match" class="mt-2 text-sm"></div>
                                    </div>
                              </div>

                              <div class="space-y-4">
                                    <button type="submit"
                                          class="w-full gradient-bg text-white font-bold py-3 px-4 rounded-lg hover:opacity-90 transition duration-300">
                                          <i class="fas fa-save mr-2"></i>Reset Password
                                    </button>

                                    <div class="text-center">
                                          <a href="login.php" class="text-indigo-600 font-medium hover:text-indigo-800">
                                                <i class="fas fa-arrow-left mr-1"></i>Back to Login
                                          </a>
                                    </div>
                              </div>
                        </form>
                  </div>

                  <!-- Password Requirements -->
                  <div class="mt-8 p-6 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-start">
                              <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                              <div>
                                    <h3 class="font-bold text-gray-800 mb-2">Password Requirements</h3>
                                    <ul class="text-gray-600 text-sm space-y-1" id="requirements-list">
                                          <li id="req-length" class="text-gray-400">• At least 6 characters</li>
                                          <li id="req-uppercase" class="text-gray-400">• At least one uppercase letter</li>
                                          <li id="req-lowercase" class="text-gray-400">• At least one lowercase letter</li>
                                          <li id="req-number" class="text-gray-400">• At least one number</li>
                                          <li id="req-special" class="text-gray-400">• At least one special character</li>
                                    </ul>
                              </div>
                        </div>
                  </div>
            </div>
      </main>

      <!-- Footer -->
      <?php require(__DIR__ . '/../Component/footer.php'); ?>

      <script>
            // Toggle password visibility
            document.querySelectorAll('.toggle-password').forEach(button => {
                  button.addEventListener('click', function() {
                        const targetId = this.getAttribute('data-target');
                        const input = document.getElementById(targetId);
                        const icon = this.querySelector('i');

                        if (input.type === 'password') {
                              input.type = 'text';
                              icon.classList.remove('fa-eye');
                              icon.classList.add('fa-eye-slash');
                        } else {
                              input.type = 'password';
                              icon.classList.remove('fa-eye-slash');
                              icon.classList.add('fa-eye');
                        }
                  });
            });

            // Check password strength
            function checkPasswordStrength(password) {
                  let strength = 0;
                  const requirements = {
                        length: password.length >= 6,
                        uppercase: /[A-Z]/.test(password),
                        lowercase: /[a-z]/.test(password),
                        number: /[0-9]/.test(password),
                        special: /[^A-Za-z0-9]/.test(password)
                  };

                  // Update requirement indicators
                  document.getElementById('req-length').className = requirements.length ? 'text-green-600' : 'text-gray-400';
                  document.getElementById('req-uppercase').className = requirements.uppercase ? 'text-green-600' : 'text-gray-400';
                  document.getElementById('req-lowercase').className = requirements.lowercase ? 'text-green-600' : 'text-gray-400';
                  document.getElementById('req-number').className = requirements.number ? 'text-green-600' : 'text-gray-400';
                  document.getElementById('req-special').className = requirements.special ? 'text-green-600' : 'text-gray-400';

                  // Calculate strength
                  if (requirements.length) strength++;
                  if (requirements.uppercase) strength++;
                  if (requirements.lowercase) strength++;
                  if (requirements.number) strength++;
                  if (requirements.special) strength++;

                  // Update strength bars
                  const bars = ['strength-bar-1', 'strength-bar-2', 'strength-bar-3', 'strength-bar-4'];
                  const colors = ['#ef4444', '#f97316', '#eab308', '#22c55e'];
                  const texts = ['Very Weak', 'Weak', 'Medium', 'Strong', 'Very Strong'];

                  bars.forEach((barId, index) => {
                        const bar = document.getElementById(barId);
                        if (index < strength) {
                              bar.style.backgroundColor = colors[strength - 1];
                        } else {
                              bar.style.backgroundColor = '#e5e7eb';
                        }
                  });

                  document.getElementById('strength-text').textContent = `Password strength: ${texts[strength]}`;
                  document.getElementById('strength-text').className = `text-sm ${strength < 2 ? 'text-red-600' : strength < 4 ? 'text-yellow-600' : 'text-green-600'}`;
            }


            // Initialize on page load
            document.addEventListener('DOMContentLoaded', function() {
                  document.getElementById('password').focus();
            });
      </script>
</body>

</html>