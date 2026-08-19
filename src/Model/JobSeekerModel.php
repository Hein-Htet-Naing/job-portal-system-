<?php

namespace Lupid\JobSeeker\Model;

use Lupid\JobSeeker\Config\Database;
use PDO;

class JobSeekerModel
{
      private $pdo;

      private int $userId;
      private string $firstName;
      private string $lastName;
      private int $phone;
      private string $location;
      private string $experience_level;
      private int $experience_years;
      private string $education;
      private string $experience;
      private string $certifications;
      private string $languages;
      private int $expected_salary;
      public string $jobseekerId;

      public function __construct()
      {
            $this->pdo = (new Database())->getPdo();
      }

      public function setJobSeekerData(array $data, string $userId)
      {
            $this->userId = $userId;
            $this->firstName = htmlspecialchars($data['first_name']);
            $this->lastName = htmlspecialchars($data['last_name']);
            $this->phone = htmlspecialchars($data['phone']);
            $this->location = htmlspecialchars($data['location']);
            $this->education = !empty($data['education']) ? htmlspecialchars($data['education']) : "";
            $this->experience = !empty($data['experience']) ? htmlspecialchars($data['experience']) : "";
            $this->experience_level = !empty($data['experience_level']) ? htmlspecialchars($data['experience_level']) : "";
            $this->experience_years = !empty($data['experience_years']) ? htmlspecialchars($data['experience_years']) : 0;
            $this->certifications = !empty($data['certifications']) ? htmlspecialchars($data['certifications']) : "";
            $this->languages = !empty($data['languages']) ? htmlspecialchars($data['languages']) : "";
            $this->expected_salary = !empty($data['expected_salary']) ? (int)$data['expected_salary'] : 0;
      }

      public function saveJobSeeker()
      {
            $query = "INSERT INTO jobseekers(first_name, last_name, phone, location,user_id)
             VALUES(:first_name,:last_name,:phone,:location,:user_id)";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":first_name", $this->firstName);
            $stmt->bindParam(':last_name', $this->lastName);
            $stmt->bindParam(':phone', $this->phone);
            $stmt->bindParam(':location', $this->location);
            $stmt->bindParam(':user_id', $this->userId);
            if ($stmt->execute()) {
                  $this->jobseekerId = $this->pdo->lastInsertId();
                  return true;
            };
            return false;
      }

      public function getUserById(string $userId)
      {
            $query = "SELECT * FROM jobseekers WHERE user_id = :user_id";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':user_id', $userId);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
      }

      public function setProfileImage(string $imageName, string $userId)
      {
            $query = "UPDATE jobseekers SET profile_picture = :image_name WHERE user_id =:userId";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":image_name", $imageName);
            $stmt->bindParam(":userId", $userId);
            $stmt->execute();
      }

      public function setResume(string $resumeName, string $userId)
      {
            $query = "UPDATE jobseekers SET resume_path = :resume_name WHERE user_id =:userId";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":resume_name", $resumeName);
            $stmt->bindParam(":userId", $userId);
            $stmt->execute();
      }

      public function updateJobseekerProfile()
      {
            $currentData = $this->getUserById($this->userId);
            $fields = [];
            $params = [':user_id' => $this->userId];

            $updatableFields = [
                  'first_name' => $this->firstName,
                  'last_name' => $this->lastName,
                  'phone' => $this->phone,
                  'location' => $this->location,
                  'education' => $this->education,
                  'experience' => $this->experience,
                  'experience_level' => $this->experience_level,
                  'experience_years' => $this->experience_years,
                  'certifications' => $this->certifications,
                  'languages' => $this->languages,
                  'expected_salary' => $this->expected_salary
            ];

            foreach ($updatableFields as $column => $newValue) {

                  $currentValue = $currentData[$column] ?? null;

                  if ($newValue != $currentValue) {
                        $fields[] = "$column = :$column";
                        $params[":$column"] = $newValue;
                  }
            }

            if (empty($fields)) {
                  return false;
            }
            $query = "UPDATE jobseekers SET " . implode(", ", $fields) . " WHERE user_id = :user_id";
            $stmt = $this->pdo->prepare($query);

            return $stmt->execute($params);
      }

      public function checkskills(string $skillName)
      {
            $query = "SELECT id FROM skills WHERE name = :skillName";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":skillName", $skillName);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
      }

      public function insertSkill(string $skillName)
      {
            $query = "INSERT INTO skills(name) VALUES(:skillName)";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":skillName", $skillName);
            $stmt->execute();
            return $this->pdo->lastInsertId();
      }

      public function associateSkillWithJobseeker(string $jobseekerId, int $skillId)
      {
            $query = "INSERT IGNORE INTO jobseeker_skills(jobseeker_id, skill_id) VALUES(:jobseekerId, :skillId)";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":jobseekerId", $jobseekerId);
            $stmt->bindParam(":skillId", $skillId);
            return $stmt->execute();
      }

      public function getAllUsers(string $search, bool $status, int $limit, int $offset)
      {
            $query = "SELECT js.id, js.resume_path, js.first_name, js.last_name, js.phone, js.location,js.profile_picture,js.is_available, js.created_at, u.email FROM jobseekers js
            JOIN users u ON js.user_id = u.id 
            WHERE js.is_available = :status";
            if (!empty($search)) {
                  $query .= " AND (
                  js.first_name LIKE :searchFName     
                  OR js.last_name LIKE :searchLName
                  OR js.location LIKE :searchLocation
                  OR u.email LIKE :searchEmail)";
            }
            $query .= " ORDER BY js.created_at DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
            $stmt = $this->pdo->prepare($query);
            if (!empty($search)) {
                  $searchTerm = "%$search%";
                  $stmt->bindParam(":searchFName", $searchTerm);
                  $stmt->bindParam(":searchLName", $searchTerm);
                  $stmt->bindParam(":searchLocation", $searchTerm);
                  $stmt->bindParam(":searchEmail", $searchTerm);
            }
            $stmt->bindParam(":status", $status);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
      }
      public function countJobseekers(string $search, bool $status)
      {
            $query = "SELECT COUNT(*) as total FROM jobseekers js
            JOIN users u ON js.user_id = u.id 
            WHERE js.is_available = :status";
            if (!empty($search)) {
                  $query .= " AND (
                  js.first_name LIKE :searchFName
                  OR js.last_name LIKE :searchLName
                  OR js.location LIKE :searchLocation
                  OR u.email LIKE :searchEmail)";
            }
            $stmt = $this->pdo->prepare($query);
            if (!empty($search)) {
                  $searchTerm = "%$search%";
                  $stmt->bindParam(":searchFName", $searchTerm);
                  $stmt->bindParam(":searchLName", $searchTerm);
                  $stmt->bindParam(":searchLocation", $searchTerm);
                  $stmt->bindParam(":searchEmail", $searchTerm);
            }
            $stmt->bindParam(":status", $status);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
      }
      public function updateAvailability(string $jobseekerId, bool $isAvailable)
      {
            $query = "UPDATE jobseekers SET is_available = :isAvailable WHERE id = :jobseekerId";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":isAvailable", $isAvailable, PDO::PARAM_BOOL);
            $stmt->bindParam(":jobseekerId", $jobseekerId);
            return $stmt->execute();
      }
}
