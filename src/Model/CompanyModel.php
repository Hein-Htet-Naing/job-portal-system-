<?php

namespace Lupid\JobSeeker\Model;

use Lupid\JobSeeker\Config\Database;
use PDO;

class CompanyModel
{
      private $pdo;

      private int $userId;
      public int $companyId;
      private string $companyName;
      private string $contactPerson;
      private string $companyPhone;
      private string $address;
      private string $city;
      private string $state;
      private string $country;
      private string $industry;
      private string $website;
      private string $about;
      private array $logo;

      public function __construct()
      {
            $this->pdo = (new Database())->getPdo();
      }

      public function setCompanyData(array $data, string $userId)
      {
            $this->userId = $userId;
            $this->companyName = htmlspecialchars(strip_tags($data['company_name']));
            $this->contactPerson = htmlspecialchars(strip_tags($data['contact_person']));
            $this->companyPhone = htmlspecialchars(strip_tags($data['company_phone']));
            $this->address = htmlspecialchars(strip_tags($data['address']));
            $this->city = htmlspecialchars(strip_tags($data['city']));
            $this->state = htmlspecialchars(strip_tags($data['state']));
            $this->country = htmlspecialchars(strip_tags($data['country']));
            $this->industry = htmlspecialchars(strip_tags($data['industry']));
            $this->website = !empty($data['website']) ? htmlspecialchars(strip_tags($data['industry'])) : "";
            $this->about = !empty($data['about']) ? htmlspecialchars(strip_tags($data['about'])) : "";
      }

      public function saveCompanyData()
      {
            $query = "INSERT INTO company(company_name, contact_person, phone, address, city, state, country, industry, user_id)
            VALUES(:company_name, :contact_person,:company_phone, :address, :city, :state, :country, :industry, :user_id)";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":company_name", $this->companyName);
            $stmt->bindParam(":contact_person", $this->contactPerson);
            $stmt->bindParam(":company_phone", $this->companyPhone);
            $stmt->bindParam(":address", $this->address);
            $stmt->bindParam(":city", $this->city);
            $stmt->bindParam(":state", $this->state);
            $stmt->bindParam(":country", $this->country);
            $stmt->bindParam(":industry", $this->industry);
            $stmt->bindParam(":user_id", $this->userId);
            if ($stmt->execute()) {
                  $this->companyId = $this->pdo->lastinsertId();
                  return true;
            }
            return false;
      }

      public function updateCompanyData()
      {
            $currentData = $this->getCompanyData($this->userId);

            $fields = [];
            $params = [':user_id' => $this->userId];

            // Compare each property with current DB value
            if ($this->companyName !== $currentData['company_name']) {
                  $fields[] = "company_name = :company_name";
                  $params[':company_name'] = $this->companyName;
            }
            if ($this->contactPerson !== $currentData['contact_person']) {
                  $fields[] = "contact_person = :contact_person";
                  $params[':contact_person'] = $this->contactPerson;
            }
            if ($this->companyPhone !== $currentData['phone']) {
                  $fields[] = "phone = :phone";
                  $params[':phone'] = $this->companyPhone;
            }
            if ($this->address !== $currentData['address']) {
                  $fields[] = "address = :address";
                  $params[':address'] = $this->address;
            }
            if ($this->city !== $currentData['city']) {
                  $fields[] = "city = :city";
                  $params[':city'] = $this->city;
            }
            if ($this->state !== $currentData['state']) {
                  $fields[] = "state = :state";
                  $params[':state'] = $this->state;
            }
            if ($this->country !== $currentData['country']) {
                  $fields[] = "country = :country";
                  $params[':country'] = $this->country;
            }
            if ($this->industry !== $currentData['industry']) {
                  $fields[] = "industry = :industry";
                  $params[':industry'] = $this->industry;
            }

            if ($this->website !== $currentData['website']) {
                  $fields[] = "website = :website";
                  $params[':website'] = $this->website;
            }
            if ($this->about !== $currentData['about']) {
                  $fields[] = "about = :about";
                  $params[':about'] = $this->about;
            }
            if (empty($fields)) {
                  return false;
            }
            $query = "UPDATE company SET " . implode(", ", $fields) . " WHERE user_id = :user_id";
            $stmt = $this->pdo->prepare($query);

            return $stmt->execute($params);
      }

