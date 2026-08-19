<?php

namespace Lupid\JobSeeker\Model;

use Lupid\JobSeeker\Config\Database;
use PDO;

class SkillModel
{
      private $pdo;
      public function __construct()
      {
            $this->pdo = (new Database())->getPdo();
      }

      public function showJobseekerSkill($jobseekerId)
      {
            $query = "SELECT s.* FROM skills s JOIN jobseeker_skills js ON s.id = js.skill_id WHERE js.jobseeker_id =:jobseekerId";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":jobseekerId", $jobseekerId);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
      }
}
