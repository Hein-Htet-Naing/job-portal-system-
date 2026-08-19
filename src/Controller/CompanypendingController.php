<?php

namespace Lupid\JobSeeker\Controller;

use Lupid\JobSeeker\Model\CompanyModel;
use Helper\HTTP;

class CompanypendingController
{
      public  function handle()
      {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                  $companyModel = new CompanyModel();
                  if (isset($_POST['approved'])) {
                        $companyId = $_POST['approved'];
                        $isUpdated = $companyModel->verifyCompany($companyId, true);
                        if ($isUpdated) {
                              $_SESSION['success'] = "Company Verified Successfully!";
                              HTTP::redirect("View/Admin/verifyCompanies.php");
                              exit();
                        } else {
                              $_SESSION['error'] = "Company Verification Failed!";
                              HTTP::redirect("View/Admin/verifyCompanies.php");
                              exit();
                        }
                  } else if (isset($_POST['rejected'])) {
                        $companyId = $_POST['rejected'];
                        $isUpdated = $companyModel->verifyCompany($companyId, false);
                        if ($isUpdated) {
                              $_SESSION['success'] = "Company Rejected Successfully!";
                              HTTP::redirect("View/Admin/verifyCompanies.php");
                              exit();
                        } else {
                              $_SESSION['error'] = "Company Rejection Failed!";
                              HTTP::redirect("View/Admin/verifyCompanies.php");
                              exit();
                        }
                  }
            }
      }
}