      public function getCompanyData(string $userId)
      {
            $query = "SELECT c.* , u.email 
            FROM company c LEFT JOIN users u 
            ON c.user_id = u.id 
            WHERE c.user_id = :userId";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":userId", $userId);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
      }

      public function updateJobPostCount(string $companyId)
      {
            $query = "UPDATE company SET job_post_count = job_post_count + 1 where id = :companyId";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":companyId", $companyId);
            return $stmt->execute();
      }

      public function setProfileImage(array $file)
      {
            $this->logo = $file['logo'] ?? null;
      }

      public function getImage()
      {
            return $this->logo;
      }

      public function updateCompanyLogo(string $imageName, string $userId)
      {
            $query = "UPDATE company SET logo_path = :logoPath where user_id = :userId";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":logoPath", $imageName);
            $stmt->bindParam(":userId", $userId);
            return $stmt->execute();
      }
      public function resetJobPostCount(string $companyId)
      {
            $num = 0;
            $query = "UPDATE company SET job_post_count = :job_post_count where id = :companyId";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":companyId", $companyId);
            $stmt->bindParam(":job_post_count", $num);
            return $stmt->execute();
      }
      public function postCount(string $companyId)
      {
            $query = "SELECT job_post_count from company where id = :company_id";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":company_id", $companyId);
            $stmt->execute();
            //return as integer instead of array
            return $stmt->Fetch(PDO::FETCH_ASSOC);
      }

      public function getAllCompaninesNotVerified(string $search, string $limit, string $offset)
      {
            $isVerified = 0;
            $query = "SELECT c.company_name, c.id,c.about,c.state, c.industry,c.website, c.city, c.created_at, c.logo_path, u.email FROM company c 
            LEFT JOIN users u ON c.user_id = u.id 
            WHERE c.isVerified = :isVerified";
            if (!empty($search)) {
                  $query .= " AND (
                  c.company_name LIKE :searchCompany 
                  OR c.city LIKE :searchCity    
                  OR c.state LIKE :searchState 
                  OR c.industry LIKE :searchIndustry
                  OR u.email LIKE :searchEmail)";
            }
            $query .= " ORDER BY c.created_at DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":isVerified", $isVerified);
            if (!empty($search)) {

                  $searchTerm = "%$search%";
                  $stmt->bindParam(":searchCompany", $searchTerm);
                  $stmt->bindParam(":searchCity", $searchTerm);
                  $stmt->bindParam(":searchState", $searchTerm);
                  $stmt->bindParam(":searchIndustry", $searchTerm);
                  $stmt->bindParam(":searchEmail", $searchTerm);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
      }
      public function countCompaniesNotverified(string $search)
      {
            $isVerified = 0;
            $query = "SELECT COUNT(*) as total FROM company c 
            WHERE c.isVerified = :isVerified";
            if (!empty($search)) {
                  $query .= " AND (
                  c.company_name LIKE :searchCompany 
                  OR c.city LIKE :searchCity 
                  OR c.state LIKE :searchState 
                  OR c.industry LIKE :searchIndustry
                  OR u.email LIKE :searchEmail)";
            }
            $query .= " ORDER BY c.created_at DESC ";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":isVerified", $isVerified);
            if (!empty($search)) {

                  $searchTerm = "%$search%";
                  $stmt->bindParam(":searchCompany", $searchTerm);
                  $stmt->bindParam(":searchCity", $searchTerm);
                  $stmt->bindParam(":searchState", $searchTerm);
                  $stmt->bindParam(":searchIndustry", $searchTerm);
                  $stmt->bindParam(":searchEmail", $searchTerm);
            }
            $stmt->execute();
            return $stmt->fetch()['total'];
      }
      public function verifyCompany(string $companyId, bool $isVerified)
      {
            $query = "UPDATE company SET isVerified = :isVerified WHERE id = :companyId";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindValue(":isVerified", $isVerified ? 1 : 0, PDO::PARAM_INT);
            $stmt->bindParam(":companyId", $companyId);
            return $stmt->execute();
      }
}
