<?php
require __DIR__ . '/../../vendor/autoload.php';
session_start();

use Lupid\JobSeeker\Model\CompanyModel;
use Helper\Flash;

$success = Flash::get('success');
$error   = Flash::get('error');

$companyModel = new CompanyModel();

$userId = $_SESSION['user']['id'];
$user_type = $_SESSION['user']['user_type'];


$co_data = $companyModel->getCompanyData($userId);

if ($co_data) {
      $_SESSION['co_Id'] = $co_data['id'];
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark| Choose Subscription</title>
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

            .popular-plan {
                  position: relative;
                  overflow: hidden;
            }

            .popular-badge {
                  position: absolute;
                  top: 0;
                  right: 0;
                  background: #fbbf24;
                  color: #92400e;
                  padding: 6px 20px;
                  font-size: 0.75rem;
                  font-weight: 600;
                  transform: rotate(45deg) translateX(30px) translateY(-10px);
                  width: 140px;
                  text-align: center;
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
      <main class="flex-1 container mx-auto mt-16 px-4 py-10">
            <div class="max-w-6xl mx-auto">
                  <!-- Error/Success Messages -->
                  <?php if (isset($error)): ?>
                        <div class="max-w-2xl mx-auto mb-6 p-4 rounded-lg border alert-error">
                              <div class="flex items-center">
                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                    <span><?php echo htmlspecialchars($error); ?></span>
                              </div>
                        </div>
                  <?php endif; ?>

                  <?php if (isset($success)): ?>
                        <div class="max-w-2xl mx-auto mb-6 p-4 rounded-lg border alert-success">
                              <div class="flex items-center">
                                    <i class="fas fa-check-circle mr-3"></i>
                                    <span><?php echo htmlspecialchars($success); ?></span>
                              </div>
                        </div>
                  <?php endif; ?>

                  <div class="text-center mb-12">
                        <h1 class="text-3xl font-bold text-gray-800 mb-3">Choose Your Subscription Plan</h1>
                        <p class="text-gray-600 max-w-2xl mx-auto">Select the plan that best fits your company's needs. All plans include admin-reviewed job posts.</p>
                  </div>

                  <!-- Subscription Plans -->
                  <form method="POST" action="/../jobSeeker/src/EndPoint/SubscriptionProcess.php" class="max-w-4xl mx-auto">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                              <!-- Free Plan -->
                              <label class="cursor-pointer">
                                    <input type="radio" name="subscription_type" value="free" class="hidden peer">
                                    <div class="bg-white rounded-xl card-shadow p-8 flex flex-col h-full hover:border-2 hover:border-indigo-300 peer-checked:border-2 peer-checked:border-indigo-500">
                                          <div class="mb-6">
                                                <h3 class="text-xl font-bold text-gray-800 mb-2">Free</h3>
                                                <div class="flex items-baseline">
                                                      <span class="text-4xl font-bold text-gray-800">$0</span>
                                                      <span class="text-gray-600 ml-2">/month</span>
                                                </div>
                                                <p class="text-gray-600 text-sm mt-2">Perfect for small companies or testing the platform</p>
                                          </div>

                                          <ul class="space-y-3 mb-8 flex-1">
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>1 active job post</span>
                                                </li>
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>Basic company profile</span>
                                                </li>
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>Receive applications</span>
                                                </li>
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>Admin-reviewed posts</span>
                                                </li>
                                                <li class="flex items-center text-gray-400">
                                                      <i class="fas fa-times mr-3"></i>
                                                      <span>Advanced analytics</span>
                                                </li>
                                                <li class="flex items-center text-gray-400">
                                                      <i class="fas fa-times mr-3"></i>
                                                      <span>Priority support</span>
                                                </li>
                                          </ul>

                                          <div class="text-center py-3 border-2 border-gray-300 rounded-lg font-medium text-gray-700 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 ">
                                                Select Free Plan
                                          </div>
                                    </div>
                              </label>

                              <!-- Pro Plan (Popular) -->
                              <label class="cursor-pointer">
                                    <input type="radio" name="subscription_type" value="pro" class="hidden peer" checked>
                                    <div class="bg-white rounded-xl card-shadow p-8 flex flex-col h-full hover:border-2 hover:border-indigo-300 peer-checked:border-2 peer-checked:border-indigo-500 popular-plan">
                                          <div class="popular-badge">MOST POPULAR</div>
                                          <div class="mb-6">
                                                <h3 class="text-xl font-bold text-gray-800 mb-2">Pro</h3>
                                                <div class="flex items-baseline">
                                                      <span class="text-4xl font-bold text-gray-800">$49</span>
                                                      <span class="text-gray-600 ml-2">/month</span>
                                                </div>
                                                <p class="text-gray-600 text-sm mt-2">Best for growing companies with regular hiring needs</p>
                                          </div>

                                          <ul class="space-y-3 mb-8 flex-1">
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>20 active job posts</span>
                                                </li>
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>Enhanced company profile</span>
                                                </li>
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>Receive applications</span>
                                                </li>
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>Admin-reviewed posts</span>
                                                </li>
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>Basic analytics dashboard</span>
                                                </li>
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>Email support</span>
                                                </li>
                                          </ul>

                                          <div class="text-center py-3 border-2 border-gray-300 peer-checked:gradient-bg peer-checked:text-white rounded-lg font-medium peer-checked:opacity-100 opacity-90">
                                                Select Pro Plan
                                          </div>
                                    </div>
                              </label>

                              <!-- Pro Max Plan -->
                              <label class="cursor-pointer">
                                    <input type="radio" name="subscription_type" value="pro_max" class="hidden peer">
                                    <div class="bg-white rounded-xl card-shadow p-8 flex flex-col h-full hover:border-2 hover:border-indigo-300 peer-checked:border-2 peer-checked:border-indigo-500">
                                          <div class="mb-6">
                                                <h3 class="text-xl font-bold text-gray-800 mb-2">Pro Max</h3>
                                                <div class="flex items-baseline">
                                                      <span class="text-4xl font-bold text-gray-800">$99</span>
                                                      <span class="text-gray-600 ml-2">/month</span>
                                                </div>
                                                <p class="text-gray-600 text-sm mt-2">For enterprises with extensive hiring requirements</p>
                                          </div>

                                          <ul class="space-y-3 mb-8 flex-1">
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>50 active job posts</span>
                                                </li>
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>Premium company profile</span>
                                                </li>
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>Receive applications</span>
                                                </li>
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>Admin-reviewed posts</span>
                                                </li>
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>Advanced analytics dashboard</span>
                                                </li>
                                                <li class="flex items-center">
                                                      <i class="fas fa-check text-green-500 mr-3"></i>
                                                      <span>Priority 24/7 support</span>
                                                </li>
                                          </ul>

                                          <div class="text-center py-3 border-2 border-gray-300 rounded-lg font-medium text-gray-700 peer-checked:border-indigo-500 peer-checked:bg-indigo-50">
                                                Select Pro Max Plan
                                          </div>
                                    </div>
                              </label>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-center mb-12">
                              <button type="submit"
                                    class="gradient-bg text-white font-bold py-3 px-12 rounded-lg hover:opacity-90 transition duration-300 text-lg">
                                    Subscribe <i class="fas fa-arrow-right ml-2"></i>
                              </button>
                        </div>
                  </form>

                  <!-- Plan Comparison -->
                  <div class="bg-white rounded-xl card-shadow p-8 mb-12">
                        <h3 class="text-xl font-bold text-gray-800 mb-6">Plan Comparison</h3>
                        <div class="overflow-x-auto">
                              <table class="w-full">
                                    <thead>
                                          <tr class="border-b">
                                                <th class="text-left py-3 font-medium text-gray-700">Feature</th>
                                                <th class="text-center py-3 font-medium text-gray-700">Free</th>
                                                <th class="text-center py-3 font-medium text-gray-700">Pro</th>
                                                <th class="text-center py-3 font-medium text-gray-700">Pro Max</th>
                                          </tr>
                                    </thead>
                                    <tbody>
                                          <tr class="border-b">
                                                <td class="py-3 font-medium text-gray-700">Active Job Posts</td>
                                                <td class="text-center py-3">1</td>
                                                <td class="text-center py-3">20</td>
                                                <td class="text-center py-3">50</td>
                                          </tr>
                                          <tr class="border-b">
                                                <td class="py-3 font-medium text-gray-700">Admin Review</td>
                                                <td class="text-center py-3"><i class="fas fa-check text-green-500"></i></td>
                                                <td class="text-center py-3"><i class="fas fa-check text-green-500"></i></td>
                                                <td class="text-center py-3"><i class="fas fa-check text-green-500"></i></td>
                                          </tr>
                                          <tr class="border-b">
                                                <td class="py-3 font-medium text-gray-700">Application Management</td>
                                                <td class="text-center py-3"><i class="fas fa-check text-green-500"></i></td>
                                                <td class="text-center py-3"><i class="fas fa-check text-green-500"></i></td>
                                                <td class="text-center py-3"><i class="fas fa-check text-green-500"></i></td>
                                          </tr>
                                          <tr class="border-b">
                                                <td class="py-3 font-medium text-gray-700">Analytics Dashboard</td>
                                                <td class="text-center py-3"><i class="fas fa-times text-red-500"></i></td>
                                                <td class="text-center py-3">Basic</td>
                                                <td class="text-center py-3">Advanced</td>
                                          </tr>
                                          <tr>
                                                <td class="py-3 font-medium text-gray-700">Support</td>
                                                <td class="text-center py-3">Community</td>
                                                <td class="text-center py-3">Email</td>
                                                <td class="text-center py-3">Priority 24/7</td>
                                          </tr>
                                    </tbody>
                              </table>
                        </div>
                  </div>
            </div>
      </main>

      <!-- Footer -->
      <<?php require(__DIR__ . '/../Component/footer.php'); ?>
            </body>

</html>