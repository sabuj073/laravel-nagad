# Laravel Nagad

Nagad payment gateway integration for Laravel (Bangladesh).

## Installation

```bash
composer require sabuj073/laravel-nagad
```

```bash
php artisan vendor:publish --tag=nagad-config
```

## Configuration

In `.env`:

```
NAGAD_SANDBOX=true
NAGAD_MERCHANT_ID=your_merchant_id
NAGAD_MERCHANT_NUMBER=your_merchant_number
NAGAD_PUBLIC_KEY=your_public_key
NAGAD_PRIVATE_KEY=your_private_key
NAGAD_CALLBACK_URL=https://yoursite.com/nagad/callback
NAGAD_SUCCESS_URL=https://yoursite.com/nagad/success
NAGAD_FAIL_URL=https://yoursite.com/nagad/fail
```

## Usage

**Create payment and redirect:**

```php
use Sabuj073\Nagad\NagadGateway;

$nagad = app(NagadGateway::class);
$result = $nagad->createPayment('500', 'INV-001');
return redirect($nagad->getRedirectUrl($result));
```

**Routes:**

```php
Route::get('/nagad/callback', \Sabuj073\Nagad\Http\Controllers\NagadCallbackController::class)->name('nagad.callback');
Route::get('/nagad/success', fn () => view('nagad.success'))->name('nagad.success');
Route::get('/nagad/fail', fn () => view('nagad.fail'))->name('nagad.fail');
```

**Verify / Refund:**

```php
$nagad->verifyPayment($paymentRefId);
$nagad->refund($paymentRefId, '100', 'Customer request');
```

**Note:** Nagad API endpoints and payload may vary. Adjust `NagadGateway` and config per [Nagad Developer docs](https://developer.nagad.com.bd) when going live.
