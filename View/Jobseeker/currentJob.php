<?php
require __DIR__ . '/../../vendor/autoload.php';

use Helper\Auth;
use Lupid\JobSeeker\Model\JobSeekerModel;
use Lupid\JobSeeker\Model\JobListingModel;
use Lupid\JobSeeker\Model\ApplicationModel;
use Helper\Flash;

//check if user is authenticated
Auth::checkUser('jobseeker');

$userId = $_SESSION['user']['id'];
$email = $_SESSION['user']['email'];
$success = Flash::get('success');
$error   = Flash::get('error');


$jobseekerModel = new JobSeekerModel();
$jobListingModel = new JobListingModel();



$jobseeker = $jobseekerModel->getuserById($userId);
$jobseekerId = $jobseeker['id'];
$has_applied = false;
$application_status = null;

$applicationModel = new ApplicationModel();
if (isset($_GET['jobId'])) {
      $jobId = $_GET['jobId'] ?? "";
}
$application = $applicationModel->checkUserApplication($userId, $jobId);
if ($application) {
      $has_applied = true;
      $application_status = $application['status'];
}

$job = $jobListingModel->getCurrentJob($jobId);
?>


<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark| <?php echo htmlspecialchars($job['title']); ?></title>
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

            .linkedin-blue {
                  background-color: #0a66c2;
            }

            .linkedin-bg {
                  background-color: #f3f2ef;
            }

            .card-shadow {
                  box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.08), 0 2px 4px rgba(0, 0, 0, 0.05);
            }

            .hover-shadow:hover {
                  box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.08), 0 4px 8px rgba(0, 0, 0, 0.1);
            }

            .status-badge {
                  padding: 4px 12px;
                  border-radius: 16px;
                  font-size: 12px;
                  font-weight: 500;
            }

            .job-header-bg {
                  background: linear-gradient(to right, #f9fafb, #ffffff);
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

            .notification-badge {
                  background-color: #0a66c2;
                  color: white;
                  font-size: 12px;
                  padding: 2px 6px;
                  border-radius: 12px;
            }

            .status-badge {
                  padding: 4px 12px;
                  border-radius: 16px;
                  font-size: 12px;
                  font-weight: 500;
            }

            .job-card:hover {
                  border-color: #0a66c2;
            }
      </style>
</head>

<body class="linkedin-bg">
      <?php require("navigation.php") ?>


      <!-- Main Content -->
      <main class="max-w-7xl mx-auto px-4 py-6">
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
            <!-- Breadcrumb -->
            <div class="mb-4 text-sm text-gray-600">
                  <a href="jobseekerDashboard.php" class="hover:text-indigo-600">Home</a>
                  <i class="fas fa-chevron-right mx-2 text-xs"></i>
                  <a href="jobs.php" class="hover:text-indigo-600">Jobs</a>
                  <i class="fas fa-chevron-right mx-2 text-xs"></i>
                  <span class="text-gray-800"><?php echo htmlspecialchars($job['title']); ?></span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                  <!-- Left Column - Job Details -->
                  <div class="lg:col-span-8">
                        <!-- Job Header Card -->
                        <div class="bg-white rounded-lg card-shadow p-6 mb-4">
                              <div class="flex flex-col md:flex-row md:items-start md:justify-between">
                                    <div class="flex items-start space-x-4">
                                          <!-- Company Logo -->
                                          <div class="w-25 h-25 bg-gray-100 object-cover rounded-lg flex items-center justify-center overflow-hidden">
                                                <?php if (!empty($job['logo_path'])): ?>
                                                      <img src="../../uploads/company/<?php echo htmlspecialchars($job['logo_path']); ?>" alt="<?php echo htmlspecialchars($jobs['company_name']); ?>"
                                                            class="w-full h-full object-cover">
                                                <?php else: ?>
                                                      <i class="fas fa-building text-gray-400 text-3xl"></i>
                                                <?php endif; ?>
                                          </div>

                                          <div>
                                                <h1 class="text-2xl md:text-3xl font-bold text-gray-800"><?php echo htmlspecialchars($job['title']); ?></h1>
                                                <div class="flex items-center mt-2 space-x-2">
                                                      <a href="jobs-profile.php?id=<?php echo $job['company_id']; ?>" class="text-lg text-indigo-600 hover:text-indigo-800 font-medium">
                                                            <?php echo htmlspecialchars($job['title']); ?>
                                                      </a>
                                                      <?php if ($job['isVerified']): ?>
                                                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full flex items-center">
                                                                  <i class="fas fa-check-circle mr-1"></i>Verified
                                                            </span>
                                                      <?php endif; ?>
                                                </div>

                                                <div class="flex flex-wrap items-center gap-4 mt-3 text-sm text-gray-600">
                                                      <span>
                                                            <i class="fas fa-map-marker-alt mr-1 text-indigo-600"></i>
                                                            <?php echo htmlspecialchars($job['location']); ?>
                                                      </span>
                                                      <span>
                                                            <i class="fas fa-briefcase mr-1 text-indigo-600"></i>
                                                            <?php echo str_replace('_', ' ', ucfirst($job['job_type'])); ?>
                                                      </span>
                                                      <?php if ($job['salary_min'] && $job['salary_max']): ?>
                                                            <span>
                                                                  <i class="fas fa-dollar-sign mr-1 text-indigo-600"></i>
                                                                  <?php echo number_format($job['salary_min']); ?> - <?php echo number_format($job['salary_max']); ?>
                                                                  <?php echo $job['salary_currency']; ?>/year
                                                            </span>
                                                      <?php endif; ?>
                                                      <span>
                                                            <i class="fas fa-clock mr-1 text-indigo-600"></i>
                                                            Posted
                                                            <?php echo date('M d', strtotime($job['created_at'])); ?>
                                                      </span>
                                                      <span>
                                                            <i class="fas fa-calendar-times text-red-500"></i>
                                                            Job Closed
                                                            <?php echo date('M d', strtotime($job['expiry_date'])); ?>
                                                      </span>
                                                </div>
                                          </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex mt-4 md:mt-0 space-x-2">
                                          <?php if ($has_applied): ?>
                                                <div class="px-6 py-3 bg-green-100 text-green-700 rounded-lg font-medium flex items-center">
                                                      <i class="fas fa-check-circle mr-2"></i>
                                                      Applied: <?php echo ucfirst($application_status); ?>
                                                </div>
                                          <?php else: ?>
                                                <button onclick="openApplyModal()" class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                                                      <i class="fas fa-paper-plane mr-2"></i>Apply Now
                                                </button>
                                          <?php endif; ?>
                                    </div>
                              </div>
                        </div>

                        <!-- Job Description Card -->
                        <div class="bg-white rounded-lg card-shadow p-6 mb-4">
                              <h2 class="text-xl font-bold text-gray-800 mb-4">About the job</h2>

                              <div class="prose max-w-none">
                                    <h3 class="font-semibold text-gray-700 mb-2">Job Description</h3>
                                    <p class="text-gray-600 mb-6 whitespace-pre-line"><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>

                                    <h3 class="font-semibold text-gray-700 mb-2">Requirements</h3>
                                    <ul class="list-disc pl-5 text-gray-600 mb-6 space-y-1">
                                          <?php
                                          $requirements = explode("\n", $job['requirements']);
                                          foreach ($requirements as $req):
                                                if (trim($req)):
                                          ?>
                                                      <li><?php echo htmlspecialchars(trim($req)); ?></li>
                                          <?php
                                                endif;
                                          endforeach;
                                          ?>
                                    </ul>

                                    <?php if (!empty($job['benefits'])): ?>
                                          <h3 class="font-semibold text-gray-700 mb-2">Benefits</h3>
                                          <ul class="list-disc pl-5 text-gray-600 mb-6">
                                                <?php
                                                $benefits = explode("\n", $job['benefits']);
                                                foreach ($benefits as $benefit):
                                                      if (trim($benefit)):
                                                ?>
                                                            <li><?php echo htmlspecialchars(trim($benefit)); ?></li>
                                                <?php
                                                      endif;
                                                endforeach;
                                                ?>
                                          </ul>
                                    <?php endif; ?>

                                    <h3 class="font-semibold text-gray-700 mb-2">Experience Level</h3>
                                    <p class="text-gray-600 mb-6"><?php echo ucfirst(str_replace('_', ' ', $job['experience_level'])); ?> level</p>

                                    <?php if (!empty($job['skills'])): ?>
                                          <h3 class="font-semibold text-gray-700 mb-2">Required Skills</h3>
                                          <div class="flex flex-wrap gap-2 mb-6">
                                                <?php foreach ($job['skills'] as $skill): ?>
                                                      <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm"><?php echo htmlspecialchars($skill); ?></span>
                                                <?php endforeach; ?>
                                          </div>
                                    <?php endif; ?>
                              </div>
                        </div>

                        <!-- Company Overview Card -->
                        <div class="bg-white rounded-lg card-shadow p-6">
                              <h2 class="text-xl font-bold text-gray-800 mb-4">About the company</h2>

                              <div class="flex items-start space-x-4 mb-4">
                                    <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden">
                                          <?php if (!empty($job['logo_path'])): ?>
                                                <img src="../../uploads/company/<?php echo htmlspecialchars($job['logo_path']); ?>" alt="<?php echo htmlspecialchars($job['company_name']); ?>" class="w-full h-full object-cover">
                                          <?php else: ?>
                                                <i class="fas fa-building text-gray-400 text-2xl"></i>
                                          <?php endif; ?>
                                    </div>
                                    <div>
                                          <h3 class="font-bold text-gray-800 text-lg"><?php echo htmlspecialchars($job['company_name']); ?></h3>
                                          <div class="flex items-center space-x-4 mt-1 text-sm text-gray-600">
                                                <span><i class="fas fa-industry mr-1"></i><?php echo htmlspecialchars($job['industry'] ?? 'Not specified'); ?></span>
                                                <span><i class="fas fa-users mr-1"></i><?php echo $company['employee_count'] ?? '10-50'; ?> employees</span>
                                          </div>
                                    </div>
                              </div>

                              <p class="text-gray-600 mb-4"><?php echo nl2br(htmlspecialchars($job['about'] ?? 'No company description provided.')); ?></p>

                              <div class="flex space-x-4">
                                    <?php if (!empty($job['website'])): ?>
                                          <a href="<?php echo htmlspecialchars($job['website']); ?>" target="_blank" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                                <i class="fas fa-globe mr-1"></i>Visit Website
                                          </a>
                                    <?php endif; ?>
                                    <a href="company-jobs.php?id=<?php echo $job['company_id']; ?>" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                          <i class="fas fa-briefcase mr-1"></i>View all jobs
                                    </a>
                              </div>
                        </div>
                  </div>

                  <!-- Right Column - Sidebar -->
                  <div class="lg:col-span-4">
                        <!-- Apply Card -->
                        <div class="bg-white rounded-lg card-shadow p-6 mb-4 sticky top-20">
                              <h3 class="font-bold text-gray-800 mb-4">Ready to apply?</h3>

                              <?php if ($has_applied): ?>
                                    <div class="text-center py-4">
                                          <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                                <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                                          </div>
                                          <p class="font-medium text-gray-800">You've already applied</p>
                                          <p class="text-sm text-gray-600 mt-1">Application status: <span class="font-medium"><?php echo ucfirst($application_status); ?></span></p>
                                          <a href="user/applications.php" class="mt-4 inline-block text-indigo-600 hover:text-indigo-800 text-sm">
                                                View Application Status →
                                          </a>
                                    </div>
                              <?php else: ?>
                                    <div>
                                          <button type="submit" onclick="openApplyModal()" class="w-full bg-indigo-600 text-white py-3 rounded-lg font-medium hover:bg-indigo-700 transition mb-3">
                                                <i class="fas fa-paper-plane mr-2"></i>Apply Now
                                          </button>
                                    </div>
                              <?php endif; ?>

                              <!-- Job Info List -->
                              <div class="mt-6 space-y-3 text-sm">
                                    <div class="flex items-start">
                                          <i class="fas fa-calendar-alt text-gray-400 w-5 mt-1"></i>
                                          <div class="ml-3">
                                                <p class="text-gray-500">Date Posted</p>
                                                <p class="font-medium text-gray-800"><?php echo date('F d, Y', strtotime($job['posted_date'])); ?></p>
                                          </div>
                                    </div>

                                    <div class="flex items-start">
                                          <i class="fas fa-hourglass-end text-gray-400 w-5 mt-1"></i>
                                          <div class="ml-3">
                                                <p class="text-gray-500">Application Deadline</p>
                                                <p class="font-medium text-gray-800"><?php echo date('F d, Y', strtotime($job['expiry_date'])); ?></p>
                                          </div>
                                    </div>

                              </div>
                        </div>

                  </div>
            </div>
      </main>

      <!-- Apply Modal -->
      <div id="applyModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-xl max-w-lg w-full mx-4 max-h-screen overflow-y-auto">
                  <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                              <h2 class="text-2xl font-bold text-gray-800">Apply for Job</h2>
                              <button onclick="closeApplyModal()" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-times text-xl"></i>
                              </button>
                        </div>

                        <div class="mb-6">
                              <p class="text-gray-600">Applying for:</p>
                              <p class="font-bold text-gray-800"><?php echo htmlspecialchars($job['title']); ?></p>
                              <p class="text-sm text-gray-600">at <?php echo htmlspecialchars($job['company_name']); ?></p>
                        </div>

                        <form action="../../src/EndPoint/ApplicationProcess.php" method="POST" enctype="multipart/form-data">
                              <input type="hidden" name="jobId" value="<?= htmlspecialchars($jobId) ?>" />

                              <div class="mb-4">
                                    <label class="block text-gray-700 mb-2 font-medium">Resume/CV</label>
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
                                          <div class="relative border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center space-y-3">
                                                <i id="cloudIcon" class="fas fa-cloud-upload-alt text-4xl text-gray-400"></i>
                                                <div id="resumePreview">
                                                      <p class="text-sm text-gray-600">Upload your resume (PDF, DOCX) <span class="text-red-500">*</span></p>
                                                      <p class="text-xs text-gray-400 text-center">Max 5MB</p>
                                                </div>
                                                <input id="resumeInput" name="resume" type="file" required accept=".pdf,.doc,.docx"
                                                      class="block w-[35%] text-sm text-gray-600
                                                      file:mx-auto file:py-2 file:px-6
                                                      file:rounded-lg file:border-0
                                                      file:text-sm file:font-semibold
                                                      file:bg-indigo-600 file:text-white
                                                      hover:file:bg-indigo-700 text-transparent
                                                      cursor-pointer" />

                                          </div>
                                    <?php endif; ?>
                              </div>




                              <div class=" mb-4">
                                    <label class="block text-gray-700 mb-2 font-medium">Cover Letter (Optional)</label>
                                    <textarea name="coverLetter" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"
                                          placeholder="Introduce yourself and explain why you're a good fit for this role..."></textarea>
                              </div>

                              <div class="mb-4">
                                    <label class="flex items-center">
                                          <input type="checkbox" name="terms" required class="mr-2 h-4 w-4 text-indigo-600 rounded">
                                          <span class="text-sm text-gray-600">I confirm that the information provided is accurate</span>
                                    </label>
                              </div>

                              <div class="flex space-x-3">
                                    <button type="submit" class="flex-1 bg-indigo-600 text-white py-3 rounded-lg font-medium hover:bg-indigo-700 transition">
                                          Submit Application
                                    </button>
                                    <button type="button" onclick="closeApplyModal()" class="px-6 py-3 border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 transition">
                                          Cancel
                                    </button>
                              </div>
                        </form>
                  </div>
            </div>
      </div>

      <!-- Success Message Toast -->
      <div id="successToast" class="fixed bottom-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg hidden">
            <i class="fas fa-check-circle mr-2"></i>
            <span>Application submitted successfully!</span>
      </div>

      <script>
            // Apply Modal Functions
            function openApplyModal() {
                  document.getElementById('applyModal').classList.remove('hidden');
            }

            function closeApplyModal() {
                  document.getElementById('applyModal').classList.add('hidden');
            }


            // Close modal when clicking outside
            window.onclick = function(event) {
                  const modal = document.getElementById('applyModal');
                  if (event.target == modal) {
                        closeApplyModal();
                  }
            }
            const resumeInput = document.getElementById('resumeInput');
            const cloudId = document.getElementById('cloudIcon');
            resumeInput.addEventListener('change', function(e) {
                  const file = e.target.files[0];


                  // ✅ Only update PREVIEW area
                  const preview = document.getElementById('resumePreview');
                  preview.innerHTML = `
            <div class="text-center">
                <i class="fas fa-file-pdf text-4xl text-green-600 mb-3"></i>
                <div class="bg-green-50 border-2 border-green-200 rounded-xl p-4 mb-3">
                    <p class="font-medium text-gray-800 text-sm">${file.name}</p>
                </div>
                <button type="button" 
                        class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700 transition-all"
                        onclick="document.getElementById('resumeInput').click()">
                    <i class="fas fa-edit mr-1"></i>Change File
                </button>
            </div>
        `;
                  resumeInput.classList.add('hidden');
                  cloudId.classList.add('hidden');

            });
      </script>
      <script src="../js/message.js "> </script>
</body>

</html>