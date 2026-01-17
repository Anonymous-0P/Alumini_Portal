<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Alumni Registration</title>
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
        .user-details {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .user-details p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>New Alumni Registration</h2>
    </div>
    
    <div class="content">
        <p>Hello Admin,</p>
        
        <p>A new alumni has registered on the portal and requires your approval.</p>
        
        <div class="user-details">
            <p><strong>Name:</strong> {{ $user['name'] }}</p>
            <p><strong>Email:</strong> {{ $user['email'] }}</p>
            <p><strong>USN:</strong> {{ $user['usn'] ?? 'N/A' }}</p>
            <p><strong>Graduation Year:</strong> {{ $user['graduation_year'] ?? 'N/A' }}</p>
            <p><strong>Department:</strong> {{ $user['department'] ?? 'N/A' }}</p>
            <p><strong>Registration Date:</strong> {{ $user['created_at'] ?? now()->format('Y-m-d H:i:s') }}</p>
        </div>
        
        <p>Please review this registration and approve or reject it accordingly. The user is currently waiting for approval and cannot access the portal until their account is approved.</p>
        
        @if(isset($user['id']))
            <a href="{{ url('/admin/users') }}" class="button">Review User Registrations</a>
        @else
            <p><strong>Please log in to the admin panel to review this registration.</strong></p>
        @endif
        
        <p>Thank you,<br>Alumni Portal Team</p>
    </div>
    
    <div class="footer">
        <p>This is an automated email. Please do not reply to this message.</p>
    </div>
</body>
</html>
