<?php
require __DIR__ . '/../../vendor/autoload.php';

use Helper\Auth;
use Helper\SubscriptionHelper;
use Lupid\JobSeeker\Model\CompanyModel;
use Lupid\JobSeeker\Model\SubscriptionModel;
use Lupid\JobSeeker\Model\JobListingModel;
use Lupid\JobSeeker\Model\ApplicationModel;
use Helper\Flash;

$subscirptonModel  = new SubscriptionModel();



//check if user is authenticated
Auth::checkUser('company');
$userId = $_SESSION['user']['id'];

$companyModel = new CompanyModel();
$applicationModel = new ApplicationModel();
$jobListingModel = new JobListingModel();
$jobListingModel = new JobListingModel();

$co_data = $companyModel->getCompanyData($userId);
$jobCount = $co_data['job_post_count'];
$active_jobs = $jobListingModel->getJobsPostbyStatus($co_data['id'], 'approved');
$pending_jobs = $jobListingModel->getJobsPostbyStatus($co_data['id'], 'pending');
$recent_applications = $applicationModel->getCompanyApplication($co_data['id'], 3, 0);
$recent_jobs = $jobListingModel->getCompanyJobLists($co_data['id'], "", "", "", 3);


$success = Flash::get('success');
$error   = Flash::get('error');

// check subscription
SubscriptionHelper::checkSubscriptionStatus($co_data['id']);



?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark | Company Dashboard</title>
      <script src="https://cdn.tailwindcss.com"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

            .status-badge {
                  padding: 4px 12px;
                  border-radius: 9999px;
                  font-size: 12px;
                  font-weight: 600;
            }
      </style>
</head>

<body class="bg-gray-50">
      <div class="flex max-h-screen overflow-hidden">
            <!-- Sidebar -->
            <?php require(__DIR__ . '/sidebar.php') ?>

            <!-- Main Content -->
            <div class="flex-1 ml-72 overflow-y-auto">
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
                  <!-- Top Navigation -->
                  <div class="bg-white shadow-sm sticky top-0 z-10">
                        <div class="px-8 py-4 flex justify-between items-center">
                              <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
                              <div class="flex items-center space-x-4">
                                    <!-- company profile -->
                                    <div class="flex items-center">
                                          <div class="w-10 h-10 rounded-[50%] gradient-bg flex items-center justify-center">
                                                <span class="text-white font-bold"><?php echo htmlspecialchars(strtoupper(substr($co_data['company_name'], 0, 1))) ?></span>
                                          </div>
                                          <div class="ml-3 flex-1">
                                                <p class="text-sm font-medium text-gray-800"><?php echo htmlspecialchars($co_data['email']) ?></p>
                                                <p class="text-xs text-gray-500">Company Account</p>
                                          </div>
                                    </div>
                                    <?php if (!$co_data['isVerified']): ?>
                                          <span class="bg-yellow-100 text-yellow-800 text-xs px-3 py-1 rounded-full">
                                                <i class="fas fa-clock mr-1"></i>Verification Pending
                                          </span>
                                    <?php endif; ?>
                              </div>
                        </div>
                  </div>

                  <!-- Dashboard Content -->
                  <div class="px-8 py-6">
                        <div class="gradient-bg rounded-2xl p-6 text-white mb-8">
                              <div class="flex justify-between items-center">
                                    <div>
                                          <h2 class="text-2xl font-bold mb-2">Welcome back, <?php echo htmlspecialchars($co_data['company_name']) ?>👋</h2>
                                          <p class="text-indigo-100">Here's what's happening with your job postings today.</p>
                                    </div>
                                    <a href="post_job.php" class="bg-white text-indigo-600 px-6 py-3 rounded-xl font-medium hover:shadow-lg transition-shadow">
                                          <i class="fas fa-plus-circle mr-2"></i>Post New Job
                                    </a>
                              </div>
                        </div>

                        <!-- Stats Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                              <div class="bg-white rounded-xl card-shadow p-6">
                                    <div class="flex justify-between items-start">
                                          <div>
                                                <p class="text-gray-500 text-sm mb-1">Total Jobs Posted</p>
                                                <h3 class="text-3xl font-bold text-gray-800"><?= htmlspecialchars($jobCount) ?> jobs </h3>
                                                <p class="text-xs text-gray-500 mt-2">Job posts</p>
                                          </div>
                                          <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-briefcase text-indigo-600 text-xl"></i>
                                          </div>
                                    </div>
                              </div>

                              <div class="bg-white rounded-xl card-shadow p-6">
                                    <div class="flex justify-between items-start">
                                          <div>
                                                <p class="text-gray-500 text-sm mb-1">Active Jobs</p>
                                                <h3 class="text-3xl font-bold text-green-600"><?= $active_jobs ?? 0 ?> jobs</h3>
                                                <p class="text-xs text-gray-500 mt-2">Currently accepting applications</p>
                                          </div>
                                          <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                          </div>
                                    </div>
                              </div>

                              <div class="bg-white rounded-xl card-shadow p-6">
                                    <div class="flex justify-between items-start">
                                          <div>
                                                <p class="text-gray-500 text-sm mb-1">Pending Approval</p>
                                                <h3 class="text-3xl font-bold text-yellow-600"><?= htmlspecialchars($pending_jobs) ?? 0 ?></h3>
                                                <p class="text-xs text-gray-500 mt-2">Awaiting admin review</p>
                                          </div>
                                          <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-clock text-yellow-600 text-xl"></i>
                                          </div>
                                    </div>
                              </div>

                              <div class="bg-white rounded-xl card-shadow p-6">
                                    <div class="flex justify-between items-start">
                                          <div>
                                                <p class="text-gray-500 text-sm mb-1">Total Applications</p>
                                                <h3 class="text-3xl font-bold text-purple-600"><?= htmlspecialchars($total_applications) ?? 0 ?></h3>
                                                <p class="text-xs text-gray-500 mt-2">Across all jobs</p>
                                          </div>
                                          <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-users text-purple-600 text-xl"></i>
                                          </div>
                                    </div>
                              </div>
                        </div>

                        <!-- Recent Applications & Jobs -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                              <!-- Recent Applications -->
                              <div class="bg-white rounded-xl card-shadow p-6">
                                    <div class="flex justify-between items-center mb-4">
                                          <h3 class="font-bold text-gray-800">Recent Applications</h3>
                                          <a href="applications.php" class="text-indigo-600 text-sm hover:text-indigo-800">View All →</a>
                                    </div>
                                    <div class="space-y-4">
                                          <?php if (empty($recent_applications)): ?>
                                                <p class="text-gray-500 text-center py-4">No applications yet</p>

                                          <?php else: ?>
                                                <?php foreach ($recent_applications as $app): ?>
                                                      <div class="flex items-center justify-between border-b pb-3">
                                                            <div class="flex items-center space-x-3">
                                                                  <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                                                                        <span class="text-gray-600 font-bold"><?php echo strtoupper(substr($app['first_name'], 0, 1) . substr($app['last_name'], 0, 1)); ?></span>
                                                                  </div>
                                                                  <div>
                                                                        <p class="font-medium text-gray-800"><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></p>
                                                                        <p class="text-xs text-gray-500">Applied to: <?php echo htmlspecialchars($app['job_title']); ?></p>
                                                                  </div>
                                                            </div>
                                                            <span class="status-badge <?php
                                                                                          echo $app['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : ($app['status'] == 'reviewed' ? 'bg-blue-100 text-blue-800' : ($app['status'] == 'shortlisted' ? 'bg-green-100 text-green-800' : ($app['status'] == 'rejected' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')));
                                                                                          ?>">
                                                                  <?php echo ucfirst($app['status']); ?>
                                                            </span>
                                                      </div>
                                                <?php endforeach; ?>
                                          <?php endif; ?>
                                    </div>
                              </div>

                              <!-- Recent Job Posts -->
                              <div class="bg-white rounded-xl card-shadow p-6">
                                    <div class="flex justify-between items-center mb-4">
                                          <h3 class="font-bold text-gray-800">Recent Job Posts</h3>
                                          <a href="my-jobs.php" class="text-indigo-600 text-sm hover:text-indigo-800">View All →</a>
                                    </div>
                                    <div class="space-y-4">
                                          <?php if (empty($recent_jobs)): ?>
                                                <p class="text-gray-500 text-center py-4">No jobs posted yet</p>
                                                <a href="post_job.php" class="mt-4 inline-block bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                                                      <i class="fas fa-plus-circle mr-2"></i>Post Your First Job
                                                </a>
                                          <?php else: ?>
                                                <?php foreach ($recent_jobs as $job): ?>
                                                      <div class="flex items-center justify-between border-b pb-3">
                                                            <div>
                                                                  <p class="font-medium text-gray-800"><?php echo htmlspecialchars($job['title']); ?></p>
                                                                  <div class="flex items-center space-x-2 mt-1">
                                                                        <span class="text-xs text-gray-500">
                                                                              <i class="fas fa-map-marker-alt mr-1"></i><?php echo htmlspecialchars($job['location']); ?>
                                                                        </span>
                                                                        <span class="text-xs text-gray-500">
                                                                              <i class="fas fa-briefcase mr-1"></i><?php echo str_replace('_', ' ', ucfirst($job['job_type'])); ?>
                                                                        </span>
                                                                  </div>
                                                            </div>
                                                            <div class="text-right">
                                                                  <span class="status-badge <?php
                                                                                                echo $job['status'] == 'approved' ? 'bg-green-100 text-green-800' : ($job['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : ($job['status'] == 'rejected' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'));
                                                                                                ?>">
                                                                        <?php echo ucfirst($job['status']); ?>
                                                                  </span>

                                                            </div>
                                                      </div>
                                                <?php endforeach; ?>
                                          <?php endif; ?>
                                    </div>
                              </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="bg-white rounded-xl card-shadow p-6">
                              <h3 class="font-bold text-gray-800 mb-4">Quick Actions</h3>
                              <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                    <a href="post_job.php" class="flex flex-col items-center p-4 border-2 border-dashed border-gray-300 rounded-xl hover:border-indigo-500 hover:bg-indigo-50 transition-colors">
                                          <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mb-2">
                                                <i class="fas fa-plus-circle text-indigo-600 text-xl"></i>
                                          </div>
                                          <span class="text-sm font-medium text-gray-700">Post New Job</span>
                                    </a>
                                    <a href="applications.php" class="flex flex-col items-center p-4 border-2 border-dashed border-gray-300 rounded-xl hover:border-indigo-500 hover:bg-indigo-50 transition-colors">
                                          <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-2">
                                                <i class="fas fa-users text-green-600 text-xl"></i>
                                          </div>
                                          <span class="text-sm font-medium text-gray-700">Review Applications</span>
                                    </a>
                                    <a href="companyProfile.php" class="flex flex-col items-center p-4 border-2 border-dashed border-gray-300 rounded-xl hover:border-indigo-500 hover:bg-indigo-50 transition-colors">
                                          <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mb-2">
                                                <i class="fas fa-building text-purple-600 text-xl"></i>
                                          </div>
                                          <span class="text-sm font-medium text-gray-700">Update Profile</span>
                                    </a>
                                    <a href="../../View/Subscription/subscription.php" class="flex flex-col items-center p-4 border-2 border-dashed border-gray-300 rounded-xl hover:border-indigo-500 hover:bg-indigo-50 transition-colors">
                                          <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mb-2">
                                                <i class="fas fa-credit-card text-yellow-600 text-xl"></i>
                                          </div>
                                          <span class="text-sm font-medium text-gray-700">Upgrade Plan</span>
                                    </a>
                              </div>
                        </div>
                  </div>
            </div>
      </div>

      <script>
            // Applications Chart
            const ctx1 = document.getElementById('applicationsChart').getContext('2d');
            new Chart(ctx1, {
                  type: 'line',
                  data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                              label: 'Applications',
                              data: [12, 19, 15, 25, 22, 30],
                              borderColor: '#667eea',
                              backgroundColor: 'rgba(102, 126, 234, 0.1)',
                              borderWidth: 3,
                              pointBackgroundColor: '#667eea',
                              pointBorderColor: '#fff',
                              pointBorderWidth: 2,
                              pointRadius: 4,
                              pointHoverRadius: 6,
                              tension: 0.4
                        }]
                  },
                  options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                              legend: {
                                    display: false
                              }
                        },
                        scales: {
                              y: {
                                    beginAtZero: true,
                                    grid: {
                                          drawBorder: false
                                    }
                              },
                              x: {
                                    grid: {
                                          display: false
                                    }
                              }
                        }
                  }
            });

            // Job Status Chart
            const ctx2 = document.getElementById('jobStatusChart').getContext('2d');
            new Chart(ctx2, {
                  type: 'doughnut',
                  data: {
                        labels: ['Active', 'Pending', 'Closed'],
                        datasets: [{
                              data: [<?php echo $active_jobs; ?>, <?php echo $pending_jobs; ?>, <?php echo $total_jobs - $active_jobs - $pending_jobs; ?>],
                              backgroundColor: ['#22c55e', '#eab308', '#6b7280'],
                              borderWidth: 0
                        }]
                  },
                  options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                              legend: {
                                    position: 'bottom',
                                    labels: {
                                          padding: 20,
                                          usePointStyle: true,
                                          pointStyle: 'circle'
                                    }
                              }
                        },
                        cutout: '70%'
                  }
            });
      </script>
      <script src="../js/message.js "> </script>
</body>

</html>