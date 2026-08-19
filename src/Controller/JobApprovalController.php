<?php

namespace Lupid\JobSeeker\Controller;

use Helper\HTTP;
use Lupid\JobSeeker\Model\JobListingModel;

class JobApprovalController
{
      public function handle()
      {

            if ($_SERVER['REQUEST_METHOD'] === "POST") {

                  $jobApprovedId = $_POST['approved'] ?? null;
                  $jobRejectedId = $_POST['rejected'] ?? null;
                  $jobListingModel = new JobListingModel();
                  if ($jobApprovedId) {

                        $isSuccess = $jobListingModel->updatePendingJobPost($jobApprovedId, "approved");
                        if ($isSuccess) {
                              $_SESSION['success'] = "Job Post Approved Successfully!";
                              HTTP::redirect('View/Admin/adminDashboard.php');
                              return;
                        } else {
                              $_SESSION['error'] = "Failed to Approve!";
                              HTTP::redirect('View/Admin/adminDashboard.php');
                              return;
                        }
                  } else if ($jobRejectedId) {
                        $isSuccess = $jobListingModel->updatePendingJobPost($jobRejectedId, "rejected");
                        if ($isSuccess) {
                              $_SESSION['success'] = "Job Post Rejected Successfully!";
                              HTTP::redirect('View/Admin/adminDashboard.php');
                              return;
                        } else {
                              $_SESSION['error'] = "Failed to Reject!";
                              HTTP::redirect('View/Admin/adminDashboard.php');
                              return;
                        }
                  }
            }
      }
}
