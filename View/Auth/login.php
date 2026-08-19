<?php
require __DIR__ . "/../../vendor/autoload.php";
session_start();

use Helper\Flash;

$success = Flash::get('success');
$error   = Flash::get('error');

?>

<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark | Login</title>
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

            .glass-nav {
                  background: rgba(255, 255, 255, 0.8);
                  backdrop-filter: blur(10px);
            }
      </style>
</head>

<body class="font-sans bg-gradient-to-b from-indigo-50 to-white min-h-screen flex flex-col">
      <!-- Navigation -->
      <?php require(__DIR__ . '/../Component/header.php') ?>

      <!-- Main Content -->
      <main class="flex-1 container mx-auto mt-16 px-4 py-8">
            <div class="max-w-md mx-auto">
                  <div class="text-center mb-4">
                        <h1 class="text-3xl font-bold text-gray-800 mb-3">Welcome Back</h1>
                        <p class="text-gray-600">Sign in to your JobConnect account</p>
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

                  <!-- Login Card -->
                  <div class="bg-white rounded-xl card-shadow p-8">
                        <form id="loginForm" method="POST" action="/../jobSeeker/src/EndPoint/LoginProcess.php">
                              <div class="mb-6">
                                    <label class="block text-gray-700 mb-3 font-medium text-center text-2xl font-bold">Login Form</label>
                              </div>

                              <div class="mb-5">
                                    <label for="email" class="block text-gray-700 mb-2 font-medium">Email Address</label>
                                    <div class="relative">
                                          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <i class="fas fa-envelope text-gray-400"></i>
                                          </div>
                                          <input type="email" id="email" name="email" required
                                                class="w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                placeholder="you@example.com"
                                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                                    </div>
                              </div>

                              <div class="mb-6">
                                    <label for="password" class="block text-gray-700 mb-2 font-medium">Password</label>
                                    <div class="relative">
                                          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <i class="fas fa-lock text-gray-400"></i>
                                          </div>
                                          <input type="password" id="password" name="password" required
                                                class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                placeholder="Enter your password">
                                          <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                                <button type="button" class="text-gray-400 hover:text-gray-600" id="togglePassword">
                                                      <i class="fas fa-eye"></i>
                                                </button>
                                          </div>
                                    </div>
                                    <div class="text-right mt-2">
                                          <a href="forgotPassword.php" class="text-sm text-indigo-600 hover:text-indigo-800">Forgot Password?</a>
                                    </div>
                              </div>

                              <button type="submit"
                                    class="w-full gradient-bg text-white font-bold py-3 px-4 rounded-lg hover:opacity-90 transition duration-300 mb-6">
                                    <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                              </button>

                              <div class="text-center">
                                    <p class="text-gray-600">Don't have an account?
                                          <a href="register.php" class="text-indigo-600 font-medium hover:text-indigo-800">Create one now</a>
                                    </p>
                              </div>
                        </form>
                  </div>

                  <!-- Features -->
                  <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center p-4">
                              <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-search text-white text-xl"></i>
                              </div>
                              <h3 class="font-bold text-gray-800">Find Jobs</h3>
                              <p class="text-gray-600 text-sm mt-1">Thousands of opportunities</p>
                        </div>

                        <div class="text-center p-4">
                              <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-briefcase text-white text-xl"></i>
                              </div>
                              <h3 class="font-bold text-gray-800">Post Jobs</h3>
                              <p class="text-gray-600 text-sm mt-1">Find the perfect candidates</p>
                        </div>

                        <div class="text-center p-4">
                              <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-shield-alt text-white text-xl"></i>
                              </div>
                              <h3 class="font-bold text-gray-800">Safe & Secure</h3>
                              <p class="text-gray-600 text-sm mt-1">Verified job listings</p>
                        </div>
                  </div>
            </div>
      </main>

      <!-- Footer -->
      <?php require(__DIR__ . '/../Component/footer.php') ?>

      <!-- JavaScript -->
      <script>
            const togglePasswordBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            togglePasswordBtn.addEventListener('click', function() {
                  const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                  passwordInput.setAttribute('type', type);

                  const icon = this.querySelector('i');
                  if (type === 'password') {
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                  } else {
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                  }
            });
      </script>
</body>

</html>