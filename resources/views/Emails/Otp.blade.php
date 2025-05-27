<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification Code</title>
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
            text-align: center;
            margin-bottom: 30px;
        }
        .otp-container {
            background-color: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
        }
        .otp-code {
            font-size: 36px;
            font-weight: bold;
            color: #007bff;
            letter-spacing: 8px;
            margin: 20px 0;
            font-family: 'Courier New', monospace;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 4px;
            padding: 15px;
            margin: 20px 0;
            color: #856404;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            font-size: 14px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Email Verification Required</h1>
    </div>

    <p>Hello,</p>
    
    <p>You've requested to verify your email address. Please use the verification code below to complete the process:</p>

    <div class="otp-container">
        <h2>Your Verification Code</h2>
        <div class="otp-code">{{ $otp }}</div>
        <p><strong>This code will expire in 10 minutes.</strong></p>
    </div>

    <p>Enter this code on the verification page to confirm your email address.</p>

    <div class="warning">
        <strong>Security Notice:</strong> If you didn't request this verification, please ignore this email. This code is only valid for 10 minutes and can only be used once.
    </div>

    <p>If you're having trouble with email verification, please contact our support team.</p>

    <div class="footer">
        <p>This is an automated message, please do not reply to this email.</p>
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</body>
</html>