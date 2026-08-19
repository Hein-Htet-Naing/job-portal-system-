<?php
require __DIR__ . '/../../vendor/autoload.php';

use Lupid\JobSeeker\Model\CompanyModel;
use Lupid\JobSeeker\Model\JobSeekerModel;
use Lupid\JobSeeker\Model\JobListingModel;
use Helper\Flash;
use Helper\Auth;

Auth::checkUser('admin');
$success = Flash::get('success');
$error   = Flash::get('error');


$companyModel = new CompanyModel();
$jobSeekerModel = new JobSeekerModel();
$jobListingModel = new JoblistingModel();

$joblist = $jobListingModel->getPendingJobPosts("", "pending", 3, 0);
$verifyCompanies = $companyModel->getAllCompaninesNotVerified("", 3, 0);
$activeJobseekers = $jobSeekerModel->getAllUsers("", true, 3, 0);


?>

<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark Admin | Responsive</title>
      <script src="https://cdn.tailwindcss.com"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
      <style>
            #sidebar {
                  transition: transform 0.3s ease-in-out;
            }
      </style>
</head>

<body class="bg-gray-100 font-sans antialiased relative">
      <?php if ($error): ?>
            <div class="absolute top-10 left-[50%] transform -translate-x-[50%] z-50 mb-6 p-4 rounded-lg border alert-error">
                  <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-3"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                  </div>
            </div>
      <?php endif; ?>

      <?php if ($success): ?>
            <div class="absolute top-10 left-[50%] transform -translate-x-[50%] z-50mb-6 p-4 rounded-lg border alert-success">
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


      <div class="flex max-h-screen relative">
            <?php include 'sidebar.php'; ?>

            <div id="overlay" class="fixed inset-0 bg-black opacity-50 z-30 hidden md:hidden"></div>

            <main class="flex-1 p-4 md:p-8 w-full overflow-y-auto">

                  <div class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-800">Administrator Overview</h2>
                        <p class="text-gray-500">Welcome back! Here is what's happening today.</p>
                  </div>

                  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 mb-8">
                        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                              <div class="flex items-center justify-between">
                                    <div>
                                          <p class="text-gray-500 text-sm">New Companies</p>
                                          <h3 class="text-2xl font-bold text-gray-800">12</h3>
                                    </div>
                                    <div class="bg-blue-100 p-3 rounded-lg text-blue-600"><i class="fas fa-building"></i></div>
                              </div>
                        </div>
                        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                              <div class="flex items-center justify-between">
                                    <div>
                                          <p class="text-gray-500 text-sm">Pending Jobs</p>
                                          <h3 class="text-2xl font-bold text-orange-600">45</h3>
                                    </div>
                                    <div class="bg-orange-100 p-3 rounded-lg text-orange-600"><i class="fas fa-clock"></i></div>
                              </div>
                        </div>
                        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm sm:col-span-2 lg:col-span-1">
                              <div class="flex items-center justify-between">
                                    <div>
                                          <p class="text-gray-500 text-sm">Active Seekers</p>
                                          <h3 class="text-2xl font-bold text-indigo-600">1,204</h3>
                                    </div>
                                    <div class="bg-indigo-100 p-3 rounded-lg text-indigo-600"><i class="fas fa-user-graduate"></i></div>
                              </div>
                        </div>
                  </div>

                  <div class="space-y-8">

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                              <div class="p-5 border-b flex justify-between items-center bg-gray-50">
                                    <h3 class="font-bold text-gray-700">Company Verification Queue</h3>
                              </div>
                              <div class="overflow-x-auto relative">

                                    <table class="w-full text-left min-w-[600px]">
                                          <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-bold border-b">
                                                <tr>
                                                      <th class="px-6 py-4">Company Details</th>
                                                      <th class="px-6 py-4 text-center">Reg. Date</th>
                                                      <th class="px-6 py-4 text-right">Action</th>
                                                </tr>
                                          </thead>
                                          <tbody class="divide-y divide-gray-100">
                                                <?php foreach ($verifyCompanies as $company) : ?>
                                                      <tr>
                                                            <td class="px-6 py-4 group">

                                                                  <div class="cursor-help">
                                                                        <div class="font-bold text-gray-800 hover:text-indigo-600 transition">
                                                                              <?= htmlspecialchars($company['company_name']) ?>
                                                                        </div>
                                                                        <div class="text-sm text-gray-500">
                                                                              <?= htmlspecialchars($company['email']) ?>
                                                                        </div>
                                                                  </div>

                                                                  <div class="invisible hidden group-hover:visible group-hover:block transition-all duration-300 absolute left-[20%] top-0 ml-4 z-100 w-72 p-5 bg-white border border-gray-200 shadow-2xl rounded-xl pointer-events-none">
                                                                        <div class="flex items-center gap-3 mb-3">
                                                                              <div class="w-12 h-12 bg-indigo-100 text-indigo-700 rounded-lg flex items-center justify-center font-bold text-xl">
                                                                                    <?php if (!empty($company['logo_path'])): ?>
                                                                                          <img src="../../uploads/company/<?php echo htmlspecialchars($company['logo_path']); ?>"
                                                                                                alt="Company Logo"
                                                                                                class="w-full h-full object-fit p-2">
                                                                                    <?php else: ?>
                                                                                          <?= strtoupper(substr($company['company_name'], 0, 1)) ?>
                                                                                    <?php endif; ?>
                                                                              </div>
                                                                              <div>
                                                                                    <h4 class="font-bold text-gray-900"><?= htmlspecialchars($company['company_name']) ?></h4>
                                                                                    <p class="text-xs text-green-600 font-medium italic">Verified Registration</p>
                                                                              </div>
                                                                        </div>

                                                                        <div class="space-y-2 text-sm text-gray-600">
                                                                              <p><i class="fas fa-envelope mr-2 text-gray-400"></i> <?= htmlspecialchars($company['email']) ?></p>
                                                                              <p><i class="fas fa-globe mr-2 text-gray-400"></i> www.<?= strtolower(str_replace(' ', '', $company['company_name'])) ?>.com</p>
                                                                              <p><i class="fas fa-map-marker-alt mr-2 text-gray-400"></i> <?= htmlspecialchars($company['city']) ?></p>
                                                                        </div>

                                                                        <div class="mt-4 pt-3 border-t border-gray-100">
                                                                              <p class="text-xs text-gray-400 leading-relaxed">
                                                                                    This company has applied to join JobSpark. Review their business license before approving.
                                                                              </p>
                                                                        </div>

                                                                        <div class="absolute left-0 top-6 -ml-2 w-4 h-4 bg-white border-l border-b border-gray-200 rotate-45"></div>
                                                                  </div>
                                                            </td>

                                                            <td class="px-6 py-4 text-center text-sm text-gray-600">
                                                                  <?= date('d M Y', strtotime($company['created_at'])); ?>
                                                            </td>

                                                            <td class="px-6 py-4 text-right">
                                                                  <form method="POST" action="../../src/EndPoint/CompanyPendingProcess.php" class="flex justify-end gap-2">
                                                                        <button type="submit" name="approved" value="<?= htmlspecialchars($company['id']) ?>" class="bg-green-600 text-white px-3 py-1.5 rounded text-xs font-bold hover:bg-green-700">Approve</button>
                                                                        <button type="submit" name="rejected" value="<?= htmlspecialchars($company['id']) ?>" class="text-red-500 px-3 py-1.5 rounded text-xs font-bold hover:bg-red-50 border border-red-100">Reject</button>
                                                                  </form>
                                                            </td>
                                                      </tr>
                                                <?php endforeach; ?>
                                          </tbody>
                                    </table>
                              </div>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                              <div class="p-5 border-b bg-gray-50">
                                    <h2 class="font-bold text-gray-700 text-lg">Job Post Approvals</h2>
                              </div>
                              <div class="overflow-x-auto">
                                    <table class="w-full text-left min-w-[600px]">
                                          <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-bold border-b">
                                                <tr>
                                                      <th class="px-6 py-4">Job Title</th>
                                                      <th class="px-6 py-4">Company</th>
                                                      <th class="px-6 py-4">Subscription</th>
                                                      <th class="px-6 py-4 text-right">Actions</th>
                                                </tr>
                                          </thead>

                                          <tbody class="divide-y divide-gray-100">
                                                <?php foreach ($joblist as $job): ?>
                                                      <tr>
                                                            <td class="px-6 py-4 font-medium text-gray-800"><?= htmlspecialchars($job['title']) ?></td>
                                                            <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($job['company_name']) ?></td>
                                                            <td class="px-6 py-4"><span class="bg-purple-100 text-purple-700 text-xs px-2 py-1 rounded"><?= strtoupper(htmlspecialchars($job['plan_type'])) ?></span></td>
                                                            <td class="px-6 py-4">
                                                                  <form method="POST" action="../../src/EndPoint/JobApprovalProcess.php" class="flex justify-end gap-2">
                                                                        <button name="approved" value="<?= htmlspecialchars($job['id']) ?>" class="bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700">Approve</button>
                                                                        <button name="rejected" value="<?= htmlspecialchars($job['id']) ?>" class="bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700">Reject</button>
                                                                  </form>
                                                            </td>
                                                      </tr>
                                                <?php endforeach; ?>
                                          </tbody>
                                    </table>
                              </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                              <div class="p-5 border-b bg-gray-50">
                                    <h3 class="font-bold text-gray-700 text-lg">Registered Jobseekers</h3>
                              </div>
                              <div class="overflow-x-auto">
                                    <table class="w-full text-left min-w-[600px]">
                                          <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-bold border-b">
                                                <tr>
                                                      <th class="px-6 py-4">Seeker</th>
                                                      <th class="px-6 py-4">Location</th>
                                                      <th class="px-6 py-4 text-center">Status</th>
                                                </tr>
                                          </thead>
                                          <tbody class="divide-y divide-gray-100">
                                                <?php foreach ($activeJobseekers as $js) : ?>
                                                      <tr>
                                                            <td class="px-6 py-4">
                                                                  <div class="flex items-center">
                                                                        <div class="w-10 h-10 rounded-full bg-indigo-500 text-white flex items-center justify-center font-bold mr-3 shadow-inner">
                                                                              <?php if (!empty($js['profile_picture'])): ?>
                                                                                    <img src="../../uploads/jobseeker/profile/<?php echo htmlspecialchars($js['profile_picture']); ?>"
                                                                                          alt="Profile Picture"
                                                                                          class="w-full h-full object-cover rounded-full">
                                                                              <?php else: ?>
                                                                                    <?php echo strtoupper(substr($js['first_name'], 0, 1) . substr($js['last_name'], 0, 1)); ?>
                                                                              <?php endif; ?>
                                                                        </div>
                                                                        <div>
                                                                              <div class="font-bold text-gray-800"><?= htmlspecialchars($js['first_name']) . "" . htmlspecialchars($js['last_name']) ?></div>
                                                                              <div class="text-xs text-gray-500">Member since <?= htmlspecialchars(date("Y", strtotime($js['created_at']))) ?></div>
                                                                        </div>
                                                                  </div>
                                                            </td>

                                                            <td class="px-6 py-5 text-sm text-gray-600"><?= htmlspecialchars($js['location']) ?></td>
                                                            <td class="px-6 py-5 text-center">
                                                                  <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-[10px] font-bold uppercase tracking-wider"><?= htmlspecialchars($js['is_available'] ? "active" : "inactive") ?></span>
                                                            </td>
                                                      </tr>
                                                <?php endforeach; ?>
                                          </tbody>
                                    </table>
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
      <script src="../js/message.js "> </script>
</body>

</html>