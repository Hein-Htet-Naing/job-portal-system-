<?php

use Lupid\JobSeeker\Model\SubscriptionModel;

// error_log('Webhook script loaded successfully');
require __DIR__ . "/../../vendor/autoload.php";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();

//  debug lines temporarily
// error_log('Dotenv loaded. Checking .env path: ' . __DIR__ . '/../../');
// error_log('STRIPE_WEBHOOK_SECRET from getenv: ' . (getenv('STRIPE_WEBHOOK_SECRET') ?: 'NOT SET'));
// error_log('STRIPE_WEBHOOK_SECRET from $_ENV: ' . ($_ENV['STRIPE_WEBHOOK_SECRET'] ?? 'NOT SET'));
// error_log('STRIPE_WEBHOOK_SECRET from $_SERVER: ' . ($_SERVER['STRIPE_WEBHOOK_SECRET'] ?? 'NOT SET'));
\Stripe\Stripe::setApiKey($_ENV['STRIPE_WEBHOOK_SECRET']);


$payload = @file_get_contents('php://input');
if (!$payload) {
      http_response_code(400);
      return;
}

$sigHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
$endpointSecret = $_ENV['STRIPE_WEBHOOK_SECRET'];
if (!$endpointSecret) {
      error_log('Webhook secret not configured');
      http_response_code(500);
      return;
}


try {
      $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
} catch (\UnexpectedValueException $e) {
      error_log('Invalid payload: ' . $e->getMessage());
      http_response_code(400);
      return;
} catch (\Stripe\Exception\SignatureVerificationException $e) {
      error_log('Invalid signature: ' . $e->getMessage());
      http_response_code(400);
      return;
}
$sub = new SubscriptionModel();
switch ($event->type) {
      case 'customer.subscription.created':
            handleSubscriptionCreated($event->data->object, $sub);
            break;
      case 'invoice.payment_failed':
            handlePaymentFailed($event->data->object, $sub);
            break;
      case 'customer.subscription.deleted':
            handleSubscriptionDeleted($event->data->object, $sub);
            break;
      default:
            error_log('Unhandled event type: ' . $event->type);
}


function handleSubscriptionCreated($subscription, $sub)
{
      error_log('Processing subscription: ' . $subscription->id);
      error_log('Metadata: ' . json_encode($subscription->metadata));

      $companyId   = $subscription->metadata->co_id;
      $planType    = $subscription->metadata->plan;
      $maxJobPost  = (int)$subscription->metadata->max_job_posts;
      if (!$companyId || !$planType) {
            error_log('Missing metadata: co_id=' . $companyId . ', plan=' . $planType);
            http_response_code(400);
            exit;
      }

      $price = $subscription->items->data[0]->price->unit_amount;

      $startDate = date('Y-m-d');
      $endDate   = date('Y-m-d',  strtotime('+30 days'));
      error_log('companyId: ' . $companyId . ', PlanType: ' . $planType);
      error_log('Subscription dates - Start: ' . $startDate . ', End: ' . $endDate);
      $status    = $subscription->status;
      if (!$startDate || !$endDate) {
            error_log('Missing start date or end date');
            http_response_code(400);
            exit;
      }

      try {
            $sub->setSubscriptionData(
                  $planType,
                  $companyId,
                  $price,
                  $maxJobPost,
                  $subscription->id,
                  $status,
                  $startDate,
                  $endDate
            );
            $companyExist = $sub->checkExistForCompany($companyId);
            if ($companyExist) {
                  $sub->renewSubscription();
                  error_log('Subscription renewed successfully for company: ' . $companyId);
            } else {
                  $sub->saveSubscription();
                  error_log('Subscription saved successfully for company: ' . $companyId);
            }
      } catch (\Exception $e) {
            error_log('Failed to save subscription: ' . $e->getMessage());
            http_response_code(500);
            exit;
      }
      http_response_code(200);
      exit;
}

function handlePaymentFailed($invoice, $sub)
{
      $sub->updateStatus($invoice->id, 'failed');
      error_log('Payment failed for suscription: ' . $invoice->id);
      exit;
}
function handleSubscriptionDeleted($invoice, $sub)
{
      $sub->updateStatus($invoice->id, 'cancelled');
      error_log('Payment failed for suscription: ' . $invoice->id);
      exit;
}
