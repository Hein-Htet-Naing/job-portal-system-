<?php
require __DIR__ . '/../../vendor/autoload.php';

use Helper\Auth;
use Lupid\JobSeeker\Model\CompanyModel;
use Lupid\JobSeeker\Model\JobListingModel;
use Lupid\JobSeeker\Model\ApplicationModel;
use Helper\HTTP;
//check if user is authenticated
Auth::checkUser('company');
$userId = $_SESSION['user']['id'];
$companyModel = new CompanyModel();
$JobListingModel = new JobListingModel();
$applicationModel = new ApplicationModel();


$co_data = $companyModel->getCompanyData($userId);
$jobCount = $co_data['job_post_count'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
      $search = $_GET['search'] ?? '';
      $status = $_GET['status'] ?? '';
      $job_type = $_GET['job_type'] ?? "";


      $jobs = $JobListingModel->getCompanyJobLists($co_data['id'], $search, $status, $job_type, "");
      // var_dump($jobs);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

      if (isset($_POST['delete_job'])) {
            $jobId = $_POST['delete_job'];
            $JobListingModel->deleteJobPost($jobId, $co_data['id']);
            var_dump($co_data['id']);

            $_SESSION['success'] = "Job post deleted successfully!";
            HTTP::redirect("View/Company/my_job.php");
            return;
      }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark | My Jobs</title>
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

            .sidebar-item.active {
                  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                  color: white;
            }

            .sidebar-item.active i {
                  color: white;
            }

            .card-shadow {
                  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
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
      <!-- Sidebar (same as dashboard) -->
      <div class="flex h-screen overflow-hidden">
            <?php require("sidebar.php") ?>

            <!-- Main Content -->
            <div class="flex-1 ml-72 overflow-y-auto">
                  <div class="px-8 py-6">
                        <div class="flex justify-between items-center mb-6">
                              <h1 class="text-2xl font-bold text-gray-800">My Jobs</h1>
                              <a href="post_job.php" class="gradient-bg text-white px-6 py-3 rounded-lg font-medium hover:opacity-90 transition">
                                    <i class="fas fa-plus-circle mr-2"></i>Post New Job
                              </a>
                        </div>

                        <!-- Filters -->
                        <div class="bg-white rounded-xl card-shadow p-4 mb-6">
                              <form method="GET" id="filterForm" class="flex flex-wrap items-center gap-4">
                                    <div class="flex-1">
                                          <div class="relative">
                                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                                <input id="search" name="search" type="text" placeholder="Search jobs..."
                                                      value="<?php echo htmlspecialchars($search ?? '') ?>"
                                                      class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                          </div>
                                    </div>
                                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                          <option value="">All Status</option>
                                          <option value="active">Active</option>
                                          <option value="pending">Pending</option>
                                          <option value="closed">Closed</option>
                                    </select>
                                    <select name="job_type" class="px-4 py-2 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                                          <option value="">All Job Type</option>
                                          <option value="full_time">Full Time</option>
                                          <option value="part_time">Part Time</option>
                                          <option value="contract">Contract</option>
                                          <option value="internship">Internship</option>
                                          <option value="freelance">Freelance</option>
                                          <option value="remote">Remote</option>
                                    </select>
                              </form>
                        </div>

                        <!-- Jobs List -->
                        <div class="space-y-4">
                              <?php if (empty($jobs)): ?>
                                    <div class="bg-white rounded-xl card-shadow p-12 text-center">
                                          <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="fas fa-briefcase text-gray-400 text-3xl"></i>
                                          </div>
                                          <h3 class="text-xl font-bold text-gray-800 mb-2">No Jobs Posted Yet</h3>
                                          <p class="text-gray-600 mb-6">Start by posting your first job opportunity</p>
                                          <a href="post_job.php" class="gradient-bg text-white px-6 py-3 rounded-lg font-medium hover:opacity-90 transition inline-block">
                                                <i class="fas fa-plus-circle mr-2"></i>Post Your First Job
                                          </a>
                                    </div>
                              <?php else: ?>
                                    <?php foreach ($jobs as $job): ?>
                                          <div class="bg-white rounded-xl card-shadow p-6">
                                                <div class="flex flex-col md:flex-row justify-between">
                                                      <div class="flex-1">
                                                            <div class="flex items-start justify-between mb-2">
                                                                  <h2 class="text-xl font-bold text-gray-800 hover:text-indigo-600">
                                                                        <a href="job-details.php?id=<?php echo $job['id']; ?>">
                                                                              <?php echo htmlspecialchars($job['title']); ?>
                                                                        </a>
                                                                  </h2>
                                                                  <span class="status-badge 
                                                                  <?php
                                                                  echo $job['status'] == 'approved' ?
                                                                        'bg-green-100 text-green-800' : ($job['status'] == 'pending' ?
                                                                              'bg-yellow-100 text-yellow-800' : ($job['status'] == 'rejected' ?
                                                                                    'bg-red-100 text-red-800' :
                                                                                    'bg-gray-100 text-gray-800'));

                                                                  ?>">
                                                                        <?php echo ucfirst($job['status']); ?>
                                                                  </span>
                                                            </div>

                                                            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-4">
                                                                  <span>
                                                                        <i class="fas fa-map-marker-alt mr-1 text-blue-300"></i>
                                                                        <?php echo htmlspecialchars($job['location']); ?>
                                                                  </span>
                                                                  <span>
                                                                        <i class="fas fa-briefcase mr-1 text-stone-700"></i>
                                                                        <?php echo htmlspecialchars(str_replace('_', ' ', ucfirst($job['job_type']))); ?>
                                                                  </span>
                                                                  <?php if ($job['salary_min'] && $job['salary_max']): ?>
                                                                        <span>
                                                                              <i class="fas fa-dollar-sign mr-1 text-green-500"></i>
                                                                              <?php echo htmlspecialchars(number_format($job['salary_min'])); ?> - <?php echo htmlspecialchars(number_format($job['salary_max'])); ?>
                                                                              <?php echo htmlspecialchars($job['salary_currency']); ?>
                                                                        </span>
                                                                  <?php endif; ?>
                                                                  <span>
                                                                        <i class="fas fa-calendar mr-1 text-purple-500"></i>
                                                                        Posted: <?php echo date('M d, Y', htmlspecialchars(strtotime($job['created_at']))); ?>
                                                                  </span>
                                                            </div>

                                                            <div class="flex items-center space-x-4">

                                                                  <span class="text-sm text-gray-500">
                                                                        <i class="fa-regular fa-handshake"></i>
                                                                        <?php echo htmlspecialchars($job['negotiable']) ? "Salary Negotiable" : "Salary Fixed"; ?>

                                                                  </span>
                                                                  <?php if ($job['expiry_date']): ?>
                                                                        <span class="text-sm <?php echo htmlspecialchars(strtotime($job['expiry_date'])) < time() ? 'text-red-600' : 'text-gray-500'; ?>">
                                                                              <i class="fas fa-hourglass-end mr-1 text-orange-500"></i>
                                                                              Expires: <?php echo date('M, d, Y', strtotime($job['expiry_date'])); ?>
                                                                        </span>
                                                                  <?php endif; ?>
                                                            </div>
                                                      </div>

                                                      <div class="flex md:flex-col items-end justify-between mt-4 md:mt-0 md:ml-6">
                                                            <div class="flex space-x-2">
                                                                  <a href="edit-job.php?job=<?php echo htmlspecialchars($job['id']) ?>"
                                                                        class="p-2 text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition"
                                                                        title="Edit Job">
                                                                        <i class="fas fa-edit"></i>
                                                                  </a>
                                                                  <a href="applications.php?job_id=<?php echo htmlspecialchars($job['id']) ?>"
                                                                        class="p-2 text-gray-600 hover:text-green-600 hover:bg-green-50 rounded-lg transition"
                                                                        title="View Applications">
                                                                        <i class="fas fa-users"></i>
                                                                  </a>

                                                                  <form method="POST" onsubmit="return confirm('Are you sure you want to delete this job post?')">
                                                                        <input type="hidden" name="delete_job" value="<?php echo htmlspecialchars($job['id']); ?>">
                                                                        <button type="submit" class="p-2 text-gray-600 hover:text-red-600">
                                                                              <i class="fas fa-trash"></i>
                                                                        </button>
                                                                  </form>
                                                            </div>
                                                            <a href="job-details.php?job=<?php echo htmlspecialchars($job['id']) ?>"
                                                                  class="mt-2 text-sm text-indigo-600 hover:text-indigo-800">
                                                                  View Details <i class="fas fa-arrow-right ml-1"></i>
                                                            </a>
                                                      </div>
                                                </div>
                                          </div>
                                    <?php endforeach; ?>
                              <?php endif; ?>
                        </div>
                  </div>
            </div>
      </div>
</body>

</html>

<script>
      const form = document.getElementById('filterForm');

      document.querySelectorAll('#filterForm select').forEach(select => {
            select.addEventListener('change', () => {
                  form.submit();
            })
      })

      let timeout = null;
      document.getElementById("search").addEventListener('input', function() {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                  form.submit();
            }, 1000);
      });
</script>