<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%); color: white; padding: 30px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { background: #f9fafb; padding: 30px; }
        .info-box { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .info-row { display: flex; padding: 10px 0; border-bottom: 1px solid #e5e7eb; }
        .info-row:last-child { border-bottom: none; }
        .info-label { font-weight: bold; width: 120px; color: #6b7280; }
        .info-value { flex: 1; color: #111827; }
        .message-box { background: white; padding: 20px; border-radius: 8px; border-left: 4px solid #2563eb; }
        .footer { text-align: center; padding: 20px; color: #6b7280; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔥 New Contact Form Submission</h1>
            <p>Heatflo Home Solutions - Website Lead</p>
        </div>
        
        <div class="content">
            <div class="info-box">
                <h2 style="margin-top: 0; color: #1e40af;">Contact Details</h2>
                <div class="info-row">
                    <div class="info-label">Name:</div>
                    <div class="info-value">{{ $lead->name }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email:</div>
                    <div class="info-value"><a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Phone:</div>
                    <div class="info-value">{{ $lead->phone ?? 'Not provided' }}</div>
                </div>
                @if($lead->service)
                <div class="info-row">
                    <div class="info-label">Service:</div>
                    <div class="info-value">{{ ucfirst(str_replace('-', ' ', $lead->service)) }}</div>
                </div>
                @endif
                @if($lead->location)
                <div class="info-row">
                    <div class="info-label">Location:</div>
                    <div class="info-value">{{ $lead->location }}</div>
                </div>
                @endif
                <div class="info-row">
                    <div class="info-label">Source:</div>
                    <div class="info-value">{{ ucfirst(str_replace('_', ' ', $lead->source)) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Date:</div>
                    <div class="info-value">{{ $lead->created_at->format('F j, Y \a\t g:i A') }}</div>
                </div>
            </div>

            <div class="message-box">
                <h3 style="margin-top: 0; color: #1e40af;">Customer Message</h3>
                <p style="margin: 0; line-height: 1.8;">{!! nl2br(e($lead->message)) !!}</p>
            </div>

            <div style="margin-top: 20px; text-align: center;">
                <a href="mailto:{{ $lead->email }}" style="display: inline-block; background: #2563eb; color: white; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: bold;">Reply via Email</a>
                @if($lead->phone)
                <a href="tel:{{ $lead->phone }}" style="display: inline-block; background: #10b981; color: white; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: bold; margin-left: 10px;">Call Customer</a>
                @endif
            </div>
        </div>

        <div class="footer">
            <p>Lead ID: {{ $lead->id }} | Submitted via heatflo.co.zw</p>
            <p>&copy; {{ date('Y') }} Heatflo Home Solutions. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
