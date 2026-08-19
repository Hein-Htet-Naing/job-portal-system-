<?php
require __DIR__ . '/../../vendor/autoload.php';

use Helper\Auth;
use Lupid\JobSeeker\Model\JobSeekerModel;
use Lupid\JobSeeker\Model\SkillModel;
use Helper\Flash;

//check if user is authenticated
Auth::checkUser('jobseeker');

$userId = $_SESSION['user']['id'];
$email = $_SESSION['user']['email'];
$success = Flash::get('success');
$error   = Flash::get('error');


$jobseekerModel = new JobSeekerModel();
$skillModel = new SkillModel();
$jobseeker = $jobseekerModel->getuserById($userId);

$skill = $skillModel->showJobseekerSkill($jobseeker['id']);
$skillNames = array_column($skill, 'name');
$jobseekerSkill = implode(',', $skillNames);

$full_name = $jobseeker['first_name'] . ' ' . $jobseeker['last_name'];



$active_tab = $_GET['tab'] ?? 'overview';
?>

<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark | My Profile</title>
      <script src="https://cdn.tailwindcss.com"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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

            .profile-preview {
                  width: 120px;
                  height: 120px;
                  object-fit: cover;
                  border-radius: 50%;
            }

            .skill-tag {
                  display: inline-block;
                  background: #e0e7ff;
                  color: #4338ca;
                  padding: 6px 16px;
                  border-radius: 9999px;
                  font-size: 14px;
                  margin: 4px;
                  cursor: pointer;
                  transition: all 0.2s;
            }

            .skill-tag:hover {
                  background: #c7d2fe;
            }

            .skill-tag.selected {
                  background: #4f46e5;
                  color: white;
            }

            .notification-badge {
                  background-color: #0a66c2;
                  color: white;
                  font-size: 12px;
                  padding: 2px 6px;
                  border-radius: 12px;
            }

            .stat-card {
                  transition: transform 0.2s;
            }

            .stat-card:hover {
                  transform: translateY(-5px);
            }

            .resume-card {
                  border: 2px dashed #d1d5db;
                  transition: all 0.3s;
            }

            .resume-card:hover {
                  border-color: #667eea;
                  background: #f5f3ff;
            }
      </style>
</head>

