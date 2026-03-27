<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentCard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    /**
     * POST /dibsy/pay
     * Proxy payment request to Dibsy gateway.
     * params include: amount, card_token or card details, booking_id
     */
    public function pay(Request $request): JsonResponse
    {
        $request->validate([
            'amount'     => 'required|numeric|min:0.01',
            'booking_id' => 'nullable|exists:bookings,id',
        ]);

        // TODO: Forward request to Dibsy API using their SDK or HTTP client
        // $response = Http::withToken(config('services.dibsy.secret'))
        //     ->post('https://api.dibsy.one/v2/pay', $request->all());

        // Mock response for development:
        $mockResult = [
            'result'       => true,
            'dibsy_status' => 'CAPTURED',
            'message'      => 'Payment successful',
            'url'          => null,
        ];

        Payment::create([
            'user_id'      => auth()->id(),
            'booking_id'   => $request->booking_id,
            'amount'       => $request->amount,
            'dibsy_status' => $mockResult['dibsy_status'],
            'redirect_url' => $mockResult['url'],
            'result'       => $mockResult['result'],
            'message'      => $mockResult['message'],
        ]);

        return response()->json($mockResult);
    }

    public function getCards(Request $request): JsonResponse
    {
        $cards = $request->user()->savedCards()->get()->map(fn ($c) => [
            'id'         => $c->card_token,
            'cardBin'    => $c->card_bin,
            'cardLast4'  => $c->card_last4,
            'cardHolder' => $c->card_holder,
            'cardScheme' => $c->card_scheme,
        ]);

        return response()->json($cards);
    }

    public function deleteCard(Request $request): JsonResponse
    {
        $request->validate(['card_token' => 'required|string']);

        $request->user()->savedCards()
            ->where('card_token', $request->card_token)
            ->delete();

        $remaining = $request->user()->savedCards()->get()->map(fn ($c) => [
            'id'         => $c->card_token,
            'cardBin'    => $c->card_bin,
            'cardLast4'  => $c->card_last4,
            'cardHolder' => $c->card_holder,
            'cardScheme' => $c->card_scheme,
        ]);

        return response()->json($remaining);
    }
}
