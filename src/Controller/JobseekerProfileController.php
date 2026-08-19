<?php

namespace Lupid\JobSeeker\Controller;

use Helper\HTTP;
use Lupid\JobSeeker\Model\JobSeekerModel;

class JobseekerProfileController
{
      public function handle(string $userId)
      {

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                  $jobseekerModel = new JobSeekerModel();
                  //Get current Profile Picture
                  $jobseeker = $jobseekerModel->getUserById($userId);
                  //Process of Profile Update
                  if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {

                        $profile = $_FILES['profile_picture'];
                        $file_size = $profile['size'];

                        if ($file_size > 5  * 1024 * 1024) {
                              $_SESSION['error'] = "File size exceeds the maximun limit of 5MB.";
                              HTTP::redirect('View/Jobseeker/jobseekerProfile.php');
                              return;
                        }

                        //delete if old profile picture exists
                        if (!empty($jobseeker['profile_picture'])) {
                              $old_logo_path = '../../uploads/jobseeker/profile/' . $jobseeker['profile_picture'];
                              if (file_exists($old_logo_path)) {
                                    unlink($old_logo_path);
                              }
                        }

                        $extension = strtolower(pathinfo($profile['name'], PATHINFO_EXTENSION));
                        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];

                        if (in_array($extension, $allowed_extensions)) {
                              $image_name = 'jb_profile_' . uniqid() . '.' . $extension;

                              $upload_dir = __DIR__ . "/../../uploads/jobseeker/profile/";
                              if (!is_dir($upload_dir)) {
                                    mkdir($upload_dir, 0755, true);
                              }
                              $destination = $upload_dir . $image_name;
                              if (move_uploaded_file($profile['tmp_name'], $destination)) {

                                    $jobseekerModel->setProfileImage($image_name, $userId);
                                    $_SESSION['success'] = "Profile picture updated successfully.";
                                    HTTP::redirect('View/Jobseeker/jobseekerProfile.php');
                                    return;
                              }
                        } else {
                              $_SESSION['error'] = "Invalid file type.";
                              HTTP::redirect('View/Jobseeker/jobseekerProfile.php');
                              return;
                        }
                  } else if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
                        $resume = $_FILES['resume'];
                        $file_size = $resume['size'];

                        if ($file_size > 5  * 1024 * 1024) {
                              $_SESSION['error'] = "File size exceeds the maximun limit of 5MB.";
                              HTTP::redirect('View/Jobseeker/jobseekerProfile.php');
                              return;
                        }
                        if (!empty($jobseeker['resume'])) {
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
                                    HTTP::redirect('View/Jobseeker/jobseekerProfile.php');
                                    return;
                              }
                        } else {
                              $_SESSION['error'] = "Invalid file type.";
                              HTTP::redirect('View/Jobseeker/jobseekerProfile.php');
                              return;
                        }
                  } else if (isset($_POST['update_profile'])) {

                        foreach (['first_name', 'last_name', 'phone', 'location'] as $fields) {
                              if (empty($_POST[$fields])) {
                                    $_SESSION['error'] = $fields .  " is required!";
                                    HTTP::redirect('View/Jobseeker/jobseekerProfile.php');
                                    return;
                              }
                        }

                        $jobseekerModel->setJobseekerData($_POST, $userId);
                        if ($jobseekerModel->updateJobseekerProfile()) {
                              $_SESSION['success'] = "Profile updated successfully.";
                              HTTP::redirect('View/Jobseeker/jobseekerProfile.php');
                              return;
                        } else {
                              $_SESSION['error'] = "Profile updated failed!.";
                              HTTP::redirect('View/Jobseeker/jobseekerProfile.php');
                              return;
                        }
                  } else if (isset($_POST['update_skills'])) {
                        if (empty($_POST['skills'])) {
                              $_SESSION['error'] = "skill field is required!";
                              HTTP::redirect('View/Jobseeker/jobseekerProfile.php');
                              return;
                        }

                        $skillInputs = $_POST['skills'];
                        $skillsArray = array_map('trim', explode(',', $skillInputs));
                        // remove empty values
                        $skillsArray = array_filter($skillsArray);
                        $skillsArray = array_unique($skillsArray);


                        foreach ($skillsArray as $skillName) {
                              $skill = $jobseekerModel->checkSkills($skillName);

                              if ($skill) {
                                    $skill_id = $skill['id'];
                              } else {
                                    $skill_id = $jobseekerModel->insertSkill($skillName);
                                    if (!$skill_id) {
                                          $_SESSION['error'] = "Failed to add skill: $skillName.";
                                          HTTP::redirect('View/Jobseeker/jobseekerProfile.php');
                                          return;
                                    }
                              }
                              $addSkill = $jobseekerModel->associateSkillWithJobseeker($jobseeker['id'], $skill_id);

                              if ($addSkill) {
                                    $_SESSION['success'] = "Skills updated successfully.";
                                    HTTP::redirect('View/Jobseeker/jobseekerProfile.php');
                                    return;
                              } else {
                                    $_SESSION['error'] = "Failed to associate skill: $skillName.";
                                    HTTP::redirect('View/Jobseeker/jobseekerProfile.php');
                                    return;
                              }
                        }
                  }
            }
      }
}
