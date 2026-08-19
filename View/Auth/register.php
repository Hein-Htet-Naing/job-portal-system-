<?php
session_start();
$error = $_SESSION['error'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark | Register</title>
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

<body class="bg-gray-50 min-h-screen flex flex-col">
      <?php require(__DIR__ . '/../Component/header.php'); ?>

      <!-- Main Content -->
      <main class="flex-1 container mx-auto px-4 py-10 mt-10">
            <div class="max-w-4xl mx-auto relative">
                  <div class="text-center mb-10">
                        <h1 class="text-3xl font-bold text-gray-800 mb-3">Create Your Account</h1>
                        <p class="text-gray-600">Join JobSpark as a job seeker or company</p>
                  </div>

                  <!-- Error/Success Messages -->
                  <?php if (isset($error)): ?>
                        <div class="max-w-2xl mx-auto fixed transform left-1/2 -translate-x-1/2 mb-6 p-4 rounded-lg border alert-error">
                              <div class="flex items-center">
                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                    <span><?php echo htmlspecialchars($error); ?></span>
                              </div>
                        </div>
                  <?php endif;
                  unset($_SESSION['error']) ?>

                  <!-- <?php if ($success): ?>
                        <div class="max-w-2xl mx-auto mb-6 p-4 rounded-lg border alert-success">
                              <div class="flex items-center">
                                    <i class="fas fa-check-circle mr-3"></i>
                                    <span><?php echo htmlspecialchars($success); ?></span>
                              </div>
                        </div>
                  <?php endif; ?> -->

                  <!-- Registration Card -->
                  <div class="bg-white rounded-xl card-shadow p-8">
                        <form id="registerForm" method="POST" action="../../src/EndPoint/RegisterProcess.php">
                              <!-- Role Selection -->
                              <div class="mb-8">
                                    <label class="block text-gray-700 mb-4 font-medium text-lg">I want to join as:</label>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                          <label class="cursor-pointer">
                                                <input type="radio" name="user_type" value="jobseeker" class="hidden peer" checked>
                                                <div class="border-2 border-gray-300 rounded-xl p-6 text-center hover:border-indigo-400 transition-colors 
                                                duration-300 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 h-[16rem]">
                                                      <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                                                            <i class="fas fa-user text-white text-2xl"></i>
                                                      </div>
                                                      <h3 class="font-bold text-gray-800 text-xl mb-2">Job Seeker</h3>
                                                      <p class="text-gray-600 mb-4">Find your dream job from thousands of listings</p>
                                                      <div class="mt-4">
                                                            <span class="inline-block bg-blue-100 text-blue-800 text-sm font-medium px-4 py-1 rounded-full">Free</span>
                                                      </div>
                                                </div>
                                          </label>

                                          <label class="cursor-pointer">
                                                <input type="radio" name="user_type" value="company" class="hidden peer">
                                                <div class="border-2 border-gray-300 rounded-xl p-6 text-center hover:border-indigo-400 transition-colors 
                                                duration-300 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 h-[16rem]">
                                                      <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                                                            <i class="fas fa-building text-white text-2xl"></i>
                                                      </div>
                                                      <h3 class="font-bold text-gray-800 text-xl mb-2">Company</h3>
                                                      <p class="text-gray-600 mb-4">Post jobs and find the perfect candidates</p>
                                                      <div class="mt-4">
                                                            <span class="inline-block bg-purple-100 text-purple-800 text-sm font-medium px-4 py-1 rounded-full">Flexible Plans</span>
                                                      </div>
                                                </div>
                                          </label>
                                    </div>
                              </div>

                              <!-- Common Registration Fields -->
                              <div class="mb-6">
                                    <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Account Information</h3>

                                    <div class="mb-5">
                                          <label for="email" class="block text-gray-700 mb-2 font-medium">Email Address *</label>
                                          <input type="email" id="email" name="email" required
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                placeholder="you@example.com"
                                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5 relative">
                                          <!-- Password -->
                                          <div class="relative">
                                                <label for="password" class="block text-gray-700 mb-2 font-medium">Password *</label>
                                                <input type="password" id="password" name="password" required
                                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                      placeholder="Create a password (min. 6 characters)">

                                                <button type="button" onclick="togglePassword('password', this)"
                                                      class="absolute right-3 top-12 text-gray-500 focus:outline-none">
                                                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 
                                                                  8.268 2.943 9.542 7-1.274 4.057-5.065 
                                                                  7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                      </svg>
                                                </button>
                                          </div>

                                          <!-- Confirm Password -->
                                          <div class="relative">
                                                <label for="confirm_password" class="block text-gray-700 mb-2 font-medium">Confirm Password *</label>
                                                <input type="password" id="confirm_password" name="confirm_password" required
                                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                      placeholder="Confirm your password">

                                                <button type="button" onclick="togglePassword('confirm_password', this)"
                                                      class="absolute right-3 top-12 text-gray-500 focus:outline-none">
                                                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 
                                                                  8.268 2.943 9.542 7-1.274 4.057-5.065 
                                                                  7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                      </svg>
                                                </button>
                                          </div>
                                    </div>


                              </div>

                              <!-- Job Seeker Form Fields -->
                              <div id="jobseekerFields">
                                    <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Personal Information</h3>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                                          <div>
                                                <label for="first_name" class="block text-gray-700 mb-2 font-medium">First Name *</label>
                                                <input type="text" id="first_name" name="first_name"
                                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                      placeholder="John"
                                                      value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
                                          </div>
                                          <div>
                                                <label for="last_name" class="block text-gray-700 mb-2 font-medium">Last Name *</label>
                                                <input type="text" id="last_name" name="last_name"
                                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                      placeholder="Doe"
                                                      value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
                                          </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                                          <div>
                                                <label for="phone" class="block text-gray-700 mb-2 font-medium">Phone Number</label>
                                                <input type="tel" id="phone" name="phone"
                                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                      placeholder="+1 (555) 123-4567"
                                                      value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                                          </div>
                                          <div>
                                                <label for="location" class="block text-gray-700 mb-2 font-medium">Location</label>
                                                <input type="text" id="location" name="location"
                                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                      placeholder="City, Country"
                                                      value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>">
                                          </div>
                                    </div>
                              </div>

                              <!-- Company Form Fields (Initially Hidden) -->
                              <div id="companyFields" class="hidden">
                                    <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Company Information</h3>

                                    <div class="mb-5">
                                          <label for="company_name" class="block text-gray-700 mb-2 font-medium">Company Name *</label>
                                          <input type="text" id="company_name" name="company_name"
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                placeholder="Enter your company name"
                                                value="<?php echo htmlspecialchars($_POST['company_name'] ?? ''); ?>">
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                                          <div>
                                                <label for="contact_person" class="block text-gray-700 mb-2 font-medium">Contact Person *</label>
                                                <input type="text" id="contact_person" name="contact_person"
                                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                      placeholder="John Doe"
                                                      value="<?php echo htmlspecialchars($_POST['contact_person'] ?? ''); ?>">
                                          </div>
                                          <div>
                                                <label for="company_phone" class="block text-gray-700 mb-2 font-medium">Company Phone *</label>
                                                <input type="tel" id="company_phone" name="company_phone"
                                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                      placeholder="+1 (555) 123-4567"
                                                      value="<?php echo htmlspecialchars($_POST['company_phone'] ?? ''); ?>">
                                          </div>
                                    </div>

                                    <div class="mb-5">
                                          <label for="address" class="block text-gray-700 mb-2 font-medium">Company Address</label>
                                          <input type="text" id="address" name="address"
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                placeholder="123 Main Street"
                                                value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
                                          <div>
                                                <label for="city" class="block text-gray-700 mb-2 font-medium">City</label>
                                                <input type="text" id="city" name="city"
                                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                      placeholder="New York"
                                                      value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>">
                                          </div>
                                          <div>
                                                <label for="state" class="block text-gray-700 mb-2 font-medium">State/Province</label>
                                                <input type="text" id="state" name="state"
                                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                      placeholder="NY"
                                                      value="<?php echo htmlspecialchars($_POST['state'] ?? ''); ?>">
                                          </div>
                                          <div>
                                                <label for="country" class="block text-gray-700 mb-2 font-medium">Country</label>
                                                <input type="text" id="country" name="country"
                                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none"
                                                      placeholder="United States"
                                                      value="<?php echo htmlspecialchars($_POST['country'] ?? ''); ?>">
                                          </div>
                                    </div>

                                    <div class="mb-5">
                                          <label for="industry" class="block text-gray-700 mb-2 font-medium">Industry</label>
                                          <select id="industry" name="industry"
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus focus:outline-none">
                                                <option value="">Select Industry</option>
                                                <option value="Technology" <?php echo ($_POST['industry'] ?? '') == 'Technology' ? 'selected' : ''; ?>>Technology</option>
                                                <option value="Healthcare" <?php echo ($_POST['industry'] ?? '') == 'Healthcare' ? 'selected' : ''; ?>>Healthcare</option>
                                                <option value="Finance" <?php echo ($_POST['industry'] ?? '') == 'Finance' ? 'selected' : ''; ?>>Finance</option>
                                                <option value="Education" <?php echo ($_POST['industry'] ?? '') == 'Education' ? 'selected' : ''; ?>>Education</option>
                                                <option value="Manufacturing" <?php echo ($_POST['industry'] ?? '') == 'Manufacturing' ? 'selected' : ''; ?>>Manufacturing</option>
                                                <option value="Retail" <?php echo ($_POST['industry'] ?? '') == 'Retail' ? 'selected' : ''; ?>>Retail</option>
                                                <option value="Other" <?php echo ($_POST['industry'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                                          </select>
                                    </div>
                              </div>

                              <!-- Terms and Conditions -->
                              <div class="mt-8 mb-6">
                                    <label class="flex items-start">
                                          <input type="checkbox" id="terms" name="terms" required class="mt-1 mr-3 h-5 w-5 text-indigo-600 rounded">
                                          <span class="text-gray-700">I agree to the <a href="#" class="text-indigo-600 hover:text-indigo-800">Terms of Service</a> and <a href="#" class="text-indigo-600 hover:text-indigo-800">Privacy Policy</a>.</span>
                                    </label>
                              </div>

                              <button type="submit"
                                    class="w-full gradient-bg text-white font-bold py-3 px-4 rounded-lg hover:opacity-90 transition duration-300 mb-4">
                                    <i class="fas fa-user-plus mr-2"></i>Create Account
                              </button>

                              <div class="text-center">
                                    <p class="text-gray-600">Already have an account?
                                          <a href="login.php" class="text-indigo-600 font-medium hover:text-indigo-800">Sign in here</a>
                                    </p>
                              </div>
                        </form>
                  </div>

                  <!-- Registration Benefits -->
                  <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="text-center p-6 bg-white rounded-lg card-shadow">
                              <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-check-circle text-white text-xl"></i>
                              </div>
                              <h3 class="font-bold text-gray-800 text-lg mb-2">Verified Listings</h3>
                              <p class="text-gray-600">All job posts are reviewed by our admin team</p>
                        </div>

                        <div class="text-center p-6 bg-white rounded-lg card-shadow">
                              <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-lock text-white text-xl"></i>
                              </div>
                              <h3 class="font-bold text-gray-800 text-lg mb-2">Secure Platform</h3>
                              <p class="text-gray-600">Your data is protected with industry-standard security</p>
                        </div>

                        <div class="text-center p-6 bg-white rounded-lg card-shadow">
                              <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-headset text-white text-xl"></i>
                              </div>
                              <h3 class="font-bold text-gray-800 text-lg mb-2">24/7 Support</h3>
                              <p class="text-gray-600">Get help whenever you need it with our support team</p>
                        </div>
                  </div>
            </div>
      </main>

      <?php require(__DIR__ . '/../Component/footer.php'); ?>

      <!-- JavaScript -->
      <script>
            // Toggle between jobseeker and company forms
            const userTypeRadios = document.querySelectorAll('input[name="user_type"]');
            const jobseekerFields = document.getElementById('jobseekerFields');
            const companyFields = document.getElementById('companyFields');

            userTypeRadios.forEach(radio => {
                  radio.addEventListener('change', function() {
                        if (this.value === 'jobseeker') {
                              jobseekerFields.classList.remove('hidden');
                              companyFields.classList.add('hidden');

                              // Update required fields
                              document.getElementById('first_name').required = true;
                              document.getElementById('last_name').required = true;
                              document.getElementById('company_name').required = false;
                              document.getElementById('contact_person').required = false;
                              document.getElementById('company_phone').required = false;
                        } else {
                              jobseekerFields.classList.add('hidden');
                              companyFields.classList.remove('hidden');

                              // Update required fields
                              document.getElementById('first_name').required = false;
                              document.getElementById('last_name').required = false;
                              document.getElementById('company_name').required = true;
                              document.getElementById('contact_person').required = true;
                              document.getElementById('company_phone').required = true;
                        }
                  });
            });

            // Initialize form based on selected user type
            document.addEventListener('DOMContentLoaded', function() {
                  const selectedType = document.querySelector('input[name="user_type"]:checked').value;
                  if (selectedType === 'company') {
                        jobseekerFields.classList.add('hidden');
                        companyFields.classList.remove('hidden');

                        document.getElementById('first_name').required = false;
                        document.getElementById('last_name').required = false;
                        document.getElementById('company_name').required = true;
                        document.getElementById('contact_person').required = true;
                        document.getElementById('company_phone').required = true;
                  }
            });


            function togglePassword(fieldId, btn) {
                  const input = document.getElementById(fieldId);
                  const icon = btn.querySelector('svg');
                  if (input.type === "password") {
                        input.type = "text";
                        icon.setAttribute("stroke", "#1f2937"); // darker when active
                  } else {
                        input.type = "password";
                        icon.setAttribute("stroke", "#6b7280"); // lighter when hidden
                  }
            }
      </script>
</body>

</html>