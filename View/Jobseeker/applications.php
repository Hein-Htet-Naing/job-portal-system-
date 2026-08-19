<?php
require __DIR__ . '/../../vendor/autoload.php';

use Helper\Auth;
use Lupid\JobSeeker\Model\JobSeekerModel;
use Lupid\JobSeeker\Model\ApplicationModel;
use Helper\Flash;
//check if user is authenticated
Auth::checkUser('jobseeker');

$userId = $_SESSION['user']['id'];
$email = $_SESSION['user']['email'];
$success = Flash::get('success');
$error   = Flash::get('error');

$jobseekerModel = new JobSeekerModel();
$applicationModel = new ApplicationModel();

$jobseeker = $jobseekerModel->getuserById($userId);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
      $status = $_GET['status'] ?? "";
      $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
      $limit = 10;
      $offset = ($page - 1) * $limit;

      $userApplications = $applicationModel->getJobseekerApplication($jobseeker['id'], $status, $limit, $offset);
      $totalApplications = $applicationModel->countApplications($jobseeker['id'], $status);
      // var_dump($jobs);
      $totalPages = ceil($totalApplications / $limit);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark | My Applications</title>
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

            .status-badge.pending {
                  background-color: #fef3c7;
                  color: #92400e;
            }

            .status-badge.reviewed {
                  background-color: #dbeafe;
                  color: #1e40af;
            }

            .status-badge.shortlisted {
                  background-color: #d1fae5;
                  color: #065f46;
            }

            .status-badge.rejected {
                  background-color: #fee2e2;
                  color: #991b1b;
            }

            .status-badge.hired {
                  background-color: #dcfce7;
                  color: #166534;
            }

            .status-badge.withdrawn {
                  background-color: #f3f4f6;
                  color: #4b5563;
            }

            .application-card:hover {
                  transform: translateY(-2px);
                  border-color: #0a66c2;
            }

            .filter-tab.active {
                  border-bottom: 3px solid #0a66c2;
                  color: #0a66c2;
                  font-weight: 600;
            }

            .pagination-item {
                  padding: 8px 12px;
                  border: 1px solid #e5e7eb;
                  margin: 0 2px;
                  border-radius: 8px;
            }

            .pagination-item.active {
                  background-color: #0a66c2;
                  color: white;
                  border-color: #0a66c2;
            }

            .pagination-item:hover:not(.active) {
                  background-color: #f3f2ef;
            }
      </style>
</head>

<body class="linkedin-bg">
      <!-- Top Navigation Bar -->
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
            <!-- Filter Tabs -->
            <div class="max-w-[80%] mx-auto bg-white rounded-lg card-shadow p-4 mb-6 md:sticky md:top-20 md:z-50">
                  <form method="GET" class="flex items-center justify-between space-x-6 overflow-x-auto pb-2">
                        <button type="submit" name="status" value="" class="filter-tab active px-2 py-2 text-gray-600 hover:text-indigo-600 font-medium">All Applications</button>
                        <button type="submit" name="status" value="pending" class="filter-tab px-2 py-2 text-gray-600 hover:text-indigo-600 font-medium">Pending</button>
                        <button type="submit" name="status" value="reviewed" class="filter-tab px-2 py-2 text-gray-600 hover:text-indigo-600 font-medium">Reviewed</button>
                        <button type="submit" name="status" value="shortlisted" class="filter-tab px-2 py-2 text-gray-600 hover:text-indigo-600 font-medium">Shortlisted</button>
                        <button type="submit" name="status" value="approved" class="filter-tab px-2 py-2 text-gray-600 hover:text-indigo-600 font-medium">Approved</button>
                        <button type="submit" name="status" value="rejected" class="filter-tab px-2 py-2 text-gray-600 hover:text-indigo-600 font-medium">Rejected</button>
                  </form>
            </div>

            <!-- Applications List -->
            <div class="grid grid-cols-1 max-w-[80%] mx-auto gap-6">
                  <div class="lg:col-span-2">
                        <div class="space-y-4">
                              <?php if (empty($userApplications)): ?>
                                    <!-- Empty State -->
                                    <div class="bg-white rounded-lg card-shadow p-12 text-center">
                                          <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="fas fa-file-alt text-gray-400 text-3xl"></i>
                                          </div>
                                          <h3 class="text-xl font-bold text-gray-800 mb-2">No applications yet</h3>
                                          <p class="text-gray-600 mb-6">Start applying to jobs that match your skills</p>
                                          <a href="jobs.php" class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                                                Browse Jobs
                                          </a>
                                    </div>
                              <?php else: ?>
                                    <?php foreach ($userApplications as $app): ?>

                                          <?php

                                          $statusClass = '';
                                          $statusText = '';

                                          if ($app['status'] == 'pending') {
                                                $statusClass = 'pending';
                                                $statusText = 'Pending';
                                          } elseif ($app['status'] == 'approved') {
                                                $statusClass = 'bg-green-100 text-green-700';
                                                $statusText = 'Accepted';
                                          } else {
                                                $statusClass = 'bg-red-100 text-red-700';
                                                $statusText = 'Rejected';
                                          }

                                          $appliedDate = date("M d, Y h:i A", strtotime($app['created_at']));
                                          $logo = !empty($app['logo_path'])
                                                ? "../../uploads/company/" . $app['logo_path']
                                                : "https://via.placeholder.com/56";
                                          ?>

                                          <!-- Application Card -->
                                          <div class="bg-white rounded-lg card-shadow p-5 hover-shadow transition application-card relative">
                                                <div class="flex items-start space-x-4">

                                                      <div class="w-20 h-20 border-gray-300 rounded-lg flex items-center justify-center">
                                                            <img src="<?= $logo ?>" alt="<?= $app['company_name'] ?>" class="w-full h-full object-fit">
                                                      </div>

                                                      <div class="flex-1">
                                                            <div class="flex flex-wrap items-start justify-between">
                                                                  <div>
                                                                        <h3 class="text-lg font-bold text-gray-800">
                                                                              <a href="currentJob.php?jobId=<?php echo htmlspecialchars($app['id']) ?>"
                                                                                    class="hover:text-indigo-600">
                                                                                    <?= htmlspecialchars($app['title']) ?>
                                                                              </a>
                                                                        </h3>

                                                                        <p class="text-gray-600">
                                                                              <?= htmlspecialchars($app['company_name']) ?> •
                                                                              <?= htmlspecialchars($app['location']) ?>
                                                                        </p>
                                                                  </div>


                                                                  <span class="status-badge <?= $statusClass ?>">
                                                                        <?= htmlspecialchars($statusText) ?>
                                                                  </span>
                                                            </div>

                                                            <!-- Info Row -->
                                                            <div class="flex flex-wrap items-center gap-4 mt-2 text-sm text-gray-500">
                                                                  <span>
                                                                        <i class="far fa-calendar mr-1"></i>
                                                                        Applied: <?= htmlspecialchars($appliedDate) ?>
                                                                  </span>

                                                                  <span>
                                                                        <i class="fas fa-briefcase mr-1"></i>
                                                                        <?= ucfirst($app['job_type']) ?>
                                                                  </span>

                                                                  <span>
                                                                        <i class="fas fa-money-bill mr-1"></i>
                                                                        <?= number_format($app['salary_min']) ?> - <?= number_format($app['salary_max']) ?> <?= $app['salary_currency'] ?>
                                                                  </span>
                                                            </div>

                                                            <!-- Description -->
                                                            <p class="mt-3 text-sm text-gray-600">
                                                                  <?= substr(htmlspecialchars($app['description']), 0, 120) ?>...
                                                            </p>

                                                            <!-- Footer -->
                                                            <div class="flex items-center justify-between mt-4">
                                                                  <div class="flex items-center space-x-2">

                                                                        <?php if ($app['status'] == 'pending'): ?>
                                                                              <div class="w-2 h-2 bg-yellow-400 rounded-full"></div>
                                                                              <span class="text-xs text-gray-500">Awaiting review</span>

                                                                        <?php elseif ($app['status'] == 'approved'): ?>
                                                                              <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                                                              <span class="text-xs text-gray-500">Accepted</span>

                                                                        <?php else: ?>
                                                                              <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                                                              <span class="text-xs text-gray-500">Rejected</span>
                                                                        <?php endif; ?>

                                                                  </div>
                                                            </div>
                                                      </div>
                                                </div>
                                          </div>

                                    <?php endforeach; ?>
                                    <div class="flex justify-center mt-8">
                                          <nav class="flex items-center space-x-1">
                                                <?php if ($page >= 1): ?>
                                                      <a href="?page=<?= $page - 1 ?>" class="pagination-item">
                                                            <i class="fas fa-chevron-left"></i>
                                                      </a>
                                                <?php endif; ?>

                                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                                                      <a href="?page=<?= $i ?>"
                                                            class="pagination-item <?= $i == $page ? 'active' : '' ?>">
                                                            <?= $i ?>
                                                      </a>

                                                <?php endfor; ?>

                                                <?php if ($page <= $totalPages): ?>
                                                      <a href="?page=<?= $page + 1 ?>" class="pagination-item">
                                                            <i class="fas fa-chevron-right"></i>
                                                      </a>
                                                <?php endif; ?>
                                          </nav>
                                    </div>

                              <?php endif; ?>
                        </div>
                  </div>

            </div>
      </main>
      <script>
            const urlParams = new URLSearchParams(window.location.search);
            const currentStatus = urlParams.get('status') || "";


            const tabs = document.querySelectorAll('.filter-tab');

            tabs.forEach(tab => {
                  // Remove 'active' from everyone first (reset)
                  tab.classList.remove('active');

                  // If the button's value matches the URL parameter, add 'active'
                  if (tab.value === currentStatus) {
                        tab.classList.add('active');
                  }
            });
      </script>
      <script src="../js/message.js "> </script>
</body>

</html>