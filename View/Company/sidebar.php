 <?php

      use Lupid\JobSeeker\Model\JobListingModel;
      use Lupid\JobSeeker\Model\SubscriptionModel;
    

      function getCurrentPageName($pageName)
      {
            return basename($_SERVER['PHP_SELF']) == $pageName ? 'active text-white' : 'text-gray-700 hover:bg-indigo-50';
      }

      $jobModel = new JobListingModel();
      // $jobCount = $jobModel->JobCount($co_data['id']);

      $subscirptonModel  = new SubscriptionModel();
      $subData = $subscirptonModel->getPlanTypeofCompany($co_data['id']);
      $planType = $subData['plan_type'] ?? 'Free Plan';
      $maxJobPost = $subData['max_per_post'] ?? 0;
      $total_applications = $applicationModel->countTotalApplication($co_data['id']);

      ?>

 <div class="w-72 bg-white shadow-lg flex flex-col fixed h-full">
       <!-- Company Logo & Name -->
       <div class="p-6 border-b">
             <div class="flex items-center space-x-3">

                   <?php if (!empty($co_data['logo_path'])): ?>
                         <div class="w-20 h-20 bg-white border rounded-2xl flex items-center justify-center overflow-hidden">
                               <img src="../../uploads/company/<?php echo htmlspecialchars($co_data['logo_path']); ?>"
                                     alt="Company Logo"
                                     class="w-full h-full object-fit p-2">
                         </div>
                   <?php else: ?>
                         <div class="gradient-bg w-12 h-12 rounded-xl flex items-center justify-center">
                               <i class="fas fa-building text-gray-400 text-5xl"></i>
                         </div>
                   <?php endif; ?>

                   <div>
                         <h2 class="font-bold text-gray-800 text-lg"><?php echo htmlspecialchars($co_data['company_name']) ?></h2>
                         <p class="text-sm text-gray-500"> <?php echo htmlspecialchars(strtoupper($planType)) ?> Plan</p>
                   </div>
             </div>
       </div>

       <!-- Subscription Status -->
       <div class="px-6 py-4 bg-indigo-50 border-b">
             <div class="flex justify-between items-center mb-2">
                   <span class="text-sm font-medium text-gray-700">Job Posts Used</span>
                   <span class="text-sm font-bold text-indigo-600"><?php echo htmlspecialchars($jobCount) ?></span>
             </div>
             <div class="w-full bg-gray-200 rounded-full h-2.5">
                   <div class="bg-indigo-600 h-2.5 rounded-full" style="width: <?php echo ($jobCount / $maxJobPost * 100) ?>%"></div>
             </div>
             <p class="text-xs text-gray-500 mt-2"><?php echo ($maxJobPost - $jobCount) ?> job posts remaining this month</p>
       </div>

       <!-- Navigation -->
       <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
             <a href="companyDashboard.php" class="sidebar-item flex items-center px-4 py-3 rounded-xl transition-colors <?php echo getCurrentPageName('companyDashboard.php') ?>">
                   <i class="fas fa-home w-6"></i>
                   <span class="ml-3 font-medium">Dashboard</span>
             </a>
             <a href="post_job.php" class="sidebar-item flex items-center px-4 py-3 rounded-xl transition-colors <?php echo getCurrentPageName('post_job.php') ?> ">
                   <i class="fas fa-plus-circle w-6"></i>
                   <span class="ml-3 font-medium">Post New Job</span>
             </a>
             <a href="my_job.php" class="sidebar-item flex items-center px-4 py-3 rounded-xl transition-colors <?php echo getCurrentPageName('my_job.php') ?> ">
                   <i class="fas fa-briefcase w-6"></i>
                   <span class="ml-3 font-medium">My Jobs</span>
                   <span class="ml-auto bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs"><?php echo htmlspecialchars($jobCount) ?> Posts</span>
             </a>
             <a href="applications.php" class="sidebar-item flex items-center px-4 py-3 rounded-xl transition-colors <?php echo getCurrentPageName('applications.php') ?>">
                   <i class="fas fa-users w-6"></i>
                   <span class="ml-3 font-medium">Applications</span>
                   <span class="ml-auto bg-indigo-100 text-indigo-600 px-2 py-1 rounded-full text-xs"><?php echo htmlspecialchars($total_applications) ?></span>
             </a>
             <a href="companyProfile.php" class="sidebar-item flex items-center px-4 py-3 rounded-xl transition-colors <?php echo getCurrentPageName('companyProfile.php') ?>">
                   <i class="fas fa-building w-6"></i>
                   <span class="ml-3 font-medium">Company Profile</span>
             </a>
       </nav>

       <!-- Log Out  -->
       <div class="p-4 border-t flex items-center justify-center">
             <a href="../Auth/logout.php" class="sidebar-item flex items-center px-4 py-3 text-red-600 hover:bg-red-50 rounded-xl transition-colors">
                   <i class="fas fa-sign-out-alt w-6"></i>
                   <span class="font-medium">Logout</span>
             </a>
       </div>
 </div>