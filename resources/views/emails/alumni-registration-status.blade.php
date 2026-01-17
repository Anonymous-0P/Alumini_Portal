<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Alumni Registration Status</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: {{ $status === 'approved' ? '#10B981' : '#EF4444' }};
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            padding: 20px;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 5px 5px;
        }
        .button {
            display: inline-block;
            background-color: {{ $status === 'approved' ? '#10B981' : '#6B7280' }};
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #666;
            text-align: center;
        }
        .message-box {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Alumni Registration {{ ucfirst($status) }}</h2>
    </div>
    
    <div class="content">
        <p>Dear {{ is_array($user) ? $user['name'] : $user->name }},</p>
        
        @if($status === 'approved')
            <p>Congratulations! Your registration to the Alumni Portal has been <strong>approved</strong>.</p>
            
            <p>You can now log in to the Alumni Portal using your registered email and the password you created during registration.</p>
            
            <div class="message-box">
                <p><strong>Your account details:</strong></p>
                <p><strong>Email:</strong> {{ is_array($user) ? $user['email'] : $user->email }}</p>
                <p><strong>USN:</strong> {{ is_array($user) ? ($user['usn'] ?? 'N/A') : ($user->usn ?? 'N/A') }}</p>
                <p><strong>Status:</strong> Approved ✓</p>
            </div>
            
            <p>As a member of our alumni network, you can now:</p>
            <ul>
                <li>Connect with other alumni</li>
                <li>Register for events</li>
                <li>Access job opportunities</li>
                <li>Share your success stories</li>
                <li>Stay updated with the latest news</li>
            </ul>
            
            <a href="{{ url('/login') }}" class="button">Login Now</a>
            
            <p style="margin-top: 20px; font-size: 14px; color: #666;">
                <strong>Note:</strong> Use the same password you created during registration to log in.
            </p>
        @else
            <p>Thank you for your interest in joining our Alumni Portal.</p>
            
            <p>After reviewing your registration, we regret to inform you that your application has been <strong>declined</strong> at this time.</p>
            
            @if($additionalMessage)
                <div class="message-box">
                    <p><strong>Additional information:</strong></p>
                    <p>{{ $additionalMessage }}</p>
                </div>
            @endif
            
            <p>If you believe this is an error or would like to provide additional information for reconsideration, please contact the administrator.</p>
        @endif
        
        <p>Thank you,<br>Alumni Portal Team</p>
    </div>
    
    <div class="footer">
        <p>This is an automated email. Please do not reply to this message.</p>
    </div>
</body>
</html>
