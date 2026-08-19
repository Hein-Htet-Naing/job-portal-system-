<?php
require __DIR__ . '/../../vendor/autoload.php';

use Helper\Auth;
use Lupid\JobSeeker\Model\JobSeekerModel;
use Lupid\JobSeeker\Model\JobListingModel;
use Lupid\JobSeeker\Model\SkillModel;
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
$skillModel = new SkillModel();
$applicationModel = new ApplicationModel();

$jobseeker = $jobseekerModel->getuserById($userId);

$active_tab = $_GET['tab'] ?? 'overview';

if ($_SERVER["REQUEST_METHOD"] === 'GET') {
      $search = $_GET['search'] ?? "";
      $jobs = $jobListingModel->showJobsForJobseeker($search, $filters = [], 5, 0);
}

$skills = $skillModel->showJobseekerSkill($jobseeker['id']);
$recent_applications = $applicationModel->getJobseekerApplication($jobseeker['id'], $status = "", $limit = 3, $offset = 1);
?>

<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark | Dashboard</title>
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

            .profile-cover {
                  height: 200px;
                  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }

            .profile-photo {
                  width: 152px;
                  height: 152px;
                  border: 4px solid white;
                  margin-top: -76px;
            }

            .sidebar-item:hover {
                  background-color: #eef3f8;
            }

            .sidebar-item.active {
                  background-color: #eef3f8;
                  border-left: 3px solid #0a66c2;
                  color: #0a66c2;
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
      <!-- Top Navigation Bar -->
      <?php require("navigation.php") ?>

      <!-- Main Content -->
      <main class="max-w-7xl mx-auto px-6 py-6 ">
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
            <div class="grid grid-cols-1 lg:grid-cols-8 gap-6 lg:px-6">
                  <!-- Left Sidebar -->
                  <div class="lg:col-span-2">
                        <!-- Profile Card -->
                        <div class="bg-white rounded-lg card-shadow mb-4">
                              <div class="profile-cover rounded-t-lg"></div>
                              <div class="px-4 pb-4">
                                    <div class="flex justify-center">
                                          <div class="profile-photo rounded-full bg-gray-200 flex items-center justify-center overflow-hidden">
                                                <?php if (!empty($jobseeker['profile_picture'])): ?>
                                                      <img src="../../uploads/jobseeker/profile/<?php echo htmlspecialchars($jobseeker['profile_picture']); ?>" alt="Profile" class="w-full h-full object-cover">
                                                <?php else: ?>
                                                      <span class="text-3xl font-bold text-gray-600">
                                                            <?php echo strtoupper(substr($jobseeker['first_name'] ?? 'U', 0, 1) . substr($jobseeker['last_name'] ?? 'S', 0, 1)); ?>
                                                      </span>
                                                <?php endif; ?>
                                          </div>
                                    </div>

                                    <div class="text-center mt-2">
                                          <h2 class="font-bold text-xl text-gray-800"><?php echo htmlspecialchars($jobseeker['first_name'] . ' ' . $jobseeker['last_name']); ?></h2>
                                          <p class="text-gray-600 text-sm mt-1"><?php echo htmlspecialchars($jobseeker['title'] ?? 'Job Seeker'); ?></p>
                                          <p class="text-gray-500 text-xs mt-1">
                                                <i class="fas fa-map-marker-alt mr-1"></i>
                                                <?php echo htmlspecialchars($jobseeker['location'] ?? 'Location not set'); ?>
                                          </p>
                                    </div>

                                    <a href="jobseekerProfile.php" class="block text-center mt-4 text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                                          <i class="fas fa-user-edit mr-1"></i>Update Profile
                                    </a>
                              </div>
                        </div>
                        <!-- Skills Card -->
                        <div class="bg-white rounded-lg card-shadow p-4 mt-4">
                              <div class="flex justify-between items-center mb-3">
                                    <h3 class="font-bold text-gray-800">Skills</h3>
                                    <a href="jobseekerProfile.php?tab=skills" class="text-indigo-600 text-sm hover:text-indigo-800">Add</a>
                              </div>
                              <div class="flex flex-wrap gap-2">
                                    <?php foreach ($skills as $skill): ?>
                                          <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                                                <?= htmlspecialchars($skill['name']) ?>
                                          </span>
                                    <?php endforeach; ?>
                              </div>

                        </div>
                  </div>

                  <!-- Main Content Area -->
                  <div class="lg:col-span-6">
                        <!-- Post Creation Card -->
                        <div class="bg-white rounded-lg card-shadow p-4 mb-4">
                              <div class="flex items-center space-y-1 space-x-3">
                                    <div class="w-11 h-11 rounded-full bg-gray-200 flex items-center justify-center">
                                          <span class="text-gray-600 font-bold">
                                                <?php echo strtoupper(substr($jobseeker['first_name'] ?? 'U', 0, 1) . substr($jobseeker['last_name'] ?? 'S', 0, 1)); ?>
                                          </span>
                                    </div>

                                    <form method="GET" id="filterForm" class="w-full md:flex items-center px-3 py-2 w-80 border border-gray-300 rounded-full focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                                          <i class="fas fa-search text-gray-500 mr-2 hidden md:flex"></i>
                                          <input type="text" name="search" placeholder="Search jobs, companies, location..." class="w-full bg-transparent outline-none text-sm">
                                    </form>
                              </div>
                        </div>

                        <!-- Recent Applications Feed -->
                        <div class="bg-white rounded-lg card-shadow p-4 mb-4">
                              <div class="flex justify-between items-center mb-4">
                                    <h3 class="font-bold text-gray-800">Recent Applications</h3>
                                    <a href="applications.php" class="text-indigo-600 text-sm hover:text-indigo-800">View All</a>
                              </div>

                              <?php if (empty($recent_applications)): ?>
                                    <div class="text-center py-8">
                                          <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="fas fa-file-alt text-gray-400 text-2xl"></i>
                                          </div>
                                          <p class="text-gray-600">No applications yet</p>
                                          <a href="jobs.php" class="mt-2 inline-block text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                                Start applying to jobs →
                                          </a>
                                    </div>
                              <?php else: ?>
                                    <div class="space-y-4">
                                          <?php foreach ($recent_applications as $app): ?>
                                                <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-lg transition">
                                                      <div class="w-20 h-20 bg-blue-100 rounded-lg flex items-center justify-center">
                                                            <?php if (!empty($app['logo_path'])): ?>
                                                                  <img src="../../uploads/company/<?php echo htmlspecialchars($app['logo_path']); ?>"
                                                                        alt="Company Logo"
                                                                        class="w-full h-full object-fit p-2">
                                                            <?php else: ?>
                                                                  <i class="fas fa-building text-gray-400 text-5xl"></i>
                                                            <?php endif; ?>
                                                      </div>
                                                      <div class="flex-1">
                                                            <div class="flex justify-between">
                                                                  <h4 class="font-bold text-gray-800"><?php echo htmlspecialchars($app['title']); ?></h4>
                                                                  <span class="status-badge <?php
                                                                                                echo $app['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : ($app['status'] == 'reviewed' ? 'bg-blue-100 text-blue-800' : ($app['status'] == 'shortlisted' ? 'bg-green-100 text-green-800' : ($app['status'] == 'rejected' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')));
                                                                                                ?>">
                                                                        <?php echo ucfirst($app['status']); ?>
                                                                  </span>
                                                            </div>
                                                            <p class="text-gray-600 text-sm"><?php echo htmlspecialchars($app['company_name']); ?></p>
                                                            <p class="text-xs text-gray-500 mt-1">
                                                                  Applied <?php echo date('M d, Y', strtotime($app['applied_at'])); ?>
                                                            </p>
                                                      </div>
                                                </div>
                                          <?php endforeach; ?>
                                    </div>
                              <?php endif; ?>
                        </div>

                        <!-- Recommended Jobs -->
                        <div class="bg-white rounded-lg card-shadow p-4">
                              <div class="flex justify-between items-center mb-4">
                                    <h3 class="font-bold text-gray-800">Recommended for You</h3>
                                    <a href="jobs.php" class="text-indigo-600 text-sm hover:text-indigo-800">View All</a>
                              </div>

                              <div class="space-y-4 max-h-724 overflow-y-auto">
                                    <?php foreach ($jobs as $job): ?>
                                          <a href="currentJob.php?jobId=<?php echo htmlspecialchars($job['id']) ?>" class="block">
                                                <div class="flex items-start space-x-3 p-3 border rounded-lg hover:border-indigo-300 transition job-card">

                                                      <div class="w-20 h-20 bg-blue-100 rounded-lg flex items-center justify-center">
                                                            <?php if (!empty($job['logo_path'])): ?>
                                                                  <img src="../../uploads/company/<?php echo htmlspecialchars($job['logo_path']); ?>"
                                                                        alt="Company Logo"
                                                                        class="w-full h-full object-fit p-2">
                                                            <?php else: ?>
                                                                  <i class="fas fa-building text-gray-400 text-5xl"></i>
                                                            <?php endif; ?>
                                                      </div>
                                                      <div class="flex-1">
                                                            <div class="flex justify-between">
                                                                  <h4 class="font-bold text-gray-800"><?php echo htmlspecialchars($job['title']) ?></h4>
                                                                  <span class="text-green-600 text-sm font-medium"><?php echo htmlspecialchars(strtoupper($job['job_type'])) ?></span>
                                                            </div>
                                                            <p class="text-gray-600 text-sm"><?php echo htmlspecialchars($job['company_name']) ?> • <?php echo htmlspecialchars($job['location']) ?> </p>
                                                            <div class="flex items-center mt-2 space-x-4 text-xs text-gray-500">
                                                                  <?php if ($job['salary_min'] && $job['salary_max']): ?>
                                                                        <span>
                                                                              <i class="fas fa-dollar-sign mr-1"></i>
                                                                              <?php echo htmlspecialchars(number_format($job['salary_min'])); ?> - <?php echo htmlspecialchars(number_format($job['salary_max'])); ?>
                                                                              <?php echo htmlspecialchars($job['salary_currency']); ?>
                                                                        </span>
                                                                  <?php endif; ?>
                                                                  <span><i class="fas fa-clock mr-1"></i>
                                                                        <?php
                                                                        $postedDate = new DateTime($job['posted_date']);
                                                                        $now = new DateTime();
                                                                        $diff = $now->diff($postedDate);

                                                                        if ($diff->d > 0) {
                                                                              echo $diff->d . " days ago";
                                                                        } elseif ($diff->h > 0) {
                                                                              echo $diff->h . " hours ago";
                                                                        } else {
                                                                              echo $diff->i . " minutes ago";
                                                                        }
                                                                        ?>
                                                                  </span>
                                                            </div>
                                                      </div>
                                                </div>
                                          </a>
                                    <?php endforeach; ?>
                              </div>
                        </div>
                  </div>
            </div>
      </main>
</body>

</html>
<script src="/View/js/filter.js" />
<script src="../js/message.js "> </script>