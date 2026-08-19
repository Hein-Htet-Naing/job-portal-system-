<?php

namespace Lupid\JobSeeker\Controller;

use Helper\HTTP;
use Lupid\JobSeeker\Model\CompanyModel;


class CompanyProfileController
{

      public function handle(string $userId)
      {
            if ($_SERVER['REQUEST_METHOD'] === "POST") {

                  //call Company Model
                  $companyModel = new CompanyModel();

                  if (isset($_POST['action'])) {
                        switch ($_POST['action']) {
                              case 'update_profile':

                                    //validate data
                                    foreach (['company_name', 'contact_person', 'company_phone', 'address', 'city', 'state', 'country', 'industry', 'website', 'about'] as $fields) {
                                          if (empty($_POST[$fields])) {
                                                if (empty($_POST[$fields])) {
                                                      $_SESSION['error'] = $fields . 'is required!';
                                                      HTTP::redirect('View/Company/companyProfile.php');
                                                      return;
                                                }
                                          }
                                    }

                                    $companyModel->setCompanyData($_POST, $userId);
                                    $companyModel->updateCompanyData();
                                    $_SESSION['success'] = "Profile Updated Successfully!";
                                    HTTP::redirect('View/Company/companyProfile.php');
                                    break;
                              case 'upload_logo':
                                    $image = $_FILES['logo'];
                                    if ($image['error'] === UPLOAD_ERR_NO_FILE) {
                                          $_SESSION['error']  = "Image is not found!";
                                          HTTP::redirect('View/Company/companyProfile.php');
                                          return;
                                    }
                                    if ($image['error'] !== UPLOAD_ERR_OK) {
                                          $_SESSION['error']  = "Error Upload Image!";
                                          HTTP::redirect('View/Company/companyProfile.php');
                                          return;
                                    }
                                    $companyModel->setProfileImage($_FILES);
                                    $logo = $companyModel->getImage();
                                    $currentData = $companyModel->getCompanyData($userId);


                                    //Process Image
                                    $extension = strtolower(pathinfo($logo['name'], PATHINFO_EXTENSION));
                                    $allowed_extension = ['jpg', 'png', 'jpeg', 'svg', 'webp'];

                                    if (in_array($extension, $allowed_extension)) {
                                          $image_name = 'company' . uniqid() . '.' . $extension;
                                          $file_path = '../../uploads/company/' . $image_name;
                                          if (!empty($currentData['logo_path'])) {
                                                $old_logo_path = '../../uploads/company/' . $currentData['logo_path'];
                                                if (file_exists($old_logo_path)) {
                                                      unlink($old_logo_path);
                                                }
                                          }
                                          $path = move_uploaded_file($image['tmp_name'], $file_path);
                                          if ($path) {
                                                $companyModel->updateCompanyLogo($image_name, $userId);
                                                $_SESSION['success'] = "Logo Updated Successfully!";
                                                HTTP::redirect('View/Company/companyProfile.php');
                                          }
                                    } else {
                                          $_SESSION['recipe_error']  = "Invalid logo format! Allowed formats: jpg, png, svg, jpeg, webp";
                                          HTTP::redirect('View/Company/companyProfile.php');
                                          return;
                                    }
                                    break;
                        }
                  }
            }
      }
}
