<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test Email</title>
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
        <h2>Test Email from Alumni Portal</h2>
    </div>
    
    <div class="content">
        <p>Hello,</p>
        
        <p>This is a test email from the Alumni Portal to verify that your email configuration is working correctly.</p>
        
        <p>If you're seeing this email, it means your SMTP settings are configured properly!</p>
        
        <p>Email Configuration:</p>
        <ul>
            <li>Driver: {{ config('mail.default') }}</li>
            <li>Host: {{ config('mail.mailers.smtp.host') }}</li>
            <li>Port: {{ config('mail.mailers.smtp.port') }}</li>
            <li>Encryption: {{ config('mail.mailers.smtp.encryption') }}</li>
            <li>From Address: {{ config('mail.from.address') }}</li>
        </ul>
        
        <p>Thank you,<br>Alumni Portal Team</p>
    </div>
    
    <div class="footer">
        <p>This is an automated test email. Please do not reply to this message.</p>
        <p>Sent at: {{ now() }}</p>
    </div>
</body>
</html>
