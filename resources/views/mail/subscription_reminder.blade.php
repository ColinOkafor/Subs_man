<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Reminder</title>
</head>
<body style="font-family: sans-serif; background:#f9fafb; margin:0; padding:0;">

    <div style="max-width:520px; margin:40px auto; background:#fff; border-radius:12px; border:1px solid #e5e7eb; padding:32px;">

        <h1 style="font-size:20px; color:#f97316; margin:0 0 4px;">SubsMan</h1>
        <p style="font-size:12px; color:#9ca3af; margin:0 0 24px;">Subscription Reminder</p>

        <p style="font-size:15px; color:#111827;">
            Hi <strong>{{ $subscription->user->name }}</strong>,
        </p>

        <p style="font-size:15px; color:#374151;">
            Just a heads-up — your <strong>{{ $subscription->name }}</strong> subscription
            is due <strong>tomorrow</strong>.
        </p>

        <div style="background:#fff7ed; border:1px solid #fed7aa; border-radius:8px; padding:16px; margin:24px 0;">
            <p style="margin:0 0 6px; font-size:13px; color:#9ca3af;">AMOUNT DUE</p>
            <p style="margin:0; font-size:24px; font-weight:bold; color:#f97316;">${{ number_format($subscription->cost, 2) }}</p>
            <p style="margin:4px 0 0; font-size:13px; color:#6b7280;">{{ ucfirst($subscription->billing_cycle) }} · {{ $subscription->category }}</p>
        </div>

        <p style="font-size:14px; color:#6b7280;">
            Log in to SubsMan to manage your subscriptions.
        </p>

        <p style="font-size:12px; color:#d1d5db; margin-top:32px;">
            You're receiving this because you have an active SubsMan account.
        </p>

    </div>

</body>
</html>