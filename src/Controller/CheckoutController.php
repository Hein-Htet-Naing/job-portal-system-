<?php

namespace Lupid\JobSeeker\Controller;

use Lupid\JobSeeker\Model\SubscriptionModel;
use  Helper\HTTP;
use Helper\Price;


class CheckoutController
{
      private \Stripe\StripeClient $stripe;

      public function __construct()
      {
            $secretKey = $_ENV['STRIPE_SECRET_KEY'];
            if (!$secretKey) {
                  throw new \Exception('Stripe secret key not configured.');
            }
            $this->stripe = new \Stripe\StripeClient($secretKey);
      }

      public function handle()
      {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                  if (empty(trim($_POST['subscription_type']))) {
                        $_SESSION['error'] = 'Please Select a Plan';
                        HTTP::redirect('View/Auth/register.php');
                        return;
                  }
            }
            $plan = $_POST['subscription_type'];
            $companyId = $_SESSION['co_Id'];


            if ($plan === 'free') {
                  // Save free plan directly (no Stripe)
                  $subscriptionModel = new SubscriptionModel();
                  $subscriptionModel->setSubscriptionData($plan, $companyId, 0, 1, "", "active", date('Y-m-d'), date('Y-m-d', strtotime('+30 days')));
                  HTTP::redirect('View/Company/companyDashboard.php');
                  exit;
            }
            $getPrice = new Price();
            $priceId = $getPrice->getPriceID($plan);

            $session = $this->stripe->checkout->sessions->create([
                  'payment_method_types' => ['card'],
                  'mode' => 'subscription',
                  'line_items' => [[
                        'price' => $priceId,
                        'quantity' => 1,
                  ]],
                  'subscription_data' => [
                        'metadata' => [
                              'co_id' => $companyId,
                              'plan' => $plan,
                              'max_job_posts' => $plan === 'pro' ? 20 : 50
                        ]
                  ],
                  'success_url' => 'http://localhost/jobSeeker/View/Company/companyDashboard.php?session_id={CHECKOUT_SESSION_ID}',
                  'cancel_url'  => 'http://localhost/jobSeeker/View/subscription.php',
            ]);
            HTTP::redirect($session->url);
      }
}
