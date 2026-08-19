<?php

namespace Lupid\JobSeeker\Controller;

use Helper\HTTP;
use Lupid\JobSeeker\Model\ApplicationModel;
use Lupid\JobSeeker\Model\JobSeekerModel;

class ApplicationController
{
      public function handle(string $userId)
      {

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                  $applicationModel = new ApplicationModel();
                  $jobseekerModel = new JobSeekerModel();
                  $jobseeker = $jobseekerModel->getUserById($userId);

                  $jobId = $_POST['jobId'];
                  $coverLetter = $_POST['coverLetter'];

                  // echo "<h2>DEBUG INFO</h2>";
                  // echo "<pre>";

                  // echo "=== SERVER INFO ===\n";
                  // echo "Content-Type: " . $_SERVER['CONTENT_TYPE'] . "\n";
                  // echo "Content-Length: " . $_SERVER['CONTENT_LENGTH'] . "\n";
                  // echo "Upload Max: " . ini_get('upload_max_filesize') . "\n";
                  // echo "Post Max: " . ini_get('post_max_size') . "\n\n";

                  // echo "=== POST DATA ===\n";
                  // var_dump($_POST);

                  // echo "\n=== FILES DATA ===\n";
                  // var_dump($_FILES);

                  // echo "\n=== SUPERGLOBALS ===\n";
                  // echo "REQUEST_METHOD: " . $_SERVER['REQUEST_METHOD'] . "\n";
                  // echo "CONTENT_TYPE: " . ($_SERVER['CONTENT_TYPE'] ?? 'NOT SET') . "\n";
                  // echo "</pre>";


                  //resume process
                  if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
                        $resume = $_FILES['resume'];
                        $file_size = $resume['size'];


                        if ($file_size > 5  * 1024 * 1024) {
                              $_SESSION['error'] = "File size exceeds the maximun limit of 5MB.";
                              HTTP::redirect('View/Jobseeker/currentJob.php?jobId=' . $jobId);
                              return;
                        }
                        if (!empty($jobseeker['resume_path'])) {
                              $old_logo_path = '../../uploads/jobseeker/resume/' . $jobseeker['resume'];
                              if (file_exists($old_logo_path)) {
                                    unlink($old_logo_path);
                              }
                        }
                        $extension = strtolower(pathinfo($resume['name'], PATHINFO_EXTENSION));
                        $allowed_extensions = ['pdf', 'doc', 'docx'];
                        if (in_array($extension, $allowed_extensions)) {
                              $image_name = 'jb_resume_' . uniqid() . '.' . $extension;

                              $upload_dir = __DIR__ . "/../../uploads/jobseeker/resume/";
                              if (!is_dir($upload_dir)) {
                                    mkdir($upload_dir, 0755, true);
                              }
                              $destination = $upload_dir . $image_name;
                              if (move_uploaded_file($resume['tmp_name'], $destination)) {
                                    $jobseekerModel->setResume($image_name, $userId);
                                    $_SESSION['success'] = "Resume updated successfully.";
                                    HTTP::redirect('View/Jobseeker/currentJob.php?jobId=' . $jobId);
                                    return;
                              }
                        } else {
                              $_SESSION['error'] = "Invalid file type.";
                              HTTP::redirect('View/Jobseeker/currentJob.php?jobId=' . $jobId);
                              return;
                        }
                  }

                  // application process 

                  if (empty($jobId)) {
                        $_SESSION['error'] =  'Job is missing!';
                        HTTP::redirect('View/Jobseeker/currentJob.php?jobId=' . $jobId);
                        return;
                  }

                  $jobseeker = $jobseekerModel->getUserById($userId);

                  $applicationModel->setApplicationData($jobId, $jobseeker['id'], $coverLetter);
                  $isApplied = $applicationModel->checkDuplicateApplication();
                  if ($isApplied) {
                        $_SESSION['error'] =  'Job is missing!';
                        HTTP::redirect('View/Jobseeker/currentJob.php?jobId=' . $jobId);
                        return;
                  }
                  $isSuccessApplied = $applicationModel->insertApplication();

                  if ($isSuccessApplied) {
                        $_SESSION['success'] =  'Applied Successfully!';
                        HTTP::redirect('View/Jobseeker/currentJob.php?jobId=' . $jobId);
                        return;
                  }
            }
      }
}
