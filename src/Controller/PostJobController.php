<?php

namespace Lupid\JobSeeker\Controller;

use Helper\HTTP;
use Lupid\JobSeeker\Model\CompanyModel;
use Lupid\JobSeeker\Model\JobListingModel;
use Lupid\JobSeeker\Model\ApplicationModel;
use Lupid\JobSeeker\Model\SubscriptionModel;

class PostJobController
{
      public  function handle(string $userId)
      {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                  foreach (['title', 'description', 'requirements', 'location', 'job_type', 'salary_currency', 'experience_level'] as $fields) {
                        //if fields are empty, return error to page
                        if (empty($_POST[$fields])) {
                              $_SESSION['error'] = $fields . ' is required!';
                              HTTP::redirect("View/Company/post_job.php");
                              return;
                        }
                  }
                  $companyModel = new CompanyModel();
                  $subscirptonModel = new SubscriptionModel();
                  $jobModel = new JobListingModel();


                  $companyData = $companyModel->getCompanyData($userId);
                  $numofJobPost = $companyModel->postCount($companyData['id']);
                  $numofJobPostCount = $numofJobPost['job_post_count'] ?? 0;
                  var_dump($numofJobPost);
                  $subData = $subscirptonModel->getPlanTypeofCompany($companyData['id']);
                  $totalJobPost = $subData['max_per_post'] ?? 0;
                  var_dump($totalJobPost);


                  if ($numofJobPostCount > $totalJobPost) {
                        $_SESSION['error'] = "You have reached the maximum number of job posts allowed for your subscription plan. Please upgrade your plan to post more jobs.";
                        HTTP::redirect("View/Company/post_job.php");
                        return;
                  }


                  $jobModel->company_id = $companyData['id'];
                  $jobModel->setJobListData($_POST);
                  $success = $jobModel->saveJobPostData();

                  //after posting job, update job post count

                  if ($success) {
                        $companyModel->updateJobPostCount($companyData['id']);
                        $_SESSION['success'] = 'Job posted successfully! It will be reviewed by our admin team.';
                        HTTP::redirect("View/Company/post_job.php");
                        return;
                  } else {
                        $_SESSION['error'] = "failed to post Job!Please try again.";
                        HTTP::redirect("View/Company/post_job.php");
                        return;
                  }
            }
      }
}
