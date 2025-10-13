<php

Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BookingController extends Controller
{
    public function confirmBooking(Request $request)
    {
        $amount = $request->input('amount'); // amount in centavos

        // Sanity check to prevent negative or zero amount
        if (!$amount || $amount <= 0) {
            return back()->with('error', 'Invalid payment amount.');
        }

        // Create PayMongo checkout session
        $response = Http::withBasicAuth(config('services.paymongo.secret_key'), '')
            ->post('https://api.paymongo.com/v1/checkout_sessions', [
                'data' => [
                    'attributes' => [
                        'billing' => [
                            'name' => auth()->user()->name ?? 'Guest User', // assuming logged-in user
                            'email' => auth()->user()->email ?? 'guest@example.com',
                            'phone' => auth()->user()->phone ?? '+639000000000',
                        ],
                        'line_items' => [
                            [
                                'currency' => 'PHP',
                                'amount' => $amount,
                                'description' => 'RideHub Car Booking Payment',
                                'name' => 'Car Rental Payment',
                                'quantity' => 1
                            ]
                        ],
                        'payment_method_types' => ['card', 'gcash', 'paymaya'],
                        'send_email_receipt' => true,
                        'show_description' => true,
                        'show_line_items' => true,
                        'cancel_url' => route('browse-available-cars'),
                        'success_url' => route('booking-success'), // define this route & view
                    ]
                ]
            ]);

        if ($response->successful()) {
            $checkoutUrl = $response->json('data.attributes.checkout_url');
            return redirect($checkoutUrl);
        }

        return back()->with('error', 'Failed to initiate payment.');
    }
}
