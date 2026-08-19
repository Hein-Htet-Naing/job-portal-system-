   <nav class="bg-white shadow-sm sticky top-0 z-50">
         <div class="max-w-7xl mx-auto px-4">
               <div class="flex justify-between items-center h-16 px-2 md:px-8">
                     <!-- Logo and Search -->
                     <div class="flex items-center space-x-8">
                           <a href="jobseekerDashboard.php" class="flex items-center">
                                 <div class="gradient-bg w-8 h-8 rounded-lg flex items-center justify-center">
                                       <i class="fas fa-bolt text-white"></i>
                                 </div>
                                 <span class="ml-2 text-xl font-bold text-gray-800">JobSpark</span>
                           </a>
                     </div>

                     <!-- Navigation Icons -->
                     <div class="flex items-center space-x-6">
                           <a href="jobseekerDashboard.php" class="flex flex-col items-center text-gray-600 hover:text-indigo-600">
                                 <i class="fas fa-home text-xl"></i>
                                 <span class="text-xs mt-1">Home</span>
                           </a>
                           <a href="jobs.php" class="flex flex-col items-center text-gray-600 hover:text-indigo-600">
                                 <i class="fas fa-briefcase text-xl"></i>
                                 <span class="text-xs mt-1">Jobs</span>
                           </a>
                           <a href="applications.php" class="flex flex-col items-center text-gray-600 hover:text-indigo-600 relative">
                                 <i class="fa-solid fa-file-lines text-xl"></i>
                                 <span class="text-xs mt-1">Application</span>
                           </a>

                           <!-- Profile Dropdown -->
                           <div class="relative group">
                                 <button class="flex items-center space-x-2">
                                       <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center">
                                             <span class="text-gray-600 font-bold text-sm">
                                                   <?php echo strtoupper(substr($jobseeker['first_name'] ?? 'U', 0, 1) . substr($jobseeker['last_name'] ?? 'S', 0, 1)); ?>
                                             </span>
                                       </div>
                                 </button>

                                 <!-- Dropdown Menu -->
                                 <div class="absolute right-0 z-100 w-64 bg-white rounded-lg shadow-lg border hidden group-hover:block">
                                       <div class="p-4 border-b">
                                             <p class="font-bold text-gray-800"><?php echo htmlspecialchars($jobseeker['first_name'] . ' ' . $jobseeker['last_name']); ?></p>
                                             <p class="text-sm text-gray-600"><?php echo htmlspecialchars($email); ?></p>
                                       </div>
                                       <div class="p-2">
                                             <a href="jobseekerProfile.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">View Profile</a>
                                             <hr class="my-2">
                                             <a href="../Auth/logout.php" class="block px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg">Sign Out</a>
                                       </div>
                                 </div>
                           </div>
                     </div>
               </div>
         </div>
   </nav>