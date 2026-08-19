<?php
require __DIR__ . '/../../vendor/autoload.php';

use Helper\Auth;
use Helper\SubscriptionHelper;
use Lupid\JobSeeker\Model\CompanyModel;
use Lupid\JobSeeker\Model\SubscriptionModel;
use Lupid\JobSeeker\Model\ApplicationModel;
use Helper\Flash;
use Helper\HTTP;

$subscirptonModel  = new SubscriptionModel();



//check if user is authenticated
Auth::checkUser('company');
$userId = $_SESSION['user']['id'];
$page = $_GET['page'] ?? 1;
$limit = 10;
$offset = ($page - 1) * $limit;


$companyModel = new CompanyModel();
$applicationModel = new ApplicationModel();

$co_data = $companyModel->getCompanyData($userId);
$jobCount = $co_data['job_post_count'];

$success = Flash::get('success');
$error   = Flash::get('error');

// check subscription
SubscriptionHelper::checkSubscriptionStatus($co_data['id']);

$applications = $applicationModel->getCompanyApplication($co_data['id'], $limit, $offset);
$total_applications = $applicationModel->getApplicationCount($co_data['id']);
if (isset($_POST['action'])) {
      switch ($_POST['action']) {
            case 'rejected':

                  $application_id = $_POST['application_id'] ?? 0;
                  $status = $_POST['action'] ?? 'rejeccted';

                  $result = $applicationModel->updateApplicationStatus($application_id, $co_data['id'], $status);
                  $_SESSION['success'] = "Application status updated successfully.";
                  HTTP::redirect("View/Company/applications.php");
                  exit();

            case "hired":

                  $application_id = $_POST['application_id'] ?? 0;
                  $status = $_POST['action'] ?? 'hired';

                  $result = $applicationModel->updateApplicationStatus($application_id, $co_data['id'], $status);
                  $_SESSION['success'] = "Application status updated successfully.";
                  HTTP::redirect("View/Company/applications.php");
                  exit();
            case "reviewd":
                  $application_id = $_POST['application_id'] ?? 0;
                  $status = $_POST['action'] ?? 'reviewd';

                  $result = $applicationModel->updateApplicationStatus($application_id, $co_data['id'], $status);
                  $_SESSION['success'] = "Application status updated successfully.";
                  HTTP::redirect("View/Company/applications.php");
                  exit();

            case 'schedule_interview':
                  $application_id = $_POST['application_id'] ?? 0;
                  $interview_date = $_POST['interview_date'] ?? '';
                  $interview_time = $_POST['interview_time'] ?? '';

                  $result = $applicationModel->scheduleInterview($application_id, $co_data['id'], $interview_date, $interview_time);
                  $_SESSION['success'] = "Interview scheduled successfully.";
                  HTTP::redirect("View/Company/applications.php");
                  exit();
      }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark | Applications</title>
      <script src="https://cdn.tailwindcss.com"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

            .status-badge {
                  padding: 4px 12px;
                  border-radius: 16px;
                  font-size: 12px;
                  font-weight: 500;
                  display: inline-flex;
                  align-items: center;
                  gap: 4px;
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

            .applicant-card:hover {
                  transform: translateY(-2px);
                  border-color: #667eea;
            }

            .modal {
                  transition: opacity 0.25s ease;
            }

            .company-logo {
                  width: 48px;
                  height: 48px;
                  object-fit: cover;
                  border-radius: 8px;
            }

            .rating-stars i {
                  transition: color 0.2s;
            }

            .filter-sidebar {
                  position: sticky;
                  top: 80px;
            }
      </style>
</head>

<body class="bg-gray-50">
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
      <div class="flex h-screen overflow-hidden">
            <?php require("sidebar.php") ?>

            <!-- Main Content -->
            <div class="flex-1 ml-72 overflow-y-auto">
                  <!-- Header -->
                  <div class="bg-white shadow-sm sticky top-0 z-10">
                        <div class="px-8 py-5">
                              <h1 class="text-2xl font-bold text-gray-800">Applications</h1>
                              <p class="text-gray-600 text-sm mt-1">Manage and review applicants for your job posts</p>
                        </div>
                  </div>

                  <!-- Content -->
                  <div class="px-8 py-6">

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                              <!-- Applications List -->
                              <div class="lg:col-span-12">
                                    <?php if (empty($applications)): ?>
                                          <!-- Empty State -->
                                          <div class="bg-white rounded-xl card-shadow p-12 text-center">
                                                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                      <i class="fas fa-users text-gray-400 text-3xl"></i>
                                                </div>
                                                <h3 class="text-xl font-bold text-gray-800 mb-2">No applications yet</h3>
                                                <p class="text-gray-600 mb-6">
                                                      No applications for this job post yet.
                                                      Start posting jobs to receive applications from candidates.
                                                </p>

                                                <a href="post_job.php" class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                                                      Post a Job
                                                </a>
                                          </div>
                                    <?php else: ?>
                                          <!-- Applications Grid -->
                                          <div class="space-y-4" id="applicationsList">
                                                <?php foreach ($applications as $app): ?>
                                                      <div class="bg-white rounded-xl card-shadow p-5 hover-shadow transition applicant-card border" data-id="<?php echo $app['id']; ?>">
                                                            <div class="flex flex-wrap lg:flex-nowrap gap-4">
                                                                  <!-- Candidate Avatar -->
                                                                  <div class="flex-shrink-0">
                                                                        <div class="w-16 h-16 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-xl">
                                                                              <?php echo strtoupper(substr($app['first_name'], 0, 1) . substr($app['last_name'], 0, 1)); ?>
                                                                        </div>
                                                                  </div>

                                                                  <!-- Candidate Info -->
                                                                  <div class="flex-1 min-w-0">
                                                                        <div class="flex flex-wrap items-start justify-between gap-2">
                                                                              <div>
                                                                                    <h3 class="text-lg font-bold text-gray-800">
                                                                                          <?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?>
                                                                                    </h3>
                                                                                    <p class="text-gray-600 text-sm">
                                                                                          <i class="fas fa-envelope mr-1 text-gray-400"></i>
                                                                                          <?php echo htmlspecialchars($app['email']); ?>
                                                                                    </p>
                                                                                    <?php if ($app['phone']): ?>
                                                                                          <p class="text-gray-600 text-sm mt-1">
                                                                                                <i class="fas fa-phone mr-1 text-gray-400"></i>
                                                                                                <?php echo htmlspecialchars($app['phone']); ?>
                                                                                          </p>
                                                                                    <?php endif; ?>
                                                                                    <?php if ($app['location']): ?>
                                                                                          <p class="text-gray-600 text-sm mt-1">
                                                                                                <i class="fas fa-map-marker-alt mr-1 text-gray-400"></i>
                                                                                                <?php echo htmlspecialchars($app['location']); ?>
                                                                                          </p>
                                                                                    <?php endif; ?>
                                                                              </div>

                                                                              <div class="flex flex-col items-end gap-2">
                                                                                    <span class="status-badge <?php echo $app['status']; ?>">
                                                                                          <i class="fas <?php
                                                                                                            echo $app['status'] == 'pending' ? 'fa-clock' : ($app['status'] == 'reviewed' ? 'fa-eye' : ($app['status'] == 'shortlisted' ? 'fa-star' : ($app['status'] == 'rejected' ? 'fa-times' : ($app['status'] == 'hired' ? 'fa-check-circle' : 'fa-ban'))));
                                                                                                            ?>"></i>
                                                                                          <?php echo ucfirst($app['status']); ?>
                                                                                    </span>
                                                                                    <span class="text-xs text-gray-500">
                                                                                          Applied: <?php echo date('M d, Y', strtotime($app['applied_at'])); ?>
                                                                                    </span>
                                                                              </div>
                                                                        </div>
                                                                        <!-- Job Info -->
                                                                        <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                                                                              <p class="text-sm font-medium text-gray-700">Applied for:</p>
                                                                              <p class="text-gray-800 font-medium"><?php echo htmlspecialchars($app['job_title']); ?></p>
                                                                              <div class="flex flex-wrap gap-3 mt-1 text-xs text-gray-500">
                                                                                    <span><i class="fas fa-map-marker-alt mr-1"></i><?php echo htmlspecialchars($app['job_location']); ?></span>
                                                                                    <span><i class="fas fa-briefcase mr-1"></i><?php echo str_replace('_', ' ', ucfirst($app['job_type'])); ?></span>
                                                                              </div>
                                                                        </div>

                                                                        <!-- Cover Letter Preview -->
                                                                        <?php if (!empty($app['cover_letter'])): ?>
                                                                              <div class="mt-3">
                                                                                    <details class="text-sm">
                                                                                          <summary class="cursor-pointer text-indigo-600 hover:text-indigo-800 font-medium">
                                                                                                <i class="fas fa-envelope-open-text mr-1"></i> View Cover Letter
                                                                                          </summary>
                                                                                          <p class="mt-2 p-3 bg-gray-50 rounded-lg text-gray-700 whitespace-pre-line">
                                                                                                <?php echo nl2br(htmlspecialchars(substr($app['cover_letter'], 0, 300))); ?>
                                                                                                <?php if (strlen($app['cover_letter']) > 300): ?>...
                                                                                                <button onclick="viewFullCoverLetter(<?php echo $app['id']; ?>)" class="text-indigo-600 ml-1">Read more</button>
                                                                                          <?php endif; ?>
                                                                                          </p>
                                                                                    </details>
                                                                              </div>
                                                                        <?php endif; ?>

                                                                        <!-- Action Buttons -->
                                                                        <form method="POST" class="flex flex-wrap gap-2 mt-4 pt-3 border-t">
                                                                              <input type="hidden" name="application_id" value="<?php echo htmlspecialchars($app['id']); ?>">
                                                                              <?php if ($app['resume_path']): ?>
                                                                                    <a href="../../uploads/jobseeker/resume/<?= htmlspecialchars($app['resume_path']) ?>"
                                                                                          class="px-4 py-2 text-indigo-600 border border-indigo-600 rounded-lg text-sm font-medium hover:bg-indigo-50 transition">
                                                                                          <i class="fas fa-user mr-1"></i> View Resume
                                                                                    </a>

                                                                                    <a href="../../uploads/jobseeker/resume/<?= htmlspecialchars($app['resume_path']) ?>" download
                                                                                          class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition">
                                                                                          <i class="fa-solid fa-download"></i> Resume
                                                                                    </a>
                                                                              <?php endif; ?>

                                                                              <?php if ($app['status'] == 'pending'): ?>

                                                                                    <button type="submit" name="action" value="reviewd"
                                                                                          class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                                                                                          <i class="fas fa-eye mr-1"></i> Mark as Reviewed
                                                                                    </button>
                                                                              <?php endif; ?>

                                                                              <?php if (in_array($app['status'], ['pending', 'reviewed'])): ?>
                                                                                    <div onclick="openScheduleModal(<?php echo $app['id']; ?>, '<?php echo addslashes($app['first_name'] . ' ' . $app['last_name']); ?>')"
                                                                                          class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 transition">
                                                                                          <i class="fas fa-calendar-plus mr-1"></i> Schedule Interview
                                                                                    </div>
                                                                              <?php endif; ?>


                                                                              <?php if ($app['status'] == 'shortlisted'): ?>
                                                                                    <input type="hidden" name="application_id" value="<?php echo htmlspecialchars($app['id']); ?>">
                                                                                    <button type="submit" name="action" value="rejected"
                                                                                          class="px-4 py-2 border border-red-600 text-red-600 rounded-lg text-sm font-medium hover:bg-red-50 transition">

                                                                                          <i class="fas fa-times mr-1"></i> Reject
                                                                                    </button>

                                                                                    <button type="submit" name="action" value="hired"
                                                                                          class="px-4 py-2 bg-purple-600 text-white rounded-lg text-sm font-medium hover:bg-purple-700 transition">
                                                                                          <i class="fas fa-check-circle mr-1"></i> Mark as Hired
                                                                                    </button>
                                                                              <?php endif; ?>
                                                                        </form>
                                                                  </div>
                                                            </div>
                                                      </div>
                                                <?php endforeach; ?>
                                          </div>

                                          <!-- Pagination -->
                                          <?php if ($total_applications > $limit): ?>
                                                <div class="flex justify-center mt-8">
                                                      <nav class="flex items-center space-x-2">
                                                            <a href="?page=<?php echo max(1, $page - 1); ?>&job_id=<?php echo $job_filter; ?>&status=<?php echo $status_filter; ?>&search=<?php echo urlencode($search_filter); ?>&date_range=<?php echo $date_filter; ?>"
                                                                  class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition <?php echo $page <= 1 ? 'opacity-50 pointer-events-none' : ''; ?>">
                                                                  Previous
                                                            </a>
                                                            <?php
                                                            $total_pages = ceil($total_applications / $limit);
                                                            $start_page = max(1, $page - 2);
                                                            $end_page = min($total_pages, $page + 2);
                                                            ?>
                                                            <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                                                                  <a href="?page=<?php echo $i; ?>&job_id=<?php echo $job_filter; ?>&status=<?php echo $status_filter; ?>&search=<?php echo urlencode($search_filter); ?>&date_range=<?php echo $date_filter; ?>"
                                                                        class="px-4 py-2 border border-gray-300 rounded-lg <?php echo $i == $page ? 'bg-indigo-600 text-white border-indigo-600' : 'text-gray-700 hover:bg-gray-50'; ?> transition">
                                                                        <?php echo $i; ?>
                                                                  </a>
                                                            <?php endfor; ?>
                                                            <a href="?page=<?php echo min($total_pages, $page + 1); ?>&job_id=<?php echo $job_filter; ?>&status=<?php echo $status_filter; ?>&search=<?php echo urlencode($search_filter); ?>&date_range=<?php echo $date_filter; ?>"
                                                                  class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition <?php echo $page >= $total_pages ? 'opacity-50 pointer-events-none' : ''; ?>">
                                                                  Next
                                                            </a>
                                                      </nav>
                                                </div>
                                          <?php endif; ?>
                                    <?php endif; ?>
                              </div>
                        </div>
                  </div>
            </div>
      </div>

      <!-- Schedule Interview Modal -->
      <div id="scheduleModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-xl max-w-md w-full mx-4 p-6">
                  <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-gray-800">Schedule Interview</h3>
                        <button onclick="closeScheduleModal()" class="text-gray-500 hover:text-gray-700">
                              <i class="fas fa-times text-xl"></i>
                        </button>
                  </div>
                  <form id="scheduleForm" method="POST">
                        <input type="hidden" id="scheduleApplicationId" name="application_id">
                        <p class=" text-gray-600 text-sm mb-4">Candidate: <span id="candidateName" class="font-medium"></span></p>

                        <div class="mb-4">
                              <label class="block text-gray-700 mb-2 font-medium">Interview Date</label>
                              <input type="date" id="interview_date" name="interview_date" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                        </div>

                        <div class="mb-4">
                              <label class="block text-gray-700 mb-2 font-medium">Interview Time</label>
                              <input type="time" id="interview_time" name="interview_time" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                        </div>

                        <div class="flex space-x-3">
                              <button type="submit" name="action" value="schedule_interview" class="flex-1 bg-indigo-600 text-white py-3 rounded-lg font-medium hover:bg-indigo-700 transition">
                                    Schedule Interview
                              </button>
                              <button type="button" onclick="closeScheduleModal()" class="px-6 py-3 border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 transition">
                                    Cancel
                              </button>
                        </div>
                  </form>
            </div>
      </div>

      <!-- Reject Modal -->
      <div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-xl max-w-md w-full mx-4 p-6">
                  <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-gray-800">Reject Application</h3>
                        <button onclick="closeRejectModal()" class="text-gray-500 hover:text-gray-700">
                              <i class="fas fa-times text-xl"></i>
                        </button>
                  </div>
                  <form id="rejectForm">
                        <input type="hidden" id="rejectApplicationId" name="application_id">
                        <p class="text-gray-600 text-sm mb-4">Candidate: <span id="rejectCandidateName" class="font-medium"></span></p>

                        <div class="mb-4">
                              <label class="block text-gray-700 mb-2 font-medium">Feedback (Optional)</label>
                              <textarea name="feedback" rows="4"
                                    placeholder="Provide constructive feedback to help the candidate improve..."
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none"></textarea>
                        </div>

                        <div class="flex space-x-3">
                              <button type="submit" class="flex-1 bg-red-600 text-white py-3 rounded-lg font-medium hover:bg-red-700 transition">
                                    Reject Application
                              </button>
                              <button type="button" onclick="closeRejectModal()" class="px-6 py-3 border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 transition">
                                    Cancel
                              </button>
                        </div>
                  </form>
            </div>
      </div>


      <!-- Toast Notification -->
      <div id="toast" class="fixed bottom-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg hidden z-50">
            <i class="fas fa-check-circle mr-2"></i>
            <span id="toastMessage"></span>
      </div>

      <script>
            // Reject application
            document.getElementById('rejectForm').addEventListener('submit', function(e) {
                  e.preventDefault();

                  const formData = new FormData(this);
                  formData.append('action', 'update_status');
                  formData.append('status', 'rejected');
                  formData.append('application_id', document.getElementById('rejectApplicationId').value);

                  fetch('', {
                              method: 'POST',
                              body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                              if (data.success) {
                                    showToast('Application rejected');
                                    closeRejectModal();
                                    setTimeout(() => location.reload(), 1500);
                              }
                        });
            });

            // Modal functions
            function openScheduleModal(applicationId, candidateName) {
                  document.getElementById('scheduleApplicationId').value = applicationId;
                  document.getElementById('candidateName').textContent = candidateName;
                  document.getElementById('scheduleModal').classList.remove('hidden');
            }

            function closeScheduleModal() {
                  document.getElementById('scheduleModal').classList.add('hidden');
                  document.getElementById('scheduleForm').reset();
            }

            function openRejectModal(applicationId, candidateName) {
                  document.getElementById('rejectApplicationId').value = applicationId;
                  document.getElementById('rejectCandidateName').textContent = candidateName;
                  document.getElementById('rejectModal').classList.remove('hidden');
            }

            function closeRejectModal() {
                  document.getElementById('rejectModal').classList.add('hidden');
                  document.getElementById('rejectForm').reset();
            }


            function viewFullCoverLetter(applicationId) {
                  // Fetch full cover letter and display in modal
                  showToast('Full cover letter feature coming soon');
            }

            function closeApplicantModal() {
                  document.getElementById('applicantModal').classList.add('hidden');
            }

            // Toast notification
            function showToast(message, type = 'success') {
                  const toast = document.getElementById('toast');
                  const toastMessage = document.getElementById('toastMessage');
                  toastMessage.textContent = message;
                  toast.classList.remove('hidden', 'bg-green-600', 'bg-red-600');
                  toast.classList.add(type === 'success' ? 'bg-green-600' : 'bg-red-600');
                  setTimeout(() => toast.classList.add('hidden'), 3000);
            }

            // Close modals on outside click
            window.onclick = function(event) {
                  const scheduleModal = document.getElementById('scheduleModal');
                  const rejectModal = document.getElementById('rejectModal');


                  if (event.target == scheduleModal) closeScheduleModal();
                  if (event.target == rejectModal) closeRejectModal();
            }
      </script>
</body>

</html>