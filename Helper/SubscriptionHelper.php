<?php

namespace Helper;

use Lupid\JobSeeker\Model\SubscriptionModel;
use Lupid\JobSeeker\Model\CompanyModel;
use Helper\HTTP;

class SubscriptionHelper
{
      public static function checkSubscriptionStatus(string $companyId)
      {

            $subscriptonModel  = new SubscriptionModel();
            $companyModel = new CompanyModel();
            $subscription = $subscriptonModel->subExpiryCheck($companyId, "active", date("Y-m-d"));
            if (!$subscription) {
                  $subscriptonModel->updateSubscriptionStatus($companyId, "expired");
                  $companyModel->resetJobPostCount($companyId);
                  $_SESSION['error'] = "Your subscription has expired. Please renew to continue accessing permium features.";
                  HTTP::redirect("View/Subscription/subscription.php");
                  return false;
            }
            return true;
      }
}
