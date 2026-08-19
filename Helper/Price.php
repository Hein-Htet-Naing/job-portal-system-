<?php

namespace Helper;

class Price
{
      private array $priceIDMap;

      public function __construct()
      {
            $this->priceIDMap = [
                  'pro'     => $_ENV['STRIPE_PRICE_PRO'] ?? null,
                  'pro_max' => $_ENV['STRIPE_PRICE_PROMAX'] ?? null,
            ];
      }

      public function getPriceID(string $planType): ?string
      {
            return $this->priceIDMap[$planType] ?? null;
      }

      public function isValidPlan(string $planType): bool
      {
            return isset($this->priceIDMap[$planType])
                  && !empty($this->priceIDMap[$planType]);
      }
}
