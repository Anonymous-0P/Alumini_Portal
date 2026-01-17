<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Account Has Been Created</title>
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
            background-color: #10B981;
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
            background-color: #10B981;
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
        .credentials-box {
            background-color: #e8f4ff;
            border: 1px solid #b8daff;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Your Account Has Been Created</h2>
    </div>
    
    <div class="content">
        <p>Dear {{ is_array($user) ? $user['name'] : $user->name }},</p>
        
        <p>Welcome to the Alumni Portal! An administrator has created an account for you.</p>
        
        <p>You can now log in to the Alumni Portal using the credentials below:</p>
        
        <div class="credentials-box">
            <p><strong>Your account details:</strong></p>
            <p>Email: {{ is_array($user) ? $user['email'] : $user->email }}</p>
            <p>Password: {{ $password }}</p>
            @if(isset($user['role']))
            <p>Role: {{ ucfirst(is_array($user) ? $user['role'] : $user->role) }}</p>
            @endif
            @if(isset($user['department']))
            <p>Department: {{ is_array($user) ? $user['department'] : $user->department }}</p>
            @endif
        </div>
        
        <p><strong>Important:</strong> We recommend changing your password after your first login for security purposes.</p>
        
        <p>As a member of our alumni network, you can now:</p>
        <ul>
            <li>Connect with other alumni</li>
            <li>Register for events</li>
            <li>Access job opportunities</li>
            <li>Stay updated with the latest news</li>
        </ul>
        
        <a href="{{ url('/login') }}" class="button">Login Now</a>
        
        @if($additionalMessage)
            <div class="message-box">
                <p><strong>Additional information:</strong></p>
                <p>{{ $additionalMessage }}</p>
            </div>
        @endif
        
        <p>Thank you,<br>Alumni Portal Team</p>
    </div>
    
    <div class="footer">
        <p>This is an automated email. Please do not reply to this message.</p>
    </div>
</body>
</html>