<body class="bg-gray-50">
      <div class="min-h-screen flex flex-col">
            <!-- Top Navigation -->
            <?php require("navigation.php") ?>
            <!-- Main Content -->
            <div class="flex-1 overflow-y-auto">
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

                        <!-- Profile Header with Picture -->
                        <div class="bg-white rounded-xl card-shadow p-8 mb-8">
                              <div class="flex flex-col md:flex-row items-center gap-8">
                                    <!-- Profile Picture -->
                                    <div class="relative group">
                                          <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-indigo-100">
                                                <?php if (!empty($jobseeker['profile_picture'])): ?>
                                                      <img src="../../uploads/jobseeker/profile/<?php echo htmlspecialchars($jobseeker['profile_picture']); ?>"
                                                            alt="Profile Picture"
                                                            class="w-full h-full object-cover">
                                                <?php else: ?>
                                                      <div class="w-full h-full gradient-bg flex items-center justify-center text-white text-4xl font-bold">
                                                            <?php echo strtoupper(substr($jobseeker['first_name'], 0, 1) . substr($jobseeker['last_name'], 0, 1)); ?>
                                                      </div>
                                                <?php endif; ?>
                                          </div>

                                          <!-- Upload Button -->
                                          <button onclick="document.getElementById('profilePictureUpload').click()"
                                                class="absolute bottom-0 right-0 bg-indigo-600 text-white p-2 rounded-full hover:bg-indigo-700 transition shadow-lg">
                                                <i class="fas fa-camera text-sm"></i>
                                          </button>

                                          <form id="profilePictureForm" method="POST" action="../../src/EndPoint/JobseekerProcess.php" enctype="multipart/form-data" style="display: none;">
                                                <input type="file" id="profilePictureUpload" name="profile_picture" accept="image/*" onchange="this.form.submit()">
                                          </form>
                                    </div>

                                    <!-- Profile Info -->
                                    <div class="flex-1 text-center md:text-left">
                                          <h2 class="text-3xl font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($full_name); ?></h2>
                                          <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($email); ?></p>

                                          <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                                                <div class="flex items-center text-gray-600">
                                                      <i class="fas fa-phone-alt mr-2 text-indigo-500"></i>
                                                      <span><?php echo !empty($jobseeker['phone']) ? htmlspecialchars($jobseeker['phone']) : 'Not provided'; ?></span>
                                                </div>
                                                <div class="flex items-center text-gray-600">
                                                      <i class="fas fa-map-marker-alt mr-2 text-indigo-500"></i>
                                                      <span><?php echo !empty($jobseeker['location']) ? htmlspecialchars($jobseeker['location']) : 'Location not set'; ?></span>
                                                </div>
                                                <div class="flex items-center text-gray-600">
                                                      <i class="fas fa-calendar mr-2 text-indigo-500"></i>
                                                      <span>Joined <?php echo date('M Y', strtotime($jobseeker['created_at'])); ?></span>
                                                </div>
                                          </div>
                                    </div>

                                    <!-- Profile Strength -->
                                    <div class="text-center md:text-right">
                                          <?php
                                          $completion = 0;
                                          $total_fields = 5;
                                          $completed = 0;

                                          if (!empty($jobseeker['first_name']) && !empty($jobseeker['last_name'])) $completed++;
                                          if (!empty($jobseeker['phone'])) $completed++;
                                          if (!empty($jobseeker['location'])) $completed++;
                                          if (!empty($jobseeker['resume_path'])) $completed++;
                                          if (!empty($jobseeker['profile_picture'])) $completed++;

                                          $completion = round(($completed / $total_fields) * 100);
                                          ?>
                                          <div class="mb-2">
                                                <span class="text-sm font-medium text-gray-600">Profile Strength</span>
                                                <span class="ml-2 text-lg font-bold text-indigo-600"><?php echo $completion; ?>%</span>
                                          </div>
                                          <div class="w-48 h-2 bg-gray-200 rounded-full overflow-hidden">
                                                <div class="h-full bg-indigo-600 rounded-full" style="width: <?php echo $completion; ?>%"></div>
                                          </div>
                                          <p class="text-xs text-gray-500 mt-2">
                                                <?php echo $completed; ?>/<?php echo $total_fields; ?> sections completed
                                          </p>
                                    </div>
                              </div>
                        </div>

                        <!-- Profile Tabs -->
                        <div class="bg-white rounded-xl card-shadow overflow-hidden">
                              <div class="border-b">
                                    <nav class="flex overflow-x-auto">
                                          <button onclick="showTab('personal')"
                                                class="profile-tab px-8 py-4 text-gray-600 hover:text-indigo-600 font-medium transition-colors whitespace-nowrap <?php echo $active_tab == 'personal' ? 'active' : ''; ?>"
                                                data-tab="personal">
                                                <i class="fas fa-user mr-2"></i>Personal Info
                                          </button>
                                          <button onclick="showTab('resume')"
                                                class="profile-tab px-8 py-4 text-gray-600 hover:text-indigo-600 font-medium transition-colors whitespace-nowrap <?php echo $active_tab == 'resume' ? 'active' : ''; ?>"
                                                data-tab="resume">
                                                <i class="fas fa-file-alt mr-2"></i>Resume
                                          </button>
                                          <button onclick="showTab('skills')"
                                                class="profile-tab px-8 py-4 text-gray-600 hover:text-indigo-600 font-medium transition-colors whitespace-nowrap <?php echo $active_tab == 'skills' ? 'active' : ''; ?>"
                                                data-tab="skills">
                                                <i class="fas fa-code mr-2"></i>Skills
                                          </button>
                                    </nav>
                              </div>

                              <div class="p-8">
                                    <!-- Personal Info Tab -->
                                    <div id="tab-personal" class="tab-content <?php echo $active_tab == 'personal' ? '' : 'hidden'; ?>">
                                          <form method="POST" action="../../src/EndPoint/JobseekerProcess.php">
                                                <input type="hidden" name="update_profile" value="1">

                                                <h3 class="text-lg font-bold text-gray-800 mb-6">Personal Information</h3>

                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                                      <div>
                                                            <label for="first_name" class="block text-gray-700 mb-2 font-medium">First Name *</label>
                                                            <input type="text" id="first_name" name="first_name" required
                                                                  value="<?php echo htmlspecialchars($jobseeker['first_name']); ?>"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>

                                                      <div>
                                                            <label for="last_name" class="block text-gray-700 mb-2 font-medium">Last Name *</label>
                                                            <input type="text" id="last_name" name="last_name" required
                                                                  value="<?php echo htmlspecialchars($jobseeker['last_name']); ?>"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>

                                                      <div>
                                                            <label for="email" class="block text-gray-700 mb-2 font-medium">Email Address</label>
                                                            <input type="email" id="email" value="<?php echo htmlspecialchars($email); ?>" disabled
                                                                  class="w-full px-4 py-3 bg-gray-100 border border-gray-300 rounded-lg cursor-not-allowed">
                                                            <p class="text-xs text-gray-500 mt-1">Email cannot be changed</p>
                                                      </div>

                                                      <div>
                                                            <label for="phone" class="block text-gray-700 mb-2 font-medium">Phone Number</label>
                                                            <input type="tel" id="phone" name="phone"
                                                                  value="<?php echo htmlspecialchars($jobseeker['phone'] ?? ''); ?>"
                                                                  placeholder="+1 (555) 123-4567"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>
                                                      <div>
                                                            <label for="education" class="block text-gray-700 mb-2 font-medium">Education</label>
                                                            <input type="tel" id="education" name="education"
                                                                  value="<?php echo htmlspecialchars($jobseeker['education'] ?? ''); ?>"
                                                                  placeholder="e.g., Bachelor of Science in Computer Science"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>
                                                      <div>
                                                            <label for="certifications" class="block text-gray-700 mb-2 font-medium">Certifications</label>
                                                            <input type="text" id="certifications" name="certifications"
                                                                  value="<?php echo htmlspecialchars($jobseeker['certifications'] ?? ''); ?>"
                                                                  placeholder="e.g. AWS Certified, PMP, Google Data Analytics"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>
                                                      <div>
                                                            <label for="languages" class="block text-gray-700 mb-2 font-medium">Languages</label>
                                                            <input type="text" id="languages" name="languages"
                                                                  value="<?php echo htmlspecialchars($jobseeker['languages'] ?? ''); ?>"
                                                                  placeholder="e.g. English, Spanish, French"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>
                                                      <div>
                                                            <label for="experience_level" class="block text-gray-700 mb-2 font-medium">Experience Level</label>
                                                            <select id="experience_level" name="experience_level"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">

                                                                  <?php
                                                                  $levels = ['Entry Level', 'Mid Level', 'Senior Level', 'Manager', 'Director'];
                                                                  $currentLevel = $jobseeker['experience_level'] ?? '';

                                                                  foreach ($levels as $level) {
                                                                        $selected = ($currentLevel === $level) ? 'selected' : '';
                                                                        echo "<option value=\"$level\" $selected>$level</option>";
                                                                  }
                                                                  ?>
                                                            </select>
                                                      </div>

                                                      <div class="md:col-span-2">
                                                            <label for="experience" class="block text-gray-700 mb-2 font-medium">Work Experience</label>
                                                            <textarea id="experience" name="experience" rows="4"
                                                                  placeholder="Describe your previous jobs, roles, and achievements..."
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"><?php echo htmlspecialchars($jobseeker['experience'] ?? ''); ?></textarea>
                                                      </div>
                                                      <div>
                                                            <label for="experience_years" class="block text-gray-700 mb-2 font-medium">
                                                                  Years of Experience
                                                            </label>

                                                            <select id="experience_years" name="experience_years"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">

                                                                  <?php
                                                                  $currentYears = $jobseeker['experience_years'] ?? '';

                                                                  echo '<option value="">Select Years</option>';

                                                                  for ($i = 0; $i <= 30; $i++) {
                                                                        $selected = ($currentYears == $i) ? 'selected' : '';
                                                                        echo "<option value=\"$i\" $selected>$i Years</option>";
                                                                  }
                                                                  ?>
                                                            </select>
                                                      </div>
                                                      <div>
                                                            <label for="expected_salary" class="block text-gray-700 mb-2 font-medium">Expected Salary</label>
                                                            <input type="tel" id="expected_salary" name="expected_salary"
                                                                  value="<?php echo htmlspecialchars($jobseeker['expected_salary'] ?? ''); ?>"
                                                                  placeholder="0000"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>

                                                      <div class="md:col-span-2">
                                                            <label for="location" class="block text-gray-700 mb-2 font-medium">Location</label>
                                                            <input type="text" id="location" name="location"
                                                                  value="<?php echo htmlspecialchars($jobseeker['location'] ?? ''); ?>"
                                                                  placeholder="City, State, Country"
                                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                                      </div>
                                                </div>

                                                <div class="flex justify-end">
                                                      <button type="submit"
                                                            class="gradient-bg text-white font-bold py-3 px-8 rounded-lg hover:opacity-90 transition duration-300">
                                                            <i class="fas fa-save mr-2"></i>Save Changes
                                                      </button>
                                                </div>
                                          </form>
                                    </div>

                                    <!-- Resume Tab -->
                                    <div id="tab-resume" class="tab-content <?php echo $active_tab == 'resume' ? '' : 'hidden'; ?>">
                                          <h3 class="text-lg font-bold text-gray-800 mb-6">Resume Management</h3>

                                          <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                                <!-- Current Resume -->
                                                <div>
                                                      <h4 class="font-medium text-gray-700 mb-4">Current Resume</h4>

                                                      <?php if (!empty($jobseeker['resume_path'])): ?>
                                                            <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center">
                                                                  <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                                        <i class="fas fa-file-pdf text-green-600 text-3xl"></i>
                                                                  </div>
                                                                  <h5 class="font-bold text-gray-800 mb-2">Resume Uploaded</h5>
                                                                  <p class="text-sm text-gray-600 mb-4">
                                                                        Uploaded: <?php echo date('M d, Y', filemtime('../../uploads/jobseeker/resume/' . $jobseeker['resume_path'])); ?>
                                                                  </p>
                                                                  <div class="flex justify-center space-x-3">
                                                                        <a href="../../uploads/jobseeker/resume/<?php echo htmlspecialchars($jobseeker['resume_path']); ?>" target="_blank"
                                                                              class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm">
                                                                              <i class="fas fa-eye mr-2"></i>View
                                                                        </a>
                                                                        <a href="../../uploads/jobseeker/resume/<?php echo htmlspecialchars($jobseeker['resume_path']); ?>" download
                                                                              class="px-4 py-2 border border-indigo-600 text-indigo-600 rounded-lg hover:bg-indigo-50 transition text-sm">
                                                                              <i class="fas fa-download mr-2"></i>Download
                                                                        </a>
                                                                  </div>
                                                            </div>
                                                      <?php else: ?>
                                                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 text-center">
                                                                  <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                                        <i class="fas fa-exclamation-triangle text-yellow-600 text-3xl"></i>
                                                                  </div>
                                                                  <h5 class="font-bold text-gray-800 mb-2">No Resume Uploaded</h5>
                                                                  <p class="text-sm text-gray-600">Upload your resume to increase your chances of getting hired</p>
                                                            </div>
                                                      <?php endif; ?>
                                                </div>

                                                <!-- Upload New Resume -->
                                                <div>
                                                      <h4 class="font-medium text-gray-700 mb-4">Upload New Resume</h4>

                                                      <form method="POST" action="../../src/EndPoint/JobseekerProcess.php" enctype="multipart/form-data" class="resume-card rounded-xl p-8 text-center">
                                                            <div class="mb-4">
                                                                  <i class="fas fa-cloud-upload-alt text-5xl text-gray-400"></i>
                                                            </div>
                                                            <h5 class="font-bold text-gray-800 mb-2">Drag & Drop or Click to Upload</h5>
                                                            <p class="text-sm text-gray-500 mb-4">Supported formats: PDF, DOC, DOCX (Max 5MB)</p>

                                                            <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" class="hidden" onchange="this.form.submit()">
                                                            <button type="button" onclick="document.getElementById('resume').click()"
                                                                  class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                                                  <i class="fas fa-upload mr-2"></i>Select File
                                                            </button>
                                                      </form>
                                                </div>
                                          </div>

                                          <!-- Resume Tips -->
                                          <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-6">
                                                <h4 class="font-bold text-gray-800 mb-3 flex items-center">
                                                      <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                                                      Resume Tips
                                                </h4>
                                                <ul class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm text-gray-600">
                                                      <li class="flex items-start">
                                                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                                            <span>Keep your resume updated with latest experience</span>
                                                      </li>
                                                      <li class="flex items-start">
                                                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                                            <span>Tailor your resume for each job application</span>
                                                      </li>
                                                      <li class="flex items-start">
                                                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                                            <span>Include relevant keywords from job descriptions</span>
                                                      </li>
                                                      <li class="flex items-start">
                                                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                                            <span>Use a clean, professional format</span>
                                                      </li>
                                                      <li class="flex items-start">
                                                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                                            <span>Proofread for errors before submitting</span>
                                                      </li>
                                                      <li class="flex items-start">
                                                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                                            <span>Include measurable achievements</span>
                                                      </li>
                                                </ul>
                                          </div>
                                    </div>

                                    <!-- Skills Tab -->
                                    <div id="tab-skills" class="tab-content <?php echo $active_tab == 'skills' ? '' : 'hidden'; ?>">
                                          <form method="POST" action="../../src/EndPoint/JobseekerProcess.php">
                                                <input type="hidden" name="update_skills" value="1">

                                                <h3 class="text-lg font-bold text-gray-800 mb-4">Your Skills</h3>
                                                <p class="text-gray-600 mb-6">Add skills that match your expertise. This helps employers find you for relevant positions.</p>

                                                <!-- Add Skills -->
                                                <div class="mb-6">
                                                      <label class="block text-gray-700 mb-3 font-medium">Skills</label>

                                                      <input type="text"
                                                            id="skillsInput"
                                                            name="skills"
                                                            value="<?php echo htmlspecialchars($jobseekerSkill ?? ''); ?>"
                                                            placeholder="Type skills separated by commas (e.g. PHP, Laravel, MySQL)"
                                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">

                                                      <p class="text-sm text-gray-500 mt-2">
                                                            Separate skills with commas.
                                                      </p>
                                                </div>

                                                <div class="flex justify-end">
                                                      <button type="submit"
                                                            class="gradient-bg text-white font-bold py-3 px-8 rounded-lg hover:opacity-90 transition duration-300">
                                                            <i class="fas fa-save mr-2"></i>Save Skills
                                                      </button>
                                                </div>
                                          </form>
                                    </div>
                              </div>
                        </div>

                        <!-- Profile Completion Tips -->
                        <?php if ($completion < 100): ?>
                              <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-xl p-6">
                                    <h4 class="font-bold text-gray-800 mb-3 flex items-center">
                                          <i class="fas fa-exclamation-circle text-yellow-500 mr-2"></i>
                                          Complete Your Profile
                                    </h4>
                                    <div class="space-y-2">
                                          <?php if (empty($jobseeker['phone'])): ?>
                                                <div class="flex items-center justify-between">
                                                      <span class="text-gray-600">Add your phone number</span>
                                                      <a href="#personal" onclick="showTab('personal')" class="text-indigo-600 hover:text-indigo-800 text-sm">Add Now →</a>
                                                </div>
                                          <?php endif; ?>
                                          <?php if (empty($jobseeker['location'])): ?>
                                                <div class="flex items-center justify-between">
                                                      <span class="text-gray-600">Set your location</span>
                                                      <a href="#personal" onclick="showTab('personal')" class="text-indigo-600 hover:text-indigo-800 text-sm">Add Now →</a>
                                                </div>
                                          <?php endif; ?>
                                          <?php if (empty($jobseeker['resume_path'])): ?>
                                                <div class="flex items-center justify-between">
                                                      <span class="text-gray-600">Upload your resume</span>
                                                      <a href="#resume" onclick="showTab('resume')" class="text-indigo-600 hover:text-indigo-800 text-sm">Upload Now →</a>
                                                </div>
                                          <?php endif; ?>
                                          <?php if (empty($jobseeker['profile_picture'])): ?>
                                                <div class="flex items-center justify-between">
                                                      <span class="text-gray-600">Add a profile picture</span>
                                                      <button onclick="document.getElementById('profilePictureUpload').click()" class="text-indigo-600 hover:text-indigo-800 text-sm">Add Now →</button>
                                                </div>
                                          <?php endif; ?>
                                    </div>
                              </div>
                        <?php endif; ?>
                  </div>
            </div>
      </div>

      <script>
            // Tab switching
            function showTab(tabName) {
                  // Update URL without reload
                  const url = new URL(window.location);
                  url.searchParams.set('tab', tabName);
                  window.history.pushState({}, '', url);

                  // Hide all tab contents
                  document.querySelectorAll('.tab-content').forEach(tab => {
                        tab.classList.add('hidden');
                  });

                  document.getElementById('tab-' + tabName).classList.remove('hidden');

                  document.querySelectorAll('.profile-tab').forEach(tab => {
                        tab.classList.remove('active');
                  });

                  document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');
            }


            // File upload preview
            document.getElementById('profilePictureUpload').addEventListener('change', function(e) {
                  if (this.files && this.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                              console.log('Profile picture selected');
                        }
                        reader.readAsDataURL(this.files[0]);
                  }
            });

            // Delete account confirmation
            function confirmDelete() {
                  if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
                        if (confirm('All your data will be permanently deleted. Type "DELETE" to confirm.')) {
                              window.location.href = 'delete-account.php';
                        }
                  }
            }
      </script>
      <script src="../js/message.js "> </script>
</body>

</html>