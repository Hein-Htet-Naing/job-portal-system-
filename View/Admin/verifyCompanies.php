<?php
require __DIR__ . '/../../vendor/autoload.php';

use Lupid\JobSeeker\Model\CompanyModel;
use Helper\Flash;
use Helper\Auth;

Auth::checkUser('admin');
$companyModel = new CompanyModel();
$success = Flash::get('success');
$error   = Flash::get('error');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
      $search = $_GET['search'] ?? '';
      $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
      $limit = 10;
      $offset = ($page - 1) * $limit;
      $verifyCompanies = $companyModel->getAllCompaninesNotVerified($search, $limit, $offset);
      $totalCompanies = $companyModel->countCompaniesNotverified($search);
      $totalPages = ceil($totalCompanies / $limit);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Company Verification | JobSpark Admin</title>
      <script src="https://cdn.tailwindcss.com"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-slate-50 font-sans">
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
            <main class="flex-1 p-6 md:p-10 max-h-screen overflow-y-auto">
                  <div class="mb-8">
                        <nav class="text-sm text-gray-500 mb-2">
                              <a href="adminDashboard.php" class="hover:text-indigo-600">Dashboard</a> /
                              <span class="text-gray-800 font-medium">Company Verification</span>
                        </nav>
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                              <div>
                                    <h1 class="text-2xl font-bold text-gray-900">Pending Verifications</h1>
                                    <p class="text-gray-600">Review and approve company registrations to allow them to post jobs.</p>
                              </div>
                              <div class="flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
                                    <span class="text-sm font-semibold text-gray-500 mr-2">Total Pending:</span>
                                    <span class="bg-orange-100 text-orange-700 px-2.5 py-0.5 rounded-full text-sm font-bold"><?= htmlspecialchars($totalCompanies) ?></span>
                              </div>
                        </div>
                  </div>

                  <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm mb-6 flex flex-col md:flex-row gap-4 justify-between">
                        <form method="GET" class="relative flex-1 w-full md:w-auto">
                              <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                              <input id="search" name="search" type="text" placeholder="Search by company name or email..."
                                    class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </form>
                  </div>

                  <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                              <table class="w-full text-left">
                                    <thead class="bg-gray-50 border-b border-gray-200">
                                          <tr>
                                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Company</th>
                                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Industry</th>
                                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Docs</th>
                                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Submitted</th>
                                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Actions</th>
                                          </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                          <?php foreach ($verifyCompanies as $company): ?>
                                                <div id="review-modal-<?= htmlspecialchars($company['id']) ?>" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
                                                      <div class="bg-white rounded-2xl max-w-2xl w-full shadow-2xl overflow-hidden">
                                                            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                                                                  <h3 class="text-xl font-bold text-gray-900">Detailed Company Review</h3>
                                                                  <button onclick="toggleModal(<?= htmlspecialchars($company['id']) ?>)" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
                                                            </div>
                                                            <div class="p-6 max-h-[70vh] overflow-y-auto">
                                                                  <div class="grid grid-cols-2 gap-6 mb-6">
                                                                        <div>
                                                                              <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Company Website</label>
                                                                              <a href="<?= htmlspecialchars($company['website']) ?>" class="text-indigo-600 hover:underline"><?= htmlspecialchars($company['website'])  ?? "No website." ?></a>
                                                                        </div>
                                                                        <div>
                                                                              <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Tax ID / Reg Number</label>
                                                                              <p class="text-gray-900 font-medium">TX-99081122</p>
                                                                        </div>
                                                                  </div>
                                                                  <div class="mb-6">
                                                                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Company Description</label>
                                                                        <p class="text-gray-700 leading-relaxed">
                                                                              <?= htmlspecialchars($company['about']) ?? "No description available." ?>
                                                                        </p>
                                                                  </div>
                                                                  <div class="bg-gray-50 p-4 rounded-xl border border-dashed border-gray-300 text-center">
                                                                        <i class="fas fa-file-contract text-3xl text-gray-300 mb-2"></i>
                                                                        <p class="text-sm text-gray-500">Business License Document (Preview Not Available)</p>
                                                                        <a href="../../uploads/license/license.pdf" download class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                                                              <i class="fas fa-file-pdf mr-1"></i> Download to Verify
                                                                        </a>
                                                                  </div>
                                                            </div>
                                                            <div class="p-6 bg-gray-50 flex flex-col md:flex-row gap-3">
                                                                  <form method="POST" action="../../src/EndPoint/CompanyPendingProcess.php" class="flex justify-end gap-2">
                                                                        <button type="submit" name="approved" value="<?= htmlspecialchars($company['id']) ?>" class="flex-1 bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 shadow-md transition">Approve Company</button>
                                                                        <button type="submit" name="rejected" value="<?= htmlspecialchars($company['id']) ?>" class="flex-1 bg-white border border-red-200 text-red-600 py-3 rounded-xl font-bold hover:bg-red-50 transition">Reject Application</button>
                                                                  </form>
                                                            </div>
                                                      </div>
                                                </div>
                                                <tr class="hover:bg-gray-50 transition">
                                                      <td class="px-6 py-4">
                                                            <div class="flex items-center">
                                                                  <div class="w-10 h-10 rounded bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold mr-3">
                                                                        <?php if (!empty($company['logo_path'])): ?>
                                                                              <img src="../../uploads/company/<?php echo htmlspecialchars($company['logo_path']); ?>"
                                                                                    alt="Company Logo"
                                                                                    class="w-full h-full object-fit p-2">
                                                                        <?php else: ?>
                                                                              <?= strtoupper(substr($company['company_name'], 0, 2)) ?>
                                                                        <?php endif; ?>

                                                                  </div>
                                                                  <div>
                                                                        <div class="font-bold text-gray-900"><?= htmlspecialchars($company['company_name']) ?></div>
                                                                        <div class="text-xs text-gray-500"><?= htmlspecialchars($company['email']) ?></div>
                                                                  </div>
                                                            </div>
                                                      </td>
                                                      <td class="px-6 py-4">
                                                            <span class="text-sm text-gray-700"><?= htmlspecialchars($company['industry']) ?></span>
                                                      </td>
                                                      <td class="px-6 py-4 text-center">
                                                            <a href="../../uploads/license/license.pdf" download class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                                                  <i class="fas fa-file-pdf mr-1"></i> License.pdf
                                                            </a>
                                                      </td>
                                                      <td class="px-6 py-4 text-sm text-gray-600">
                                                            <?= date("d M Y", strtotime(htmlspecialchars($company['created_at']))) ?>
                                                      </td>
                                                      <td class="px-6 py-4 text-right">
                                                            <div class="flex justify-end gap-2">
                                                                  <button onclick="toggleModal(<?= htmlspecialchars($company['id']) ?>)" class="bg-white border border-gray-300 text-gray-700 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-gray-50">Review</button>
                                                            </div>
                                                      </td>
                                                </tr>
                                          <?php endforeach; ?>
                                    </tbody>
                              </table>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
                              <span class="text-sm text-gray-500">Showing 1 to 10 of <?= htmlspecialchars($totalCompanies) ?> companies</span>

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
            function toggleModal(id) {
                  const modal = document.getElementById("review-modal-" + id);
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