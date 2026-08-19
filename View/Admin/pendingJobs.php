<?php
require __DIR__ . '/../../vendor/autoload.php';

use Helper\Format;
use Lupid\JobSeeker\Model\JobListingModel;
use Helper\Flash;
use Helper\Auth;

Auth::checkUser('admin');

$jobListingModel = new JoblistingModel();

$success = Flash::get('success');
$error   = Flash::get('error');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
      $search = $_GET['search'] ?? '';
      $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
      $limit = 10;
      $offset = ($page - 1) * $limit;
      $joblist = $jobListingModel->getPendingJobPosts($search, "pending", $limit, $offset);
      // var_dump($joblist);
      $totaljobs = $jobListingModel->countPendingJobPosts($search, "pending");
      $totalPages = ceil($totaljobs / $limit);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Job Approvals | JobSpark Admin</title>
      <script src="https://cdn.tailwindcss.com"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-gray-50 font-sans antialiased">
      <?php if ($error): ?>
            <div class="absolute bg-red-300 top-10 bg-red-300 left-[50%] transform -translate-x-[50%] z-50 mb-6 p-4 rounded-lg border alert-error">
                  <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-3"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                  </div>
            </div>
      <?php endif; ?>

      <?php if ($success): ?>
            <div class="absolute bg-green-300 top-10 bg-green-300 left-[50%] transform -translate-x-[50%] z-50mb-6 p-4 rounded-lg border alert-success">
                  <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                  </div>
            </div>
      <?php endif; ?>
      <header class="md:hidden bg-slate-900 text-white p-4 flex justify-between items-center sticky top-0 z-50 shadow-md">
            <h1 class="text-xl font-bold text-indigo-400">JobSpark</h1>
            <button id="menuBtn" class="text-2xl focus:outline-none">
                  <i class="fas fa-bars"></i>
            </button>
      </header>
      <div class="flex min-h-screen">
            <?php include 'sidebar.php'; ?>
            <div id="overlay" class="fixed inset-0 bg-black opacity-50 z-30 hidden md:hidden"></div>
            <main class="flex-1 p-6 md:p-10 max-h-screen overflow-y-auto">
                  <nav class="text-sm text-gray-500 mb-2">
                        <a href="adminDashboard.php" class="hover:text-indigo-600">Dashboard</a> /
                        <span class="text-gray-800 font-medium">Jobs Post Approvals</span>
                  </nav>
                  <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">

                        <div>
                              <h1 class="text-2xl font-bold text-gray-900">Job Post Approvals</h1>
                              <p class="text-gray-500 text-sm">Review submitted job listings before they are visible to job seekers.</p>
                        </div>
                        <div class="flex gap-3">
                              <div class="bg-white px-4 py-2 rounded-xl border border-gray-200 shadow-sm text-center">
                                    <p class="text-xs text-gray-400 font-bold uppercase">Pending</p>
                                    <p class="text-xl font-bold text-orange-600"><?= htmlspecialchars($totaljobs) ?></p>
                              </div>
                        </div>
                  </div>

                  <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm mb-6 flex flex-col md:flex-row gap-4 justify-between">
                        <form method="GET" class="relative flex-1 w-full md:w-auto">
                              <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                              <input id="search" name="search" type="text" placeholder="Search job title, company name or city..."
                                    class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </form>
                  </div>

                  <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                              <table class="w-full text-left min-w-[800px]">
                                    <thead class="bg-gray-50 border-b border-gray-200">
                                          <tr>
                                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Job Title & Company</th>
                                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Job Type</th>
                                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Salary Range</th>
                                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Date Submitted</th>
                                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-right">Actions</th>
                                          </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                          <?php foreach ($joblist as $job): ?>
                                                <div id="jobModal-<?= $job['id'] ?>" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
                                                      <div class="bg-white rounded-3xl w-full max-w-2xl shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
                                                            <div class="p-6 border-b flex justify-between items-center bg-gray-50">
                                                                  <div>
                                                                        <h3 class="text-xl font-bold text-gray-900">Review Job Post</h3>
                                                                        <p class="text-sm text-gray-500">Check for prohibited content or errors.</p>
                                                                  </div>
                                                                  <button onclick="closeJobModal(<?= htmlspecialchars($job['id']) ?>)" class="text-gray-400 hover:text-gray-600 text-xl"><i class="fas fa-times"></i></button>
                                                            </div>

                                                            <div class="p-8 max-h-[60vh] overflow-y-auto">
                                                                  <div class="flex items-center gap-4 mb-6">
                                                                        <div class="w-16 h-16 rounded bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold mr-3">
                                                                              <?php if (!empty($job['logo_path'])): ?>
                                                                                    <img src="../../uploads/company/<?php echo htmlspecialchars($job['logo_path']); ?>"
                                                                                          alt="Company Logo"
                                                                                          class="w-full h-full object-fit p-2">
                                                                              <?php else: ?>
                                                                                    <?= strtoupper(substr($job['company_name'], 0, 2)) ?>
                                                                              <?php endif; ?>

                                                                        </div>
                                                                        <div>
                                                                              <h2 class="text-2xl font-extrabold text-gray-900"><?= htmlspecialchars($job['title']) ?></h2>
                                                                              <p class="text-indigo-600 font-semibold"><?= htmlspecialchars($job['company_name']) ?> • <?= htmlspecialchars(strtoupper($job['job_type'])) ?></p>
                                                                        </div>
                                                                  </div>

                                                                  <div class="grid grid-cols-2 gap-4 mb-8">
                                                                        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                                                                              <span class="text-xs text-gray-400 font-bold uppercase">Experience Level</span>
                                                                              <p class="text-gray-900 font-bold"><?= htmlspecialchars(strtoupper($job['experience_level'])) ?></p>
                                                                        </div>
                                                                        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                                                                              <span class="text-xs text-gray-400 font-bold uppercase">Location</span>
                                                                              <p class="text-gray-900 font-bold"><?= htmlspecialchars(strtoupper($job['location'])) ?> (Hybrid)</p>
                                                                        </div>
                                                                  </div>

                                                                  <div class="space-y-4">
                                                                        <h4 class="font-bold text-gray-800 border-b pb-2">Job Description</h4>
                                                                        <p class="text-gray-600 leading-relaxed text-sm">
                                                                              <?= htmlspecialchars($job['description']) ?>
                                                                        </p>
                                                                        <h4 class="font-bold text-gray-800 border-b pb-2">Requirements</h4>
                                                                        <p class="text-gray-600 leading-relaxed text-sm">
                                                                              <?= htmlspecialchars($job['requirements']) ?>
                                                                        </p>
                                                                  </div>
                                                            </div>

                                                            <div class="p-6 bg-white border-t flex flex-col md:flex-row gap-3">
                                                                  <form method="POST" action="../../src/EndPoint/JobApprovalProcess.php">
                                                                        <button name="approved" value="<?= htmlspecialchars($job['id']) ?>" class="flex-1 bg-green-600 text-white py-3 rounded-2xl font-bold hover:bg-green-700 shadow-lg shadow-green-200 transition">Approve & Publish</button>
                                                                        <button ame="rejected" value="<?= htmlspecialchars($job['id']) ?>" class="flex-1 bg-white border border-red-200 text-red-600 py-3 rounded-2xl font-bold hover:bg-red-50 transition">Reject Job Post</button>
                                                                  </form>
                                                            </div>
                                                      </div>
                                                </div>
                                                <tr class="hover:bg-slate-50 transition">
                                                      <td class="px-6 py-5">
                                                            <div class="font-bold text-gray-900"><?= htmlspecialchars($job['title']) ?></div>
                                                            <div class="text-sm text-indigo-600 font-medium"><?= htmlspecialchars($job['company_name']) ?></div>
                                                      </td>
                                                      <td class="px-6 py-5 text-sm text-gray-500"><?= htmlspecialchars(strtoupper($job['job_type'])) ?></td>
                                                      <td class="px-6 py-5 text-sm font-semibold text-gray-800">$<?= htmlspecialchars($job['salary_max']) ?> - $<?= htmlspecialchars($job['salary_min']) ?></td>
                                                      <td class="px-6 py-5 text-sm text-gray-500"><?= htmlspecialchars(Format::timeAgo($job['created_at'])) ?></td>
                                                      <td class="px-6 py-5 text-right">
                                                            <div class="flex justify-end gap-2">
                                                                  <button onclick="openJobModal(<?= htmlspecialchars($job['id']) ?>)" class="p-2 text-gray-400 hover:text-indigo-600 transition" title="Quick View">
                                                                        <i class="fas fa-eye"></i> Review
                                                                  </button>
                                                            </div>
                                                      </td>
                                                </tr>
                                          <?php endforeach; ?>
                                    </tbody>
                              </table>
                              <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
                                    <span class="text-sm text-gray-500">Showing 1 to 10 of <?= htmlspecialchars($totaljobs) ?> Jobs</span>

                                    <div class="flex justify-center mt-8">
                                          <nav class="flex items-center space-x-1">
                                                <?php if ($page >= 1): ?>
                                                      <a href="?page=<?= $page - 1 ?>" class="pagination-item">
                                                            <i class="fas fa-chevron-left"></i>
                                                      </a>
                                                <?php endif; ?>

                                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                                                      <a href="?page=<?= $i ?>"
                                                            class="pagination-item <?= $i == $page ? 'active' : '' ?> border border-gray-300 px-3 py-1 rounded-md text-sm font-medium <?= $i == $page ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-gray-100' ?>">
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
                  </div>
            </main>
      </div>


      <script>
            const menuBtn = document.getElementById('menuBtn');
            const closeBtn = document.getElementById('closeBtn');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');

            function toggleSidebar() {
                  sidebar.classList.toggle('-translate-x-full');
                  overlay.classList.toggle('hidden');
            }

            menuBtn.addEventListener('click', toggleSidebar);
            closeBtn.addEventListener('click', toggleSidebar);
            overlay.addEventListener('click', toggleSidebar);
      </script>

      <script>
            function openJobModal(jobId) {
                  const modal = document.getElementById('jobModal-' + jobId);
                  if (modal) {
                        modal.classList.remove('hidden');
                        document.body.style.overflow = 'hidden';
                  }
            }

            function closeJobModal(jobId) {
                  const modal = document.getElementById('jobModal-' + jobId);
                  if (modal) {
                        modal.classList.add('hidden');
                        document.body.style.overflow = 'auto';
                  }
            }

            // Close modal when clicking outside
            document.addEventListener('click', function(event) {
                  if (event.target.classList.contains('bg-black/50')) {
                        event.target.classList.add('hidden');
                        document.body.style.overflow = 'auto';
                  }
            });
      </script>

      <script>
            let timeout = null;
            document.getElementById("search").addEventListener('input', function() {
                  clearTimeout(timeout);
                  timeout = setTimeout(() => {
                        form.submit();
                  }, 1000);
            });
      </script>
      <script src="../js/message.js "> </script>
</body>

</html>