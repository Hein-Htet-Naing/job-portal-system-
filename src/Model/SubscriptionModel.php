<?php

namespace Lupid\JobSeeker\Model;

use Lupid\JobSeeker\Config\Database;
use PDO;

class SubscriptionModel
{

      private $pdo;
      private string $planType;
      private int $maxJobPost;
      private int $price;
      private string $companyId;
      private string  $subStatus;
      private string $startDate;
      private string $endDate;
      public string $subscriptionId;
      public function __construct()
      {
            $this->pdo = (new Database())->getPdo();
      }

      public function setSubscriptionData(
            string $plan,
            string $co_Id,
            int $planPrice,
            int $maxJobPost,
            string $subId,
            string $status,
            string $startdate,
            string $enddate
      ) {
            $this->planType = $plan;
            $this->companyId = $co_Id;
            $this->price = $planPrice;
            $this->maxJobPost = $maxJobPost;
            $this->subscriptionId = $subId;
            $this->subStatus = $status;
            $this->startDate = $startdate;
            $this->endDate = $enddate;
      }

      public function saveSubscription()
      {
            $dbprice = $this->price / 100;

            $query = "
            INSERT INTO subscriptions (
            company_id,
            plan_type,
            start_date,
            end_date,
            status,
            price,
            max_per_post,
            stripeSubscriptionId
            ) VALUES (
            :companyId,
            :planType,
            :start_date,
            :end_date,
            :status,
            :price,
            :max_per_post,
            :stripeSubscriptionId
        )
      ";

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':companyId', $this->companyId);
            $stmt->bindParam(':planType', $this->planType);
            $stmt->bindParam(':start_date', $this->startDate);
            $stmt->bindParam(':end_date', $this->endDate);
            $stmt->bindParam(':status', $this->subStatus);
            $stmt->bindParam(':price', $dbprice);
            $stmt->bindParam(':max_per_post', $this->maxJobPost);
            $stmt->bindParam(':stripeSubscriptionId', $this->subscriptionId);

            $stmt->execute();
      }

      public function updateStatus(string $sub_id, string $newStatus)
      {
            $query = "UPDATE subscriptions SET status = :status WHERE stripeSubscriptionId = :sub_id";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':status', $newStatus);
            $stmt->bindParam(':sub_id', $sub_id);
            $stmt->execute();
      }

      public function getActiveByCompany(int $companyId)
      {
            $query = "SELECT * FROM subscriptions WHERE company_id = :companyId AND status = 'active' ORDER BY end_date DESC LIMIT 1";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':companyId', $companyId);
            $stmt->execute();
            $sub = $stmt->Fetch(PDO::FETCH_ASSOC);
            return $sub ?: null;
      }

      //dun forget to add the number of job posts check in subscription table
      //dun forget to add subscription expiry check

      public function subExpiryCheck(string $companyId, string $status, string $currentDate)
      {
            $query = "SELECT * FROM subscriptions 
                        WHERE company_id = :companyId 
                        AND status = :status 
                        AND end_date >= :currentDate 
                        ORDER BY end_date 
                        DESC LIMIT 1";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':companyId', $companyId);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':currentDate', $currentDate);
            $stmt->execute();
            return $stmt->FETCH(PDO::FETCH_ASSOC);
      }

      public function updateSubscriptionStatus(string $companyId, string $status)
      {
            $set_null = null;
            $num_of_post = null;
            $query = "UPDATE subscriptions
                      SET status = :status,
                      start_date = :startDate,
                      end_date = :endDate,
                      plan_type =:planType,
                      price =:price,
                      stripeSubscriptionId =:stripeSubscription,
                      max_per_post =:post
                      WHERE company_id = :companyId 
                      ";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':companyId', $companyId);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':startDate', $set_null);
            $stmt->bindParam(':endDate', $set_null);
            $stmt->bindParam(':planType', $set_null);
            $stmt->bindParam(':price', $set_null);
            $stmt->bindParam(':stripeSubscription', $set_null);
            $stmt->bindParam(':post', $num_of_post);
            return $stmt->execute();
      }
      public function checkExistForCompany(string $companyId)
      {
            $query = "SELECT company_id FROM subscriptions WHERE company_id =:companyId";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':companyId', $companyId);
            $stmt->execute();
            return $stmt->fetchColumn() > 0;
      }

      public function renewSubscription()
      {
            $dbprice = $this->price / 100;
            $query = "UPDATE subscriptions
              SET status = :status,
                  start_date = :startDate,
                  end_date = :endDate,
                  plan_type = :planType,
                  price = :price,
                  stripeSubscriptionId = :stripeId,
                  max_per_post = :maxPosts
              WHERE company_id = :companyId";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':status', $this->subStatus);
            $stmt->bindParam(':companyId', $this->companyId);
            $stmt->bindParam(':startDate', $this->startDate);
            $stmt->bindParam(':endDate', $this->endDate);
            $stmt->bindParam(':planType', $this->planType);
            $stmt->bindParam(':price', $dbprice);
            $stmt->bindParam(':stripeId', $this->subscriptionId);
            $stmt->bindParam(':maxPosts', $this->maxJobPost);

            return $stmt->execute();
      }


      public function getPlanTypeofCompany(string $companyId)
      {
            $activeStatus = "active";
            $query = "SELECT plan_type,max_per_post FROM subscriptions 
            WHERE company_id =:companyId AND status = :activeStatus ORDER BY end_date";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':companyId', $companyId);
            $stmt->bindParam(':activeStatus', $activeStatus);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
      }
}
