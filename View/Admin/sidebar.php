<?php

function getCurrentPageName($pageName)
{
      return basename($_SERVER['PHP_SELF']) == $pageName ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-slate-800 hover:text-white';
}
?>

<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 max-h-screen bg-slate-900 text-white transform -translate-x-full md:translate-x-0 md:static md:block shadow-xl">
      <div class="p-6 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-indigo-400">JobSpark <span class="text-white text-xs block opacity-70">ADMIN PANEL</span></h1>
            <button id="closeBtn" class="md:hidden text-gray-400 hover:text-white">
                  <i class="fas fa-times text-xl"></i>
            </button>
      </div>

      <nav class="mt-4 px-4 space-y-1">
            <a href="adminDashboard.php" class="flex items-center py-3 px-4 rounded-lg transition <?php echo getCurrentPageName('adminDashboard.php') ?>">
                  <i class="fas fa-chart-line w-6"></i> Overview
            </a>
            <a href="verifyCompanies.php" class="flex items-center py-3 px-4 rounded-lg transition <?php echo getCurrentPageName('verifyCompanies.php') ?>">
                  <i class="fas fa-building w-6"></i> Verify Companies
            </a>
            <a href="pendingJobs.php" class="flex items-center py-3 px-4 rounded-lg transition <?php echo getCurrentPageName('pendingJobs.php') ?>">
                  <i class="fas fa-briefcase w-6"></i> Pending Jobs
            </a>
            <a href="jobseekersManagement.php" class="flex items-center py-3 px-4 rounded-lg transition <?php echo getCurrentPageName('jobseekersManagement.php') ?>">
                  <i class="fas fa-users w-6"></i> View Jobseekers
            </a>
      </nav>

      <div class="absolute bottom-0 w-full p-6 border-t border-slate-800">
            <a href="logout.php" class="flex items-center text-red-400 hover:text-red-300">
                  <i class="fas fa-sign-out-alt w-6"></i> Logout
            </a>
      </div>
</aside>