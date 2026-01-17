<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset - Temporary Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background-color: #f9fafb;
            border-radius: 8px;
            padding: 30px;
            border: 1px solid #e5e7eb;
        }
        .header {
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            color: white;
            padding: 20px;
            border-radius: 8px 8px 0 0;
            text-align: center;
            margin: -30px -30px 20px -30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        .password-box {
            background-color: #eff6ff;
            border: 2px solid #2563eb;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .password-label {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 10px;
        }
        .password {
            font-size: 28px;
            font-weight: bold;
            color: #1f2937;
            letter-spacing: 2px;
            font-family: 'Courier New', monospace;
        }
        .warning {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .warning-icon {
            color: #f59e0b;
            font-weight: bold;
            margin-right: 5px;
        }
        .instructions {
            background-color: #f3f4f6;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .instructions ol {
            margin: 10px 0;
            padding-left: 20px;
        }
        .instructions li {
            margin: 8px 0;
        }
        .button {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 14px;
        }
        .security-note {
            background-color: #fee2e2;
            border-left: 4px solid #ef4444;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 Password Reset Request</h1>
        </div>
        
        <div class="content">
            <p>Hello <strong>{{ $user->name }}</strong>,</p>
            
            <p>We received a request to reset your password for your Alumni Portal account. Your temporary password has been generated successfully.</p>
            
            <div class="password-box">
                <div class="password-label">Your Temporary Password:</div>
                <div class="password">{{ $temporaryPassword }}</div>
            </div>
            
            <div class="warning">
                <span class="warning-icon">⚠️</span>
                <strong>Important Security Notice:</strong> This is a temporary password. For your account security, please change it immediately after logging in.
            </div>
            
            <div class="instructions">
                <strong>Next Steps:</strong>
                <ol>
                    <li>Go to the login page</li>
                    <li>Enter your email: <strong>{{ $user->email }}</strong></li>
                    <li>Use the temporary password shown above</li>
                    <li>After logging in, go to your profile settings</li>
                    <li>Change your password to something secure and memorable</li>
                </ol>
            </div>
            
            <div style="text-align: center;">
                <a href="{{ route('login') }}" class="button">Login to Your Account</a>
            </div>
            
            <div class="security-note">
                <strong>🛡️ Security Tips:</strong>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Never share your password with anyone</li>
                    <li>Use a unique password that you don't use elsewhere</li>
                    <li>Include a mix of uppercase, lowercase, numbers, and symbols</li>
                    <li>Make it at least 8 characters long</li>
                </ul>
            </div>
            
            <p style="margin-top: 20px; color: #6b7280; font-size: 14px;">
                <strong>Didn't request this?</strong> If you didn't request a password reset, please contact our support team immediately as someone may be trying to access your account.
            </p>
        </div>
        
        <div class="footer">
            <p>This is an automated email from Alumni Portal. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} Alumni Portal. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
