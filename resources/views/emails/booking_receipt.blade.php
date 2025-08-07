<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        .container { max-width: 600px; margin: 0 auto; font-family: Arial, sans-serif; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .footer { text-align: center; border-top: 2px solid #000; padding-top: 10px; }
        table { width: 100%; margin-top: 20px; }
        th, td { padding: 8px; text-align: left; }
        .bold { font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1 style="color: #1e40af;">StayEasyUg</h1>
            <p style="font-style: italic;">"Find Your Perfect Stay, the Easy Way!"</p>
            <p>Helping you locate and book rentals, apartments, hostels, hotels, and restaurants.</p>
            <p>Receipt Date: {{ \Carbon\Carbon::now()->toDateString() }}</p>
        </div>

        <!-- Content -->
        <div style="padding: 20px;">
            <h2>Booking Receipt</h2>
            <p><span class="bold">Guest Name:</span> {{ $booking->user->first_name }} {{ $booking->user->last_name }}</p>
            <p><span class="bold">Email:</span> {{ $booking->user->email }}</p>
            <p><span class="bold">Phone:</span> {{ $booking->user->phone_number1 }}</p>
            <p><span class="bold">Booking ID:</span> #{{ $booking->id }}</p>

            <table>
                <tr>
                    <th>Property:</th>
                    <td>{{ $booking->listing->name }}</td>
                </tr>
                <tr>
                    <th>Check-In:</th>
                    <td>{{ \Carbon\Carbon::parse($booking->check_in)->toDateString() }}</td>
                </tr>
                <tr>
                    <th>Check-Out:</th>
                    <td>{{ \Carbon\Carbon::parse($booking->check_out)->toDateString() }}</td>
                </tr>
                <tr>
                    <th>Duration:</th>
                    <td>{{ $booking->days_spent }} days</td>
                </tr>
            </table>

            <table>
                <tr>
                    <th>Price per {{ ucfirst($booking->listing->unit) }}:</th>
                    <td>{{ number_format($booking->listing->price, 2) }} {{ $booking->listing->currency }}</td>
                </tr>
                <tr>
                    <th>Total Cost:</th>
                    <td><strong>{{ number_format($booking->total_cost, 2) }} {{ $booking->listing->currency }}</strong></td>
                </tr>
            </table>

            <p style="margin-top: 20px;"><span class="bold">Payment Status:</span> Paid (Processed on {{ \Carbon\Carbon::parse($booking->updated_at)->toDateTimeString() }})</p>
            <p style="font-size: 12px; color: #666;">Thank you for choosing StayEasyUg! Please contact us at support@stayeasyug.com or +256-XXX-XXX-XXXX for any inquiries.</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p style="font-size: 12px;">StayEasyUg | P.O. Box XXX, Mbarara, Uganda | www.stayeasyug.com</p>
            <p style="font-size: 12px;">Generated on: {{ \Carbon\Carbon::now()->toDateTimeString() }}</p>
        </div>
    </div>
</body>
</html>