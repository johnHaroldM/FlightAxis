<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Account Credentials</title>
 <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .logo-img {
            height: 175px;
            width: auto;
            margin: 0 auto 30px;
            display: block;
        }
        
        .success-title {
            font-size: 18px;
            color: #64748b;
            margin-bottom: 30px;
            font-weight: 400;
        }
        
        .greeting {
            font-size: 18px;
            color: #1e293b;
            margin-bottom: 20px;
        }
        
        .greeting .name {
            color: #3b82f6;
            font-weight: 600;
        }
        
        .subtitle {
            color: #64748b;
            font-size: 16px;
            line-height: 1.5;
            margin-bottom: 40px;
        }
        
        .account-section {
            background: white;
            border-radius: 16px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(59, 130, 246, 0.1);
            border: 1px solid #e2e8f0;
        }
        
        .section-title {
            color: #3b82f6;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .info-item {
            margin-bottom: 25px;
        }
        
        .info-item:last-child {
            margin-bottom: 0;
        }
        
        .info-label {
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-value {
            background: #dbeafe;
            border: none;
            padding: 15px 20px;
            border-radius: 8px;
            width: 100%;
            font-size: 16px;
            color: #1e40af;
            font-weight: 500;
            transition: all 0.3s ease;
            display: block;
        }
        
        .info-value:hover {
            background: #bfdbfe;
            transform: translateY(-1px);
        }
        
        .password-field .info-value {
            font-family: monospace;
            letter-spacing: 1px;
        }
        
        .security-notice {
            background: white;
            border: 2px solid #fbbf24;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.1);
        }
        
        .security-title {
            color: #92400e;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .security-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .security-list li {
            color: #92400e;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 8px;
            padding-left: 20px;
            position: relative;
        }
        
        .security-list li::before {
            content: '•';
            position: absolute;
            left: 0;
            color: #f59e0b;
            font-weight: bold;
            font-size: 16px;
        }
        
        .cta-button {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white !important;
            border: none;
            padding: 18px 40px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
            display: block;
            margin: 0 auto 40px;
            min-width: 200px;
            text-decoration: none;
            text-align: center;
        }
        
        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.6);
        }
        
        .cta-button:active {
            transform: translateY(0);
        }
        
        .footer {
            text-align: center;
            margin-top: 40px;
        }
        
        .footer p {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 8px;
            line-height: 1.5;
        }
        
        .footer .copyright {
            font-size: 13px;
            color: #94a3b8;
            font-weight: 500;
        }
        
        @media (max-width: 640px) {
            body {
                padding: 20px 15px;
            }
            
            .account-section {
                padding: 25px 20px;
            }
            
            .security-notice {
                padding: 20px;
            }
            
            .info-value {
                padding: 12px 15px;
                font-size: 15px;
            }
            
            .cta-button {
                padding: 16px 32px;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
             <img src="{{ asset('img/FlightAxis11.png') }}" alt="Logo" class="logo-img">
            
            <div class="success-title">
                Your account has been successfully created
            </div>
            
            <div class="greeting">
                Hello <span class="name">{{ $user->name }}</span>,
            </div>
            
            <div class="subtitle">
                Your user account has been created successfully. Below are your account credentials:
            </div>
        </div>
        
        <div class="account-section">
            <h2 class="section-title">Account Information</h2>
            
            <div class="info-item">
                <div class="info-label">Name:</div>
                <div class="info-value">{{ $user->name }}</div>
            </div>
            
            <div class="info-item">
                <div class="info-label">Username:</div>
                <div class="info-value">{{ $user->username }}</div>
            </div>
            
            <div class="info-item">
                <div class="info-label">Email:</div>
                <div class="info-value">{{ $user->email }}</div>
            </div>
            
            <div class="info-item password-field">
                <div class="info-label">Password:</div>
                <div class="info-value">{{ $plainPassword }}</div>
            </div>
            
            @if($user->role)
            <div class="info-item">
                <div class="info-label">Role:</div>
                <div class="info-value">{{ $user->role->name ?? 'User' }}</div>
            </div>
            @endif
        </div>
        
        <div class="security-notice">
            <div class="security-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                </svg>
                Important Security Notice:
            </div>
            <ul class="security-list">
                <li>Please change your password after your first login</li>
                <li>Keep your credentials secure and do not share them with others</li>
                <li>This email contains sensitive information - please delete it after noting your credentials</li>
            </ul>
        </div>
        
        <a href="{{ config('app.url') }}/login" class="cta-button">
            Login to Your Account
        </a>
        
        <div class="footer">
            <p>If you have any questions or need assistance, please contact our support team.</p>
            <p class="copyright">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>