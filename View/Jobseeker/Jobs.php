<?php
require __DIR__ . '/../../vendor/autoload.php';

use Helper\Auth;
use Lupid\JobSeeker\Model\JobSeekerModel;
use Lupid\JobSeeker\Model\JobListingModel;

//check if user is authenticated
Auth::checkUser('jobseeker');


$userId = $_SESSION['user']['id'];
$email = $_SESSION['user']['email'];

$jobseekerModel = new JobSeekerModel();
$jobListingModel = new JobListingModel();


$jobseeker = $jobseekerModel->getuserById($userId);
$jobseekerId = $jobseeker['id'];


if ($_SERVER["REQUEST_METHOD"] === 'GET') {
      $search = $_GET['search'] ?? "";

      $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
      $limit = 10;
      $offset = ($page - 1) * $limit;


      // Filters
      $jobTypes = $_GET['job_type'] ?? [];
      $experience = $_GET['experience'] ?? [];
      $salaryMin = $_GET['salary_min'] ?? '';
      $salaryMax = $_GET['salary_max'] ?? '';
      $datePosted = $_GET['date'] ?? '';
      // var_dump($jobTypes);
      // var_dump($experience);

      $filters = [
            'jobTypes' => $jobTypes,
            'experience' => $experience,
            'salaryMin' => $salaryMin,
            'salaryMax' => $salaryMax,
            'datePosted' => $datePosted,
      ];
      $jobs = $jobListingModel->showJobsForJobseeker($search, $filters,  $limit, $offset);
      $totalJobs = $jobListingModel->countJobsForPagination($search);
      // var_dump($jobs);
      $totalPages = ceil($totalJobs / $limit);
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark | Find Jobs</title>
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

            .job-card:hover {
                  border-color: #0a66c2;
                  transform: translateY(-2px);
            }

            .filter-sidebar {
                  position: sticky;
                  top: 80px;
            }

            .active-filter {
                  background-color: #eef3f8;
                  border-left: 3px solid #0a66c2;
            }

            .range-slider {
                  width: 100%;
            }

            .company-logo {
                  width: 56px;
                  height: 56px;
                  object-fit: cover;
                  border-radius: 8px;
            }

            .job-type-badge {
                  padding: 4px 12px;
                  border-radius: 16px;
                  font-size: 12px;
                  font-weight: 500;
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
      <?php require("navigation.php") ?>


      <!-- Main Content -->
      <main class="max-w-7xl mx-auto px-4 py-6">

            <div class="mb-2 text-sm text-gray-600">
                  <a href="jobseekerDashboard.php" class="hover:text-indigo-600">Home</a>
                  <i class="fas fa-chevron-right mx-2 text-xs"></i>
                  <a href="jobs.php" class="hover:text-indigo-600">Jobs</a>
            </div>
            <!-- Search Header -->
            <div class="bg-white rounded-lg card-shadow p-4 mb-6">
                  <form method="GET" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1 relative">
                              <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                              <input type="text" name="search" placeholder="Job title,city, state or company"
                                    class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                        </div>
                        <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                              Search Jobs
                        </button>
                  </form>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mx-auto">
                  <!-- Filters Sidebar -->
                  <div class="lg:col-span-4">
                        <div class="filter-sidebar">
                              <form method="GET" class="bg-white rounded-lg card-shadow p-4 mb-4">


                                    <!-- Clear Filters -->
                                    <div class="flex justify-between items-center">
                                          <h3 class="font-bold text-gray-800 mb-3 flex items-center">
                                                <i class="fas fa-sliders-h mr-2 text-indigo-600"></i>
                                                Filters
                                          </h3>
                                          <a href="jobs.php" class="text-indigo-600 hover:text-indigo-800">Clear all</a>
                                    </div>

                                    <!-- Job Type Filter -->
                                    <div class="mb-6">
                                          <h4 class="font-medium text-gray-700 mb-2">Job Type</h4>
                                          <div class="space-y-2">
                                                <label class="flex items-center">
                                                      <input type="checkbox" name="job_type[]" value="full_time" class="mr-3 h-4 w-4 text-indigo-600 rounded">
                                                      <span class="text-gray-700">Full-time</span>

                                                </label>
                                                <label class="flex items-center">
                                                      <input type="checkbox" name="job_type[]" value="part_time" class="mr-3 h-4 w-4 text-indigo-600 rounded">
                                                      <span class="text-gray-700">Part-time</span>

                                                </label>
                                                <label class="flex items-center">
                                                      <input type="checkbox" name="job_type[]" value="remote" class="mr-3 h-4 w-4 text-indigo-600 rounded">
                                                      <span class="text-gray-700">Remote</span>

                                                </label>
                                                <label class="flex items-center">
                                                      <input type="checkbox" name="job_type[]" value="contract" class="mr-3 h-4 w-4 text-indigo-600 rounded">
                                                      <span class="text-gray-700">Contract</span>

                                                </label>
                                                <label class="flex items-center">
                                                      <input type="checkbox" name="job_type[]" value="internship" class="mr-3 h-4 w-4 text-indigo-600 rounded">
                                                      <span class="text-gray-700">Internship</span>

                                                </label>
                                          </div>
                                    </div>

                                    <!-- Experience Level -->
                                    <div class="mb-6">
                                          <h4 class="font-medium text-gray-700 mb-2">Experience Level</h4>
                                          <div class="space-y-2">
                                                <label class="flex items-center">
                                                      <input type="checkbox" name="experience[]" value="entry" class="mr-3 h-4 w-4 text-indigo-600 rounded">
                                                      <span class="text-gray-700">Entry Level</span>

                                                </label>
                                                <label class="flex items-center">
                                                      <input type="checkbox" name="experience[]" value="mid" class="mr-3 h-4 w-4 text-indigo-600 rounded">
                                                      <span class="text-gray-700">Mid Level</span>

                                                </label>
                                                <label class="flex items-center">
                                                      <input type="checkbox" name="experience[]" value="senior" class="mr-3 h-4 w-4 text-indigo-600 rounded">
                                                      <span class="text-gray-700">Senior Level</span>

                                                </label>
                                                <label class="flex items-center">
                                                      <input type="checkbox" name="experience[]" value="executive" class="mr-3 h-4 w-4 text-indigo-600 rounded">
                                                      <span class="text-gray-700">Executive</span>

                                                </label>
                                          </div>
                                    </div>

                                    <!-- Salary Range -->
                                    <div class="mb-6">
                                          <h4 class="font-medium text-gray-700 mb-2">Salary Range</h4>
                                          <div class="space-y-4">
                                                <div class="flex space-x-2">
                                                      <input type="number" name="salary_min" placeholder="Min" class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                                      <input type="number" name="salary_max" placeholder="Max" class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                                </div>
                                          </div>
                                    </div>

                                    <!-- Date Posted -->
                                    <div class="mb-6">
                                          <h4 class="font-medium text-gray-700 mb-2">Date Posted</h4>
                                          <div class="space-y-2">
                                                <label class="flex items-center">
                                                      <input type="radio" name="date" value="" class="mr-3 h-4 w-4 text-indigo-600" checked>
                                                      <span class="text-gray-700">Any time</span>
                                                </label>
                                                <label class="flex items-center">
                                                      <input type="radio" name="date" value="24h" class="mr-3 h-4 w-4 text-indigo-600">
                                                      <span class="text-gray-700">Past 24 hours</span>
                                                </label>
                                                <label class="flex items-center">
                                                      <input type="radio" name="date" value="week" class="mr-3 h-4 w-4 text-indigo-600">
                                                      <span class="text-gray-700">Past week</span>
                                                </label>
                                                <label class="flex items-center">
                                                      <input type="radio" name="date" value="month" class="mr-3 h-4 w-4 text-indigo-600">
                                                      <span class="text-gray-700">Past month</span>
                                                </label>
                                          </div>
                                    </div>


                                    <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg font-medium hover:bg-indigo-700 transition">
                                          Apply Filters
                                    </button>
                              </form>
                        </div>
                  </div>

                  <!-- Jobs List -->
                  <div class="lg:col-span-8">
                        <div class="space-y-4">
                              <!-- Job Card 1 -->
                              <?php foreach ($jobs as $job): ?>
                                    <a href="currentJob.php?jobId=<?php echo htmlspecialchars($job['id']) ?>" class="block">
                                          <div class="bg-white rounded-lg card-shadow p-4 hover-shadow transition job-card">
                                                <div class="flex items-start space-x-4">
                                                      <div class="w-20 h-20">
                                                            <?php if (!empty($job['logo_path'])): ?>
                                                                  <img src="../../uploads/company/<?php echo htmlspecialchars($job['logo_path']); ?>"
                                                                        class="w-full h-full object-cover">
                                                            <?php else: ?>
                                                                  <i class="fas fa-building text-gray-400 text-3xl"></i>
                                                            <?php endif; ?>
                                                      </div>
                                                      <div class="flex-1">
                                                            <div class="flex justify-between items-start">
                                                                  <div>
                                                                        <p class="text-lg font-bold text-gray-800 hover:text-indigo-600"><?php echo htmlspecialchars($job['title']); ?></p>
                                                                        <p class="text-gray-600"><?= htmlspecialchars($job['company_name']) ?> • <?= htmlspecialchars($job['location']) ?></p>
                                                                  </div>
                                                                  <span class="job-type-badge bg-green-100 text-green-700"><?= htmlspecialchars(strtoupper($job['job_type'])) ?></span>
                                                            </div>

                                                            <div class="flex items-center mt-2 space-x-4 text-sm text-gray-500">
                                                                  <span><i class="fas fa-dollar-sign mr-1"></i><?= htmlspecialchars($job['salary_min']) ?> -<i class="fas fa-dollar-sign mr-1"></i><?= htmlspecialchars($job['salary_max']) ?></span>
                                                                  <span>
                                                                        <i class="fas fa-clock mr-1"></i>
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

                                                            <p class="mt-3 text-sm text-gray-600 line-clamp-2">
                                                                  <?= htmlspecialchars(substr($job['description'], 0, 150)) ?>
                                                            </p>

                                                            <div class="flex flex-wrap gap-2 mt-3">
                                                                  <?= htmlspecialchars($job['requirements']) ?>
                                                            </div>
                                                      </div>
                                                </div>

                                          </div>
                                    </a>
                              <?php endforeach; ?>
                        </div>

                        <!-- Pagination -->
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
                  </div>

            </div>
      </main>
</body>

</html>