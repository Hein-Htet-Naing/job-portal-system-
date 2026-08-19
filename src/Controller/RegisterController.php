<?php

namespace Lupid\JobSeeker\Controller;

use Helper\HTTP;
use Lupid\JobSeeker\Model\JobSeekerModel;
use Lupid\JobSeeker\Model\UserModel;
use Lupid\JobSeeker\Model\CompanyModel;

class RegisterController
{
      public function handle()
      {
            foreach (['user_type', 'email', 'password', 'confirm_password'] as $fields) {
                  //if fields are empty, return error to register page
                  if (empty($_POST[$fields])) {
                        $_SESSION['error'] = $fields . 'is required!';
                        HTTP::redirect('View/Auth/register.php');
                        return;
                  }
            }

            $user = new UserModel();
            $user->setUserData($_POST);

            //check for valid email
            if (!$user->validateEmail($_POST['email'])) {
                  $_SESSION['error'] = "Invalid Email!";
                  HTTP::redirect('View/Auth/register.php');
                  return;
            }

            //check for duplicate  email
            if ($user->emailDuplicate()) {
                  $_SESSION['error'] = "Email already exists!";
                  HTTP::redirect('View/Auth/register.php');
                  return;
            }

            //check for valid password
            if (!$user->validatePassword($_POST['password'])) {
                  $_SESSION['error'] = "Invalid Password! Password must be at least 8 characters long, 
                  contain at least one uppercase letter, one lowercase letter, and one number.";
                  HTTP::redirect('View/Auth/register.php');
                  return;
            }

            //check if passoword and confirm passwords are match
            if ($_POST['password'] !== $_POST['confirm_password']) {
                  $_SESSION['error'] = "Password do not match!";
                  HTTP::redirect('View/Auth/register.php');
                  return;
            }

            if ($_POST["user_type"] === 'jobseeker') {
                  foreach (['first_name', 'last_name', 'phone', 'location'] as $JSfields) {
                        //if fields are empty, return error to register page 
                        // var_dump($_POST[$JSfields]);
                        if (empty($_POST[$JSfields])) {
                              $_SESSION['error'] = $JSfields . 'is required!';
                              HTTP::redirect('View/Auth/register.php');
                              return;
                        }
                  }
            }
            if ($_POST['user_type'] === 'company') {
                  foreach (['company_name', 'contact_person', 'company_phone', 'address', 'city', 'state', 'country', 'industry'] as $Companyfields) {
                        //if fields are empty, return error to register page]
                        // var_dump($_POST[$Companyfields]);
                        if (empty($_POST[$Companyfields])) {
                              $_SESSION['error'] = $Companyfields . 'is required!';
                              HTTP::redirect('View/Auth/register.php');
                              return;
                        }
                  }
            }

            $res = $user->saveUser();
            if ($res) {
                  if ($_POST["user_type"] === 'jobseeker') {
                        $jobseeker = new JobSeekerModel();
                        $jobseeker->setJobSeekerData($_POST, $user->userId);
                        $jobseeker->saveJobSeeker();
                        $_SESSION['user'] = [
                              'id' => $user->getUserId(),
                              'user_type' => $user->getuserType(),
                              'email' => $user->getuserEmail()
                        ];
                        HTTP::redirect('View/JobSeeker/jobSeekerDashboard.php');
                  } else if ($_POST['user_type'] === 'company') {
                        $company = new CompanyModel();
                        $company->setCompanyData($_POST, $user->userId);
                        $company->saveCompanyData();
                        $_SESSION['user'] = [
                              'id' => $user->getUserId(),
                              'user_type' => $user->getuserType(),
                              'email' => $user->getuserEmail()
                        ];
                        HTTP::redirect('View/Subscription/subscription.php');
                  }
            }
      }
}
