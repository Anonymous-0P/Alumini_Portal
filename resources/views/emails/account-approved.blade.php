<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Account Approved</title>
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
        .button {
            display: inline-block;
            background-color: #3490dc;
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
    </style>
</head>
<body>
    <div class="header">
        <h2>Account Approved</h2>
    </div>
    
    <div class="content">
        <p>Hello {{ $user['name'] }},</p>
        
        <p>Great news! Your Alumni Portal account has been <strong>approved</strong>.</p>
        
        <p>You can now log in to the Alumni Portal using your registered email and password to access all features and connect with fellow alumni.</p>
        
        <div style="text-align: center;">
            <a href="{{ url('/login') }}" class="button">Login Now</a>
        </div>
        
        <p>Your account details:</p>
        <ul>
            <li><strong>Email:</strong> {{ $user['email'] }}</li>
            <li><strong>USN:</strong> {{ $user['usn'] ?? 'Not provided' }}</li>
        </ul>
        
        <p>We're excited to have you as part of our alumni community!</p>
        
        <p>Thank you,<br>Alumni Portal Team</p>
    </div>
    
    <div class="footer">
        <p>This is an automated email. Please do not reply to this message.</p>
    </div>
</body>
</html>
