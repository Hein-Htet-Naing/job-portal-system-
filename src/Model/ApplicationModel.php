<?php

namespace Lupid\JobSeeker\Model;

use Lupid\JobSeeker\Config\Database;
use PDO;

class ApplicationModel
{
      private $pdo;
      private string $status = "pending";
      private string $jobId;
      private string $jobseekerId;
      private string $coverLetter;
      public function __construct()
      {
            $this->pdo = (new Database())->getPdo();
      }

      public function setApplicationData(string $jobId, string $jobseekerId, string $coverLetter)
      {
            $this->jobId = $jobId;
            $this->jobseekerId = $jobseekerId;
            $this->coverLetter = $coverLetter;
      }


      public function checkDuplicateApplication()
      {
            $query = "SELECT id FROM applications WHERE joblisting_id = :joblistingId AND jobseeker_id = :jobseekerId LIMIT 1";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":joblistingId", $this->jobId);
            $stmt->bindParam(":jobseekerId", $this->jobseekerId);
            $stmt->execute();

            return $stmt->rowCount() > 0;
      }


      public function insertApplication()
      {
            $query = "INSERT INTO applications (jobseeker_id, joblisting_id, status, cover_letter)
                        VALUES (:jobseekerId, :jobId, :status,:coverLetter)";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":jobseekerId", $this->jobseekerId);
            $stmt->bindParam(":jobId", $this->jobId);
            $stmt->bindParam(":status", $this->status);
            $stmt->bindParam(":coverLetter", $this->coverLetter);
            $stmt->execute();

            return $stmt->rowCount() > 0;
      }

      public function checkUserApplication(string $userId, string $jobId)
      {
            $query = "SELECT a.* FROM applications a 
                      JOIN jobseekers js ON a.jobseeker_id = js.id
                      WHERE js.user_id =:userId AND a.joblisting_id =:jobId LIMIT 1";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":userId", $userId);
            $stmt->bindParam(":jobId", $jobId);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                  return $stmt->fetch(PDO::FETCH_ASSOC);
            };
            return false;
      }

      public function getJobseekerApplication(string $jobseekerId, string $filterByStatus, int $limit, $offset)
      {
            $query = "SELECT a.status,a.applied_at, j.*, c.company_name, c.logo_path FROM applications a 
                      JOIN joblistings j ON a.joblisting_id = j.id
                      LEFT JOIN company c ON c.id = j.company_id
                      WHERE a.jobseeker_id = :jobseekerId
                       ";
            if (!empty($filterByStatus)) {
                  $query .= " AND a.status =:status";
            }
            $query .= " ORDER BY a.applied_at DESC LIMIT :limit OFFSET :offset";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":jobseekerId", $jobseekerId);
            $stmt->bindParam(":limit", $limit);
            $stmt->bindParam(":offset", $offset);
            if (!empty($filterByStatus)) {
                  $stmt->bindParam(":status", $filterByStatus);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
      }

      public function countApplications(string $jobseekerId, string $filterByStatus)
      {
            $query = "SELECT COUNT(*) as total FROM applications a 
                      JOIN joblistings j ON a.joblisting_id = j.id
                      LEFT JOIN company c ON c.id = j.company_id
                      WHERE a.jobseeker_id = :jobseekerId
                       ";
            if (!empty($filterByStatus)) {
                  $query .= " AND a.status =:status";
            }
            $query .= " ORDER BY a.applied_at DESC";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":jobseekerId", $jobseekerId);
            if (!empty($filterByStatus)) {
                  $stmt->bindParam(":status", $filterByStatus);
            }
            $stmt->execute();
            return $stmt->fetch()['total'];
      }
      public function getCompanyApplication(string $companyId, int $limit, int $offset)
      {
            $query = "SELECT a.*, j.title as job_title, j.location as job_location, j.job_type,
                     js.first_name, js.last_name, js.phone, js.location,
                     js.resume_path, js.profile_picture, u.email
              FROM  applications a 
              INNER JOIN joblistings j ON a.joblisting_id = j.id
              INNER JOIN jobseekers js ON a.jobseeker_id = js.id
              JOIN users u ON u.id = js.user_id
              WHERE j.company_id = :company_id ORDER BY a.applied_at DESC
              LIMIT :limit OFFSET :offset";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":company_id", $companyId);
            $stmt->bindParam(":limit", $limit);
            $stmt->bindParam(":offset", $offset);
            $stmt->execute();
            return $stmt->FetchAll(PDO::FETCH_ASSOC);
      }
      public function getApplicationCount(string $companyId)
      {
            $query = "SELECT COUNT(*) as count FROM applications a
              INNER JOIN joblistings j ON a.joblisting_id = j.id
              INNER JOIN jobseekers js ON a.jobseeker_id = js.id
              WHERE j.company_id = :company_id";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":company_id", $companyId);
            $stmt->execute();
            $result = $stmt->Fetch(PDO::FETCH_ASSOC);
            return $result['count'];
      }

      public function updateApplicationStatus(string $applicationId, string $companyId, string $status)
      {
            $query = "UPDATE applications a
              INNER JOIN joblistings j ON a.joblisting_id = j.id
              SET a.status = :status
              WHERE a.id = :id AND j.company_id = :company_id";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":company_id", $companyId);
            $stmt->bindParam(":status", $status);
            $stmt->bindParam(":id", $applicationId);
            return $stmt->execute();
      }
      public function scheduleInterview(string $applicationId, string $companyId, string $schedule_date, string $schedule_time)
      {
            $datetime = $schedule_date . ' ' . $schedule_time;
            $query = "UPDATE applications a
              INNER JOIN joblistings j ON a.joblisting_id = j.id
              SET a.status = 'shortlisted',
                  a.shortlisted_date = NOW(),
                  a.interview_date = :interview_date
              WHERE a.id = :id AND j.company_id = :company_id";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":company_id", $companyId);
            $stmt->bindParam(":interview_date", $datetime);
            $stmt->bindParam(":id", $applicationId);
            return $stmt->execute();
      }
      public function countTotalApplication(string $companyId)
      {
            $query = "SELECT COUNT(*) as total FROM applications a
                      JOIN joblistings j ON a.joblisting_id = j.id
                      WHERE j.company_id = :companyId AND a.status IN ('pending', 'shortlisted')";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":companyId", $companyId);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
      }
}
