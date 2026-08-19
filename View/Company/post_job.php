<?php
require __DIR__ . '/../../vendor/autoload.php';

use Helper\Auth;
use Helper\SubscriptionHelper;
use Lupid\JobSeeker\Model\CompanyModel;
use  Lupid\JobSeeker\Model\ApplicationModel;
use Helper\Flash;
//check if user is authenticated
Auth::checkUser('company');
$success = Flash::get('success');
$error   = Flash::get('error');

//fetch company data 
$userId = $_SESSION['user']['id'];
$companyModel = new CompanyModel();
$applicationModel = new ApplicationModel();
$co_data = $companyModel->getCompanyData($userId);
$jobCount = $co_data['job_post_count'];

// check subscription
SubscriptionHelper::checkSubscriptionStatus($co_data['id']);

?>


<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark | Post New Job</title>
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

            .sidebar-item.active {
                  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                  color: white;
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

<body class="bg-gray-50">
      <div class="flex h-screen overflow-hidden">
            <!-- Sidebar (same as dashboard) -->
            <?php require(__DIR__ . "/sidebar.php") ?>

            <!-- Main Content -->
            <div class="flex-1 ml-72 overflow-y-auto">
                  <div class="bg-white shadow-sm sticky top-0 z-10">
                        <div class="px-8 py-5 flex justify-between items-center">
                              <h1 class="text-2xl font-bold text-gray-800">Post New Job</h1>
                              <div class="flex items-center space-x-4">
                                    <span class="text-sm text-gray-600"><?php echo htmlspecialchars($co_data['company_name']); ?></span>
                              </div>
                        </div>
                  </div>

                  <div class="px-8 py-6 max-w-4xl mx-auto">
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


                        <div class="bg-white rounded-xl card-shadow p-8">
                              <form method="POST" action="../../src/EndPoint/PostJobProcess.php">
                                    <div class="space-y-6">
                                          <!-- Basic Information -->
                                          <div>
                                                <h2 class="text-lg font-bold text-gray-800 mb-4">Basic Information</h2>
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                                      <div class="col-span-2">
                                                            <label for="title" class="block text-gray-700 mb-2 font-medium">Job Title *</label>
                                                            <input type="text" id="title" name="title" required
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"
                                                                  placeholder="e.g. Senior PHP Developer">
                                                      </div>

                                                      <div>
                                                            <label for="job_type" class="block text-gray-700 mb-2 font-medium">Job Type *</label>
                                                            <select id="job_type" name="job_type" required
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                                  <option value="">Select Job Type</option>
                                                                  <option value="full_time">Full Time</option>
                                                                  <option value="part_time">Part Time</option>
                                                                  <option value="contract">Contract</option>
                                                                  <option value="internship">Internship</option>
                                                                  <option value="remote">Remote</option>
                                                            </select>
                                                      </div>

                                                      <div>
                                                            <label for="experience_level" class="block text-gray-700 mb-2 font-medium">Experience Level *</label>
                                                            <select id="experience_level" name="experience_level" required
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                                  <option value="">Select Level</option>
                                                                  <option value="entry">Entry Level</option>
                                                                  <option value="mid">Mid Level</option>
                                                                  <option value="senior">Senior Level</option>
                                                                  <option value="executive">Executive</option>
                                                            </select>
                                                      </div>

                                                      <div>
                                                            <label for="location" class="block text-gray-700 mb-2 font-medium">Location *</label>
                                                            <input type="text" id="location" name="location" required
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"
                                                                  placeholder="e.g. New York, NY or Remote">
                                                      </div>
                                                </div>
                                          </div>

                                          <!-- Salary Information -->
                                          <div class="pt-6 border-t">
                                                <h2 class="text-lg font-bold text-gray-800 mb-4">Salary Information</h2>
                                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                                      <div class="col-span-1">
                                                            <label for="salary_currency" class="block text-gray-700 mb-2 font-medium">Currency</label>
                                                            <select id="salary_currency" name="salary_currency"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                                  <option value="USD">USD</option>
                                                                  <option value="EUR">EUR</option>
                                                                  <option value="GBP">GBP</option>
                                                                  <option value="CAD">CAD</option>
                                                                  <option value="AUD">AUD</option>
                                                                  <option value="MMK">MMK</option>
                                                            </select>
                                                      </div>

                                                      <div>
                                                            <label for="salary_min" class="block text-gray-700 mb-2 font-medium">Minimum Salary</label>
                                                            <input type="number" id="salary_min" name="salary_min"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"
                                                                  placeholder="50000">
                                                      </div>

                                                      <div>
                                                            <label for="salary_max" class="block text-gray-700 mb-2 font-medium">Maximum Salary</label>
                                                            <input type="number" id="salary_max" name="salary_max"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"
                                                                  placeholder="80000">
                                                      </div>

                                                      <div class="col-span-1 flex items-end pb-3">
                                                            <label class="flex items-center">
                                                                  <input name="negotiable" type="checkbox" id="negotiable" class="mr-2 h-5 w-5 text-indigo-600 rounded">
                                                                  <span class="text-gray-700">Negotiable</span>
                                                            </label>
                                                      </div>
                                                </div>
                                          </div>

                                          <!-- Job Description -->
                                          <div class="pt-6 border-t">
                                                <h2 class="text-lg font-bold text-gray-800 mb-4">Job Description</h2>
                                                <div class="space-y-4">
                                                      <div>
                                                            <label for="description" class="block text-gray-700 mb-2 font-medium">Job Description *</label>
                                                            <textarea id="description" name="description" rows="4" required
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"
                                                                  placeholder="Describe the role, responsibilities, and what the candidate will be doing..."></textarea>
                                                      </div>

                                                      <div>
                                                            <label for="requirements" class="block text-gray-700 mb-2 font-medium">Requirements & Qualifications *</label>
                                                            <textarea id="requirements" name="requirements" rows="4" required
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"
                                                                  placeholder="List the required skills, experience, education, etc..."></textarea>
                                                            <p class="text-xs text-gray-500 mt-1">Use bullet points for better readability</p>
                                                      </div>
                                                </div>
                                          </div>

                                          <!-- Terms and Submit -->
                                          <div class="pt-6 border-t">
                                                <div class="flex items-start mb-6">
                                                      <input type="checkbox" id="terms" required class="mt-1 mr-3 h-5 w-5 text-indigo-600 rounded">
                                                      <label for="terms" class="text-gray-700">
                                                            I confirm that all information provided is accurate and I agree to the
                                                            <a href="#" class="text-indigo-600 hover:text-indigo-800">Job Posting Guidelines</a>.
                                                      </label>
                                                </div>

                                                <div class="flex space-x-4 w-1/3">
                                                      <button type="submit"
                                                            class="flex-1 gradient-bg text-white font-bold py-3 px-4 rounded-lg hover:opacity-90 transition duration-300 ">
                                                            <i class="fas fa-paper-plane mr-2"></i>Post Job
                                                      </button>
                                                      <a href="dashboard.php"
                                                            class="px-6 py-3 border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 transition duration-300">
                                                            Cancel
                                                      </a>
                                                </div>
                                          </div>
                                    </div>
                              </form>
                        </div>

                        <!-- Tips Box -->
                        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-6">
                              <h3 class="font-bold text-gray-800 mb-3 flex items-center">
                                    <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                                    Tips for a Great Job Post
                              </h3>
                              <ul class="space-y-2 text-gray-600 text-sm">
                                    <li class="flex items-start">
                                          <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                          <span><strong>Clear title:</strong> Use specific job titles that candidates search for</span>
                                    </li>
                                    <li class="flex items-start">
                                          <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                          <span><strong>Detailed description:</strong> Clearly explain the role and responsibilities</span>
                                    </li>
                                    <li class="flex items-start">
                                          <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                          <span><strong>Requirements:</strong> List must-haves vs nice-to-haves</span>
                                    </li>
                                    <li class="flex items-start">
                                          <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                          <span><strong>Salary range:</strong> Including salary increases application rates</span>
                                    </li>
                                    <li class="flex items-start">
                                          <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                          <span><strong>Company culture:</strong> Briefly describe your work environment</span>
                                    </li>
                              </ul>
                        </div>
                  </div>
            </div>
      </div>
      <script src="js/messaege.js"></script>
</body>

</html>