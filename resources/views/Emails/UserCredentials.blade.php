<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Account Credentials</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #007bff;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
        }
        .credentials-box {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .credential-item {
            margin: 10px 0;
            padding: 10px;
            background-color: white;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }
        .credential-label {
            font-weight: bold;
            color: #495057;
            display: inline-block;
            width: 100px;
        }
        .credential-value {
            color: #007bff;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            background-color: #e9ecef;
            padding: 2px 6px;
            border-radius: 3px;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
        }
        .button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to {{ config('app.name') }}!</h1>
            <p>Your account has been successfully created</p>
        </div>

        <p>Hello <strong>{{ $user->name }}</strong>,</p>

        <p>Your user account has been created successfully. Below are your account credentials:</p>

        <div class="credentials-box">
            <h3>Account Information</h3>
            
            <div class="credential-item">
                <span class="credential-label">Name:</span>
                <span class="credential-value">{{ $user->name }}</span>
            </div>

            <div class="credential-item">
                <span class="credential-label">Username:</span>
                <span class="credential-value">{{ $user->username }}</span>
            </div>

            <div class="credential-item">
                <span class="credential-label">Email:</span>
                <span class="credential-value">{{ $user->email }}</span>
            </div>

            <div class="credential-item">
                <span class="credential-label">Password:</span>
                <span class="credential-value">{{ $plainPassword }}</span>
            </div>

            @if($user->role)
            <div class="credential-item">
                <span class="credential-label">Role:</span>
                <span class="credential-value">{{ $user->role->name ?? 'User' }}</span>
            </div>
            @endif
        </div>

        <div class="warning">
            <strong>Important Security Notice:</strong>
            <ul>
                <li>Please change your password after your first login</li>
                <li>Keep your credentials secure and do not share them with others</li>
                <li>This email contains sensitive information - please delete it after noting your credentials</li>
            </ul>
        </div>

        <div style="text-align: center;">
            <a href="{{ config('app.url') }}/login" class="button">Login to Your Account</a>
        </div>

        <div class="footer">
            <p>If you have any questions or need assistance, please contact our support team.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>