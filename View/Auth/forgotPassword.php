<?
session_abort();
$success = $_SESSION['success'] ?? "";
$error = $_SESSION['error'] ?? "";

?>

<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark | Forgot Password</title>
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
      </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">
      <!-- Navigation -->
      <nav class="bg-white shadow-md">
            <div class="container mx-auto px-4 py-3 flex justify-between items-center">
                  <div class="flex items-center space-x-2">
                        <a href="index.php" class="flex items-center space-x-2">
                              <div class="gradient-bg w-8 h-8 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-briefcase text-white text-lg"></i>
                              </div>
                              <span class="text-xl font-bold text-gray-800">JobConnect</span>
                        </a>
                  </div>
                  <div class="flex space-x-4">
                        <a href="index.php" class="text-gray-600 hover:text-indigo-600 font-medium">Home</a>
                        <a href="login.php" class="text-gray-600 hover:text-indigo-600 font-medium">Login</a>
                        <a href="register.php" class="text-gray-600 hover:text-indigo-600 font-medium">Register</a>
                  </div>
            </div>
      </nav>

      <!-- Main Content -->
      <main class="flex-1 flex items-center justify-center">
            <div class="max-w-md w-full mx-4">
                  <div class="text-center mb-10">
                        <h1 class="text-3xl font-bold text-gray-800 mb-3">Forgot Password</h1>
                        <p class="text-gray-600">Enter your email to reset your password</p>
                  </div>

                  <!-- Error/Success Messages -->
                  <?php if (isset($error)): ?>
                        <div class="mb-6 p-4 rounded-lg border alert-error">
                              <div class="flex items-center">
                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                    <span><?php echo htmlspecialchars($error); ?></span>
                              </div>
                        </div>
                  <?php endif;
                  unset($_SESSION['error']);
                  ?>

                  <?php if (isset($success)): ?>
                        <div class="mb-6 p-4 rounded-lg border alert-success">
                              <div class="flex items-center">
                                    <i class="fas fa-check-circle mr-3"></i>
                                    <span><?php echo htmlspecialchars($success); ?></span>
                              </div>
                        </div>
                  <?php endif;
                  unset($_SESSION['success']); ?>

                  <!-- Forgot Password Card -->
                  <div class="bg-white rounded-xl card-shadow p-8">
                        <form method="POST" action="/../jobSeeker/src/EndPoint/ForgotPassword.php">
                              <div class="mb-6">
                                    <div class="text-center mb-6">
                                          <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="fas fa-key text-white text-2xl"></i>
                                          </div>
                                          <p class="text-gray-600">We'll send a one-time password (OTP) to your email to reset your password.</p>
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
                                                      value="">
                                          </div>
                                    </div>
                              </div>

                              <button type="submit"
                                    class="w-full gradient-bg text-white font-bold py-3 px-4 rounded-lg hover:opacity-90 transition duration-300 mb-4">
                                    <i class="fas fa-paper-plane mr-2"></i>Send OTP
                              </button>

                              <div class="text-center">
                                    <p class="text-gray-600">Remember your password?
                                          <a href="login.php" class="text-indigo-600 font-medium hover:text-indigo-800">Sign in here</a>
                                    </p>
                              </div>
                        </form>
                  </div>

                  <!-- Security Information -->
                  <div class="mt-8 p-6 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-start">
                              <i class="fas fa-shield-alt text-blue-500 mt-1 mr-3"></i>
                              <div>
                                    <h3 class="font-bold text-gray-800 mb-2">Security Notice</h3>
                                    <ul class="text-gray-600 text-sm space-y-1">
                                          <li>• OTP will expire in 10 minutes</li>
                                          <li>• Do not share your OTP with anyone</li>
                                          <li>• JobConnect will never ask for your password via email</li>
                                          <li>• Limited to 3 attempts per hour for security</li>
                                    </ul>
                              </div>
                        </div>
                  </div>
            </div>
      </main>

      <!-- Footer -->
      <footer class="bg-gray-800 text-white py-8 mt-12">
            <div class="container mx-auto px-4">
                  <div class="flex flex-col md:flex-row justify-between items-center">
                        <div class="mb-6 md:mb-0">
                              <div class="flex items-center space-x-2 mb-2">
                                    <div class="gradient-bg w-8 h-8 rounded-lg flex items-center justify-center">
                                          <i class="fas fa-briefcase text-white text-lg"></i>
                                    </div>
                                    <span class="text-xl font-bold">JobConnect</span>
                              </div>
                              <p class="text-gray-400">Connecting talent with opportunities</p>
                        </div>

                        <div class="flex space-x-6">
                              <a href="#" class="text-gray-400 hover:text-white">Privacy Policy</a>
                              <a href="#" class="text-gray-400 hover:text-white">Terms of Service</a>
                              <a href="#" class="text-gray-400 hover:text-white">Contact Us</a>
                        </div>
                  </div>

                  <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400">
                        <p>&copy; 2026 JobConnect. All rights reserved.</p>
                  </div>
            </div>
      </footer>
</body>

</html>