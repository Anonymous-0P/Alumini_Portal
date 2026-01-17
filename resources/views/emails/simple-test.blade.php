<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simple Test Email</title>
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
            background-color: #3490dc;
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
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Simple Test Email - {{ ucfirst($type) }}</h2>
    </div>
    
    <div class="content">
        <p>Hello {{ $userData['name'] ?? 'User' }},</p>
        
        @if($type === 'approval')
            <p>A new alumni has registered on the portal and requires your approval.</p>
            
            <p><strong>User Details:</strong></p>
            <ul>
                <li>Name: {{ $userData['name'] ?? 'Not provided' }}</li>
                <li>Email: {{ $userData['email'] ?? 'Not provided' }}</li>
                <li>USN: {{ $userData['usn'] ?? 'Not provided' }}</li>
            </ul>
            
            <p>Please review this registration and approve or reject it accordingly.</p>
            
        @elseif($type === 'approved')
            <p>Congratulations! Your registration to the Alumni Portal has been <strong>approved</strong>.</p>
            
            <p>You can now log in to the Alumni Portal using your registered email and password.</p>
            
        @elseif($type === 'rejected')
            <p>Thank you for your interest in joining our Alumni Portal.</p>
            
            <p>After reviewing your registration, we regret to inform you that your application has been <strong>declined</strong> at this time.</p>
            
            @if($additionalMessage)
                <p><strong>Additional information:</strong> {{ $additionalMessage }}</p>
            @endif
            
        @else
            <p>This is a simple test email from the Alumni Portal.</p>
        @endif
        
        <p>Thank you,<br>Alumni Portal Team</p>
    </div>
    
    <div class="footer">
        <p>This is an automated test email. Please do not reply to this message.</p>
        <p>Sent at: {{ now() }}</p>
    </div>
</body>
</html>
