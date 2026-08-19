<?php

namespace Lupid\JobSeeker\Model;

use Lupid\JobSeeker\Config\Database;
use PDO;

class JobListingModel
{

      public $jobPostId;
      public $company_id;
      private $title;
      private $description;
      private $requirements;
      private $location;
      private $job_type;
      private $salary_min;
      private $salary_max;
      private $salary_currency;
      private $experience_level;
      private $isNegotiable;
      private $postDelete = 'active';

      private $pdo;
      public function __construct()
      {
            $this->pdo = (new Database())->getPdo();
      }

      public function setJobListData(array $data)
      {
            $this->title = $data['title'];
            $this->description = $data['description'];
            $this->requirements = $data['requirements'];
            $this->location = $data['location'];
            $this->job_type = $data['job_type'];
            $this->salary_min = $data['salary_max'];
            $this->salary_max = $data['salary_min'];
            $this->salary_currency = $data['salary_currency'];
            $this->experience_level = $data['experience_level'];
            $this->isNegotiable = isset($data['negotiable']) ? 1 : 0;
      }

      public function saveJobPostData()
      {
            $query = "INSERT INTO joblistings 
                 SET company_id = :company_id,
                     title = :title,
                     description = :description,
                     requirements = :requirements,
                     location = :location,
                     job_type = :job_type,
                     salary_min = :salary_min,
                     salary_max = :salary_max,
                     salary_currency = :salary_currency,
                     experience_level = :experience_level,
                     expiry_date = DATE_ADD(CURDATE(), INTERVAL 30 DAY),
                     negotiable = :negotiable";
            $this->title = htmlspecialchars(strip_tags($this->title));
            $this->description = htmlspecialchars(strip_tags($this->description));
            $this->requirements = htmlspecialchars(strip_tags($this->requirements));
            $this->location = htmlspecialchars(strip_tags($this->location));
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":company_id", $this->company_id);
            $stmt->bindParam(":title", $this->title);
            $stmt->bindParam(":description", $this->description);
            $stmt->bindParam(":requirements", $this->requirements);
            $stmt->bindParam(":location", $this->location);
            $stmt->bindParam(":job_type", $this->job_type);
            $stmt->bindParam(":salary_min", $this->salary_min);
            $stmt->bindParam(":salary_max", $this->salary_max);
            $stmt->bindParam(":salary_currency", $this->salary_currency);
            $stmt->bindParam(":experience_level", $this->experience_level);
            $stmt->bindParam(":negotiable", $this->isNegotiable, PDO::PARAM_INT);
            if ($stmt->execute()) {
                  $this->jobPostId = $this->pdo->lastinsertId();
                  return true;
            }
            return false;
      }

      public function getCompanyJobLists(string $company_id, string $search = "", string $status = "", string $job_type = "", string $limit)
      {
            $query = "SELECT * from joblistings where company_id = :company_id AND postDelete = :postDelete";

            if (!empty($search)) {
                  $query .= " AND (title LIKE :searchOne OR description LIKE :searchTwo  OR location LIKE :searchThree)";
            }
            if (!empty($status)) {
                  $query .= " AND status = :status";
            }
            if (!empty($job_type)) {
                  $query .= " AND job_type =:job_type";
            }
            $query .= " ORDER BY posted_date DESC";

            if (!empty($limit)) {
                  $query .= " LIMIT :limit";
            }



            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":company_id", $company_id);
            $stmt->bindParam(":postDelete", $this->postDelete);
            if (!empty($search)) {
                  $searchTerm = "%$search%";
                  $stmt->bindParam(":searchOne", $searchTerm);
                  $stmt->bindParam(":searchTwo", $searchTerm);
                  $stmt->bindParam(":searchThree", $searchTerm);
            }
            if (!empty($status)) {
                  $stmt->bindParam(":status", $status);
            }
            if (!empty($job_type)) {
                  $stmt->bindParam(":job_type", $job_type);
            }
            if (!empty($limit)) {
                  $stmt->bindParam(":limit", $limit);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
      }

      public function JobCount(string $company_id)
      {
            $query = "SELECT COUNT(*) as job_count from joblistings where company_id = :company_id AND postDelete = :postDelete";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":company_id", $company_id);
            $stmt->bindParam(":postDelete", $this->postDelete);
            $stmt->execute();
            //return as integer instead of array
            return $stmt->Fetch(PDO::FETCH_ASSOC)['job_count'];
      }


      public function deleteJobPost(string $jobId, string $companyId)
      {
            $query = "UPDATE joblistings SET postDelete = 'deleted' WHERE id = :jobId AND company_id = :companyId";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":jobId", $jobId);
            $stmt->bindParam(":companyId", $companyId);
            $stmt->execute();
            return $stmt->rowCount() > 0;
      }

      public function recommendJobsForJobseeker(string $jobseeker_id)
      {
            $query = "SELECT j.* FROM joblistings j
            JOIN applications a ON j.id = a.job_id
            WHERE a.jobseeker_id = :jobseeker_id AND j.postDelete = 'active'
            ORDER BY a.applied_at DESC
            limit 5";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":jobseeker_id", $jobseeker_id);
            $stmt->execute();
            return $stmt->Fetch(PDO::FETCH_ASSOC);
      }

      //dun forget to add status 
      public function showJobsForJobseeker(string $search, array $filters,  int  $limit, int $offset)
      {
            $status = "approved";
            $query = "SELECT j.*, c.company_name, c.logo_path FROM joblistings j
            JOIN company c ON j.company_id = c.id  
            WHERE j.postDelete =:postDelete AND j.status = :status";

            if (!empty($search)) {
                  $query .= " AND (
                  j.title LIKE :searchOne 
                  OR j.description LIKE :searchTwo 
                  OR j.location LIKE :searchThree 
                  OR c.company_name lIKE :companyName)";
            }

            // Job type filters 
            if (!empty($filters['jobTypes'])) {
                  $placeholders = [];
                  foreach ($filters['jobTypes'] as $i => $type) {
                        $placeholders[] = ":jobType$i";
                  }
                  $query .= " AND j.job_type IN (" . implode(',', $placeholders) . ")";
            }

            // Experience filters
            if (!empty($filters['experience'])) {
                  $placeholders = [];
                  foreach ($filters['experience'] as $i => $exp) {
                        $placeholders[] = ":experience$i";
                  }
                  $query .= " AND j.experience_level IN (" . implode(',', $placeholders) . ")";
            }

            if (!empty($filters['salaryMin'])) {
                  $query .= " AND j.salary_min >= :salaryMin";
            }
            if (!empty($filters['salaryMax'])) {
                  $query .= " AND j.salary_max <= :salaryMax";
            }
            $query .= " ORDER BY j.posted_date DESC LIMIT :limit OFFSET :offset";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":postDelete", $this->postDelete);
            $stmt->bindParam(":status", $status);
            $stmt->bindParam(":limit", $limit);
            $stmt->bindParam(":offset", $offset);


            if (!empty($search)) {
                  $searchTerm = "%$search%";
                  $stmt->bindParam(":searchOne", $searchTerm);
                  $stmt->bindParam(":searchTwo", $searchTerm);
                  $stmt->bindParam(":searchThree", $searchTerm);
                  $stmt->bindParam(":companyName", $searchTerm);
            }
            if (!empty($filters['salaryMin'])) {
                  $stmt->bindParam(":salaryMin", $filters['salaryMin']);
            }
            if (!empty($filters['salaryMax'])) {
                  $stmt->bindParam(":salaryMax", $filters['salaryMax']);
            }
            $i = 1;
            if (!empty($filters['jobTypes'])) {
                  foreach ($filters['jobTypes'] as $i => $type) {
                        $stmt->bindValue(":jobType$i", $type);
                  }
            }

            // Bind experience
            if (!empty($filters['experience'])) {
                  foreach ($filters['experience'] as $i => $exp) {
                        $stmt->bindValue(":experience$i", $exp);
                  }
            }


            $stmt->execute();
            return $stmt->FetchAll(PDO::FETCH_ASSOC);
      }

      public function countJobsForPagination()
      {
            $query = "SELECT COUNT(*) as total FROM joblistings WHERE postDelete =:postDelete";
            if (!empty($search)) {
                  $query .= " AND (
                  j.title LIKE :searchOne 
                  OR j.description LIKE :searchTwo 
                  OR j.location LIKE :searchThree 
                  OR c.company_name lIKE :companyName)";
            }
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":postDelete", $this->postDelete);
            if (!empty($search)) {
                  $searchTerm = "%$search%";
                  $stmt->bindParam(":searchOne", $searchTerm);
                  $stmt->bindParam(":searchTwo", $searchTerm);
                  $stmt->bindParam(":searchThree", $searchTerm);
                  $stmt->bindParam(":companyName", $searchTerm);
            }
            $stmt->execute();
            return $stmt->fetch()['total'];
      }


      public function getCurrentJob(string $jobId)
      {
            $query = "SELECT j.*, c.* FROM joblistings j
            JOIN company c ON j.company_id = c.id  
            WHERE j.postDelete =:postDelete AND j.id =:jobId";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":postDelete", $this->postDelete);
            $stmt->bindParam(":jobId", $jobId);
            $stmt->execute();
            return $stmt->Fetch(PDO::FETCH_ASSOC);
      }
      public function getJobsPostbyStatus(string $companyId, string $status)
      {
            $query = "SELECT COUNT(*) AS count FROM joblistings 
            WHERE company_id =:company_id AND status = :status";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":company_id", $companyId);
            $stmt->bindParam(":status", $status);
            $stmt->execute();
            return $stmt->Fetch(PDO::FETCH_ASSOC)['count'];
      }

      public function getPendingJobPosts(string $search, string $status, int $limit, int $offset)
      {
            $query = "SELECT j.*, s.plan_type , c.company_name, c.logo_path, c.city, c.state, c.country, c.industry FROM joblistings j
            JOIN company c ON j.company_id = c.id
            JOIN subscriptions s ON c.id = s.company_id 
            WHERE j.status = :status AND j.postDelete = :postDelete";
            if (!empty($search)) {
                  $query .= " AND (
                  j.title LIKE :searchOne 
                  OR j.description LIKE :searchTwo 
                  OR j.location LIKE :searchThree 
                  OR c.company_name lIKE :companyName
                  OR c.industry LIKE :searchIndustry)";
            }
            $query .= " ORDER BY j.posted_date DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":postDelete", $this->postDelete);
            $stmt->bindParam(":status", $status);
            if (!empty($search)) {
                  $searchTerm = "%$search%";
                  $stmt->bindParam(":searchOne", $searchTerm);
                  $stmt->bindParam(":searchTwo", $searchTerm);
                  $stmt->bindParam(":searchThree", $searchTerm);
                  $stmt->bindParam(":companyName", $searchTerm);
                  $stmt->bindParam(":searchIndustry", $searchTerm);
            }
            $stmt->execute();
            return $stmt->FetchAll(PDO::FETCH_ASSOC);
      }
      public function countPendingJobPosts(string $search, string $status)
      {
            $query = "SELECT COUNT(*) as total FROM joblistings j
            JOIN company c ON j.company_id = c.id
            WHERE j.status = :status AND j.postDelete = :postDelete";
            if (!empty($search)) {
                  $query .= " AND (
                  j.title LIKE :searchOne 
                  OR j.description LIKE :searchTwo 
                  OR j.location LIKE :searchThree 
                  OR c.company_name lIKE :companyName
                  OR c.industry LIKE :searchIndustry)";
            }
            $query .= " ORDER BY j.posted_date DESC";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":postDelete", $this->postDelete);
            $stmt->bindParam(":status", $status);
            if (!empty($search)) {
                  $searchTerm = "%$search%";
                  $stmt->bindParam(":searchOne", $searchTerm);
                  $stmt->bindParam(":searchTwo", $searchTerm);
                  $stmt->bindParam(":searchThree", $searchTerm);
                  $stmt->bindParam(":companyName", $searchTerm);
                  $stmt->bindParam(":searchIndustry", $searchTerm);
            }
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
      }
      public function updatePendingJobPost(string $jobId, string $newStatus)
      {
            $query = "UPDATE joblistings SET status = :newStatus WHERE id = :jobId";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":newStatus", $newStatus);
            $stmt->bindParam(":jobId", $jobId);
            return $stmt->execute();
      }
}
