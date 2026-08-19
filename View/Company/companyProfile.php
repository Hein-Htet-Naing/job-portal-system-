<?php
require __DIR__ . '/../../vendor/autoload.php';

use Helper\Auth;
use Lupid\JobSeeker\Model\ApplicationModel;
use Lupid\JobSeeker\Model\CompanyModel;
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


?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark | Company Profile</title>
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

            .sidebar-item.active i {
                  color: white;
            }

            .profile-tab.active {
                  border-bottom: 3px solid #667eea;
                  color: #667eea;
                  font-weight: 600;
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

            .logo-preview {
                  width: 120px;
                  height: 120px;
                  object-fit: cover;
                  border-radius: 12px;
            }

            .stat-card {
                  transition: transform 0.2s;
            }

            .stat-card:hover {
                  transform: translateY(-5px);
            }
      </style>
</head>

<body class="bg-gray-50">
      <div class="flex">
            <?php require(__DIR__ . "/sidebar.php") ?>
            <!-- Main Content -->
            <div class="flex-1 ml-72 overflow-y-auto">
                  <!-- Top Navigation -->
                  <div class="bg-white shadow-sm sticky top-0 z-10">
                        <div class="px-8 py-4 flex justify-between items-center">
                              <h1 class="text-2xl font-bold text-gray-800">Company Profile</h1>
                              <div class="flex items-center space-x-4">

                                    <?php if ($co_data['isVerified']): ?>
                                          <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full flex items-center">
                                                <i class="fas fa-check-circle mr-1"></i>Verified Account
                                          </span>
                                    <?php else: ?>
                                          <span class="bg-yellow-100 text-yellow-800 text-xs px-3 py-1 rounded-full flex items-center">
                                                <i class="fas fa-clock mr-1"></i>Verification Pending
                                          </span>
                                    <?php endif; ?>
                              </div>
                        </div>
                  </div>

                  <!-- Profile Content -->
                  <div class="px-8 py-6">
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

                        <!-- Profile Header -->
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl p-8 mb-8 text-white">
                              <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
                                    <!-- Logo Upload Area -->
                                    <div class="relative group">
                                          <div class="w-32 h-32 bg-white rounded-2xl flex items-center justify-center overflow-hidden">
                                                <?php if (!empty($co_data['logo_path'])): ?>
                                                      <img src="../../uploads/company/<?php echo htmlspecialchars($co_data['logo_path']); ?>"
                                                            alt="Company Logo"
                                                            class="w-full h-full object-fit p-2">
                                                <?php else: ?>
                                                      <i class="fas fa-building text-gray-400 text-5xl"></i>
                                                <?php endif; ?>
                                          </div>
                                          <button onclick="document.getElementById('logoUpload').click()"
                                                class="absolute inset-0 bg-black bg-opacity-50 rounded-2xl flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                                <i class="fas fa-camera text-white text-2xl"></i>
                                          </button>

                                          <form id="logoUploadForm" method="POST" action="/../jobSeeker/src/EndPoint/CompanyProfile.php" enctype="multipart/form-data" style="display: none;">
                                                <input type="hidden" name="action" value="upload_logo">
                                                <input type="file" id="logoUpload" name="logo" accept="image/*" onchange="this.form.submit()">
                                          </form>
                                    </div>

                                    <div class="flex-1 text-center md:text-left">
                                          <h2 class="text-3xl font-bold mb-2"><?php echo htmlspecialchars($co_data['company_name']); ?></h2>
                                          <p class="text-indigo-100 mb-4">
                                                <i class="fas fa-map-marker-alt mr-2"></i>
                                                <?php
                                                $location = [];
                                                if (!empty($co_data['city'])) $location[] = $co_data['city'];
                                                if (!empty($co_data['state'])) $location[] = $co_data['state'];
                                                if (!empty($co_data['country'])) $location[] = $co_data['country'];
                                                echo !empty($location) ? htmlspecialchars(implode(', ', $location)) : 'Location not set';
                                                ?>
                                          </p>
                                          <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                                                <div class="bg-white bg-opacity-20 rounded-lg px-4 py-2">
                                                      <span class="text-sm opacity-90">Industry</span>
                                                      <p class="font-bold"><?php echo htmlspecialchars($co_data['industry'] ?? 'Not specified'); ?></p>
                                                </div>
                                                <div class="bg-white bg-opacity-20 rounded-lg px-4 py-2">
                                                      <span class="text-sm opacity-90">Member Since</span>
                                                      <p class="font-bold"><?php echo date('M Y', strtotime($co_data['created_at'])); ?></p>
                                                </div>
                                          </div>
                                    </div>
                              </div>
                        </div>

                        <!-- Profile Tabs -->
                        <div class="bg-white rounded-xl card-shadow overflow-hidden">
                              <div class="border-b">
                                    <nav class="flex">
                                          <div class="profile-tab px-8 py-4 text-gray-600 hover:text-indigo-600 font-medium transition-colors>"
                                                data-tab="profile">
                                                <i class="fas fa-building mr-2"></i>Company Profile
                                          </div>
                                    </nav>
                              </div>

                              <!-- Tab Content -->
                              <div class="p-8">
                                    <!-- Company Profile Tab -->
                                    <div id="tab-profile" class="tab-content">
                                          <form method="POST" action="/../jobSeeker/src/EndPoint/CompanyProfile.php">
                                                <input type="hidden" name="action" value="update_profile">

                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                                      <div>
                                                            <label for="company_name" class="block text-gray-700 mb-2 font-medium">Company Name *</label>
                                                            <input type="text" id="company_name" name="company_name" required
                                                                  value="<?php echo htmlspecialchars($co_data['company_name']); ?>"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>
                                                      <!-- industry -->
                                                      <div>
                                                            <label for="industry" class="block text-gray-700 mb-2 font-medium">Industry</label>
                                                            <select id="industry" name="industry"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                                  <option value="">Select Industry</option>
                                                                  <option value="Technology" <?php echo ($co_data['industry'] ?? '') == 'Technology' ? 'selected' : ''; ?>>Technology</option>
                                                                  <option value="Healthcare" <?php echo ($co_data['industry'] ?? '') == 'Healthcare' ? 'selected' : ''; ?>>Healthcare</option>
                                                                  <option value="Finance" <?php echo ($co_data['industry'] ?? '') == 'Finance' ? 'selected' : ''; ?>>Finance</option>
                                                                  <option value="Education" <?php echo ($co_data['industry'] ?? '') == 'Education' ? 'selected' : ''; ?>>Education</option>
                                                                  <option value="Manufacturing" <?php echo ($co_data['industry'] ?? '') == 'Manufacturing' ? 'selected' : ''; ?>>Manufacturing</option>
                                                                  <option value="Retail" <?php echo ($co_data['industry'] ?? '') == 'Retail' ? 'selected' : ''; ?>>Retail</option>
                                                                  <option value="Construction" <?php echo ($co_data['industry'] ?? '') == 'Construction' ? 'selected' : ''; ?>>Construction</option>
                                                                  <option value="Real Estate" <?php echo ($co_data['industry'] ?? '') == 'Real Estate' ? 'selected' : ''; ?>>Real Estate</option>
                                                                  <option value="Transportation" <?php echo ($co_data['industry'] ?? '') == 'Transportation' ? 'selected' : ''; ?>>Transportation</option>
                                                                  <option value="Hospitality" <?php echo ($co_data['industry'] ?? '') == 'Hospitality' ? 'selected' : ''; ?>>Hospitality</option>
                                                                  <option value="Other" <?php echo ($co_data['industry'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                                                            </select>
                                                      </div>

                                                      <div>
                                                            <label for="contact_person" class="block text-gray-700 mb-2 font-medium">Contact Person *</label>
                                                            <input type="text" id="contact_person" name="contact_person" required
                                                                  value="<?php echo htmlspecialchars($co_data['contact_person']); ?>"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>

                                                      <div>
                                                            <label for="phone" class="block text-gray-700 mb-2 font-medium">Phone Number *</label>
                                                            <input type="tel" id="phone" name="company_phone" required
                                                                  value="<?php echo htmlspecialchars($co_data['phone']); ?>"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>

                                                      <div>
                                                            <label for="website" class="block text-gray-700 mb-2 font-medium">Website</label>
                                                            <input type="url" id="website" name="website"
                                                                  value="<?php echo htmlspecialchars($co_data['website'] ?? ''); ?>"
                                                                  placeholder="https://www.example.com"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>

                                                      <div>
                                                            <label for="address" class="block text-gray-700 mb-2 font-medium">Street Address</label>
                                                            <input type="text" id="address" name="address"
                                                                  value="<?php echo htmlspecialchars($co_data['address'] ?? ''); ?>"
                                                                  placeholder="123 Main Street"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>

                                                      <div>
                                                            <label for="city" class="block text-gray-700 mb-2 font-medium">City</label>
                                                            <input type="text" id="city" name="city"
                                                                  value="<?php echo htmlspecialchars($co_data['city'] ?? ''); ?>"
                                                                  placeholder="New York"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>

                                                      <div>
                                                            <label for="state" class="block text-gray-700 mb-2 font-medium">State/Province</label>
                                                            <input type="text" id="state" name="state"
                                                                  value="<?php echo htmlspecialchars($co_data['state'] ?? ''); ?>"
                                                                  placeholder="NY"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>

                                                      <div>
                                                            <label for="country" class="block text-gray-700 mb-2 font-medium">Country</label>
                                                            <select id="country" name="country"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                                  <option value="">Select Country</option>
                                                                  <option value="United States" <?php echo ($co_data['country'] ?? '') == 'United States' ? 'selected' : ''; ?>>United States</option>
                                                                  <option value="Canada" <?php echo ($co_data['country'] ?? '') == 'Canada' ? 'selected' : ''; ?>>Canada</option>
                                                                  <option value="United Kingdom" <?php echo ($co_data['country'] ?? '') == 'United Kingdom' ? 'selected' : ''; ?>>United Kingdom</option>
                                                                  <option value="Australia" <?php echo ($co_data['country'] ?? '') == 'Australia' ? 'selected' : ''; ?>>Australia</option>
                                                                  <option value="Germany" <?php echo ($co_data['country'] ?? '') == 'Germany' ? 'selected' : ''; ?>>Germany</option>
                                                                  <option value="France" <?php echo ($co_data['country'] ?? '') == 'France' ? 'selected' : ''; ?>>France</option>
                                                                  <option value="Japan" <?php echo ($co_data['country'] ?? '') == 'Japan' ? 'selected' : ''; ?>>Japan</option>
                                                                  <option value="Singapore" <?php echo ($co_data['country'] ?? '') == 'Singapore' ? 'selected' : ''; ?>>Singapore</option>
                                                                  <option value="Singapore" <?php echo ($co_data['country'] ?? '') == 'Myanmar' ? 'selected' : ''; ?>>Myanmar</option>
                                                                  <option value="Singapore" <?php echo ($co_data['country'] ?? '') == 'Thailand' ? 'selected' : ''; ?>>Thailand</option>
                                                            </select>
                                                      </div>
                                                </div>

                                                <div class="mb-6">
                                                      <label for="about" class="block text-gray-700 mb-2 font-medium">About Company</label>
                                                      <textarea id="about" name="about" rows="6"
                                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"
                                                            placeholder="Tell job seekers about your company, mission, culture, and what makes you unique..."><?php echo htmlspecialchars($co_data['about'] ?? ''); ?></textarea>
                                                      <p class="text-xs text-gray-500 mt-1">Maximum 2000 characters</p>
                                                </div>

                                                <div class="flex justify-end">
                                                      <button type="submit"
                                                            class="gradient-bg text-white font-bold py-3 px-8 rounded-lg hover:opacity-90 transition duration-300">
                                                            <i class="fas fa-save mr-2"></i>Save Changes
                                                      </button>
                                                </div>
                                          </form>
                                    </div>
                              </div>
                        </div>

                  </div>
            </div>
      </div>

      <script>
            // Logo upload preview
            document.getElementById('logoUpload').addEventListener('change', function(e) {
                  if (this.files && this.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                              // You can show preview here if needed
                              console.log('Logo selected');
                        }
                        reader.readAsDataURL(this.files[0]);
                  }
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                  document.querySelectorAll('.alert-success, .alert-error').forEach(alert => {
                        alert.style.transition = 'opacity 0.5s';
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 500);
                  });
            }, 5000);
      </script>
      <script src="js/messaege.js"></script>
</body>

</html>