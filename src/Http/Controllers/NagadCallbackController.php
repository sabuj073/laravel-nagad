<?php

namespace Sabuj073\Nagad\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Sabuj073\Nagad\NagadGateway;

class NagadCallbackController extends Controller
{
    public function __invoke(Request $request, NagadGateway $nagad)
    {
        $paymentRefId = $request->input('payment_ref_id') ?? $request->input('paymentReferenceId');
        $status = $request->input('status');

        if (!$paymentRefId) {
            return redirect(config('nagad.fail_url'));
        }

        $result = $nagad->verifyPayment($paymentRefId);

        $completed = ($result['status'] ?? '') === 'Success'
            || ($result['transactionStatus'] ?? '') === 'Completed';

        if ($completed) {
            return redirect(config('nagad.success_url'))->with([
                'nagad_payment_ref_id' => $paymentRefId,
                'nagad_amount' => $result['amount'] ?? null,
                'nagad_order_id' => $result['orderId'] ?? null,
            ]);
        }

        return redirect(config('nagad.fail_url'));
    }
}
