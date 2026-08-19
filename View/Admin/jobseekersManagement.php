<?php
require __DIR__ . '/../../vendor/autoload.php';

use Lupid\JobSeeker\Model\JobSeekerModel;
use Helper\Flash;
use Helper\HTTP;
use Helper\Auth;

Auth::checkUser('admin');
$success = Flash::get('success');
$error   = Flash::get('error');
$jobSeekerModel = new JobSeekerModel();
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
      $search = $_GET['search'] ?? '';
      $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
      $limit = 10;
      $offset = ($page - 1) * $limit;
      $activeJobseekers = $jobSeekerModel->getAllUsers($search, true, $limit, $offset);
      // var_dump($joblist);
      $totalJobseekers = $jobSeekerModel->countJobseekers($search, true);
      $totalPages = ceil($totalJobseekers / $limit);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      if (isset($_POST['blocked'])) {
            $jobSeekerId = $_POST['blocked'];
            $isBlocked = $jobSeekerModel->updateAvailability($jobSeekerId, false);
            if ($isBlocked) {
                  Flash::set('success', "User Blocked Successfully!");
                  HTTP::redirect("View/Admin/jobseekersManagement.php");
                  exit();
            } else {
                  Flash::set('error', "Failed to Block User!");
                  HTTP::redirect("View/Admin/jobseekersManagement.php");
                  exit();
            }
      }
}




?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Manage Jobseekers | JobSpark Admin</title>
      <script src="https://cdn.tailwindcss.com"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-slate-50 font-sans antialiased">
      <?php if ($error): ?>
            <div class="absolute bg-red-300 top-10 left-[50%] transform -translate-x-[50%] z-50 mb-6 p-4 rounded-lg border alert-error">
                  <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-3"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                  </div>
            </div>
      <?php endif; ?>

      <?php if ($success): ?>
            <div class="absolute bg-green-300 top-10 left-[50%] transform -translate-x-[50%] z-50mb-6 p-4 rounded-lg border alert-success">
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
            <main class="flex-1 p-4 md:p-10 max-h-screen overflow-y-auto">
                  <nav class="text-sm text-gray-500 mb-2">
                        <a href="adminDashboard.php" class="hover:text-indigo-600">Dashboard</a> /
                        <span class="text-gray-800 font-medium">View Jobseeker</span>
                  </nav>
                  <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                              <h1 class="text-2xl font-bold text-gray-900">Jobseeker Directory</h1>
                              <p class="text-gray-500 text-sm">Monitor user activity and manage jobseeker accounts.</p>
                        </div>
                        <div class="bg-white px-6 py-3 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-4">
                              <div class="text-center border-r pr-4 border-gray-100">
                                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest">Total Users</p>
                                    <p class="text-xl font-bold text-indigo-600"><?= htmlspecialchars($totalJobseekers) ?></p>
                              </div>
                        </div>
                  </div>

                  <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm mb-6 flex flex-wrap gap-3">
                        <form method="GET" class="relative flex-1 min-w-[300px]">
                              <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                              <input id="search" name="search" type="text" placeholder="Search by name, email, or location..."
                                    class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none transition">
                        </form>
                  </div>

                  <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                              <table class="w-full text-left min-w-[900px]">
                                    <thead class="bg-gray-50 border-b border-gray-200">
                                          <tr>
                                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">User Info</th>
                                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Location</th>
                                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-center">Status</th>
                                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-right">Management</th>
                                          </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                          <?php foreach ($activeJobseekers as $js): ?>
                                                <div id="seekerModel-<?= htmlspecialchars($js['id']) ?>" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
                                                      <div class="bg-white rounded-3xl w-full max-w-lg shadow-2xl overflow-hidden animate-in fade-in slide-in-from-bottom-4 duration-300">
                                                            <div class="relative h-32 bg-indigo-600">
                                                                  <button onclick="toggleModal(<?= htmlspecialchars($js['id']) ?>)" class="absolute top-4 right-4 text-white/80 hover:text-white transition">
                                                                        <i class="fas fa-times text-xl"></i>
                                                                  </button>
                                                                  <div class="absolute -bottom-10 left-8">
                                                                        <div class="w-20 h-20 rounded-2xl bg-white p-1 shadow-lg">
                                                                              <div class="w-full h-full rounded-xl bg-slate-200 flex items-center justify-center text-2xl font-bold text-slate-400 uppercase">
                                                                                    JD
                                                                              </div>
                                                                        </div>
                                                                  </div>
                                                            </div>

                                                            <div class="pt-14 px-8 pb-8">
                                                                  <div class="mb-6">
                                                                        <h2 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($js['first_name']) ?> <?= htmlspecialchars($js['last_name']) ?></h2>
                                                                  </div>

                                                                  <div class="grid grid-cols-2 gap-4 mb-8">
                                                                        <div class="space-y-1">
                                                                              <span class="text-[10px] text-gray-400 font-black uppercase tracking-widest">Email</span>
                                                                              <p class="text-sm font-medium text-gray-800"><?= htmlspecialchars($js['email']) ?></p>
                                                                        </div>
                                                                        <div class="space-y-1">
                                                                              <span class="text-[10px] text-gray-400 font-black uppercase tracking-widest">Phone</span>
                                                                              <p class="text-sm font-medium text-gray-800">+<?= htmlspecialchars($js['phone']) ?></p>
                                                                        </div>
                                                                  </div>

                                                                  <div class="mb-8">
                                                                        <?php if (!empty($js['resume_path'])): ?>
                                                                              <span class="text-[10px] text-gray-400 font-black uppercase tracking-widest block mb-2">Resume</span>
                                                                              <a href="../../uploads/jobseeker/resume/<?php echo htmlspecialchars($js['resume_path']); ?>" download class="flex items-center justify-between p-3 bg-slate-50 border border-slate-200 rounded-xl group hover:border-indigo-300 transition">
                                                                                    <span class="text-sm font-semibold text-slate-600 group-hover:text-indigo-600 transition">
                                                                                          <i class="fas fa-file-pdf mr-2 text-red-500"></i> <?= htmlspecialchars($js['first_name']) ?>_<?= htmlspecialchars($js['last_name']) ?>_CV.pdf
                                                                                    </span>
                                                                                    <i class="fas fa-download text-slate-300 group-hover:text-indigo-600"></i>
                                                                              </a>
                                                                        <?php else: ?>
                                                                              <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 text-center">
                                                                                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                                                          <i class="fas fa-exclamation-triangle text-yellow-600 text-3xl"></i>
                                                                                    </div>
                                                                                    <h5 class="font-bold text-gray-800 mb-2">No Resume Uploaded</h5>
                                                                              </div>
                                                                        <?php endif; ?>
                                                                  </div>
                                                            </div>
                                                      </div>
                                                </div>
                                                <tr class="hover:bg-slate-50 transition">
                                                      <td class="px-6 py-5">
                                                            <div class="flex items-center gap-3">
                                                                  <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 text-white flex items-center justify-center font-bold text-sm">
                                                                        JD
                                                                  </div>
                                                                  <div>
                                                                        <div class="font-bold text-gray-900"><?= htmlspecialchars($js['first_name']) ?> <?= htmlspecialchars($js['first_name']) ?></div>
                                                                        <div class="text-xs text-gray-500"><?= htmlspecialchars($js['email']) ?></div>
                                                                  </div>
                                                            </div>
                                                      </td>
                                                      <td class="px-6 py-5 text-sm text-gray-600"><?= htmlspecialchars($js['location']) ?></td>
                                                      <td class="px-6 py-5 text-center">
                                                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-[10px] font-bold uppercase tracking-wider"><?= htmlspecialchars($js['is_available'] ? "active" : "inactive") ?></span>
                                                      </td>
                                                      <td class="px-6 py-5 text-right">
                                                            <div class="flex justify-end gap-2">
                                                                  <button onclick="toggleModal(<?= htmlspecialchars($js['id']) ?>)" class="p-2 text-gray-400 hover:text-indigo-600 transition" title="View Profile">
                                                                        <i class="fas fa-id-card"></i>
                                                                  </button>
                                                                  <form method="POST" onsubmit="return confirm('Are you sure you want to block this user?');">
                                                                        <button name="blocked" value="<?= htmlspecialchars($js['id']) ?>" class="p-2 text-gray-400 hover:text-red-500 transition" title="Block User">
                                                                              <i class="fas fa-ban"></i>
                                                                        </button>
                                                                  </form>
                                                            </div>
                                                      </td>
                                                </tr>
                                          <?php endforeach; ?>
                                    </tbody>
                              </table>
                              <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
                                    <span class="text-sm text-gray-500">Showing 1 to 10 of <?= htmlspecialchars($totalJobseekers) ?> Jobs</span>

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
            function toggleModal(id) {
                  const modal = document.getElementById("seekerModel-" + id);
                  modal.classList.toggle('hidden');
            }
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