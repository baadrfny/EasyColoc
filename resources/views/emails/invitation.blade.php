<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation to Join {{ $colocation->name }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #4f46e5;
            margin-bottom: 10px;
        }
        .title {
            font-size: 28px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 20px;
        }
        .colocation-name {
            background: #f3f4f6;
            padding: 15px;
            border-radius: 8px;
            font-weight: 600;
            color: #4f46e5;
            text-align: center;
            margin: 20px 0;
        }
        .cta-button {
            display: inline-block;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
            margin: 30px 0;
        }
        .cta-button:hover {
            background: #4338ca;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 14px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🏠 EasyColoc</div>
        </div>
        
        <h1 class="title">You're Invited!</h1>
        
        <p>You've been invited to join a colocation space on EasyColoc.</p>
        
        <div class="colocation-name">
            📍 {{ $colocation->name }}
        </div>
        
        <p>Click the button below to accept the invitation and join the space:</p>
        
        <div style="text-align: center;">
            @if($token)
                <a href="{{ route('invitations.accept', $token) }}" class="cta-button">
                    Accept Invitation & Join
                </a>
            @else
                <a href="{{ route('colocations.join', $colocation->id) }}" class="cta-button">
                    Accept Invitation & Join
                </a>
            @endif
        </div>
        
        <p><small>This invitation link will expire in 7 days. If you didn't expect this invitation, you can safely ignore this email.</small></p>
        
        <div class="footer">
            <p>Best regards,<br>The EasyColoc Team</p>
            <p><small> 2026 EasyColoc. Making colocation living easier.</small></p>
            <p><small>© 2026 EasyColoc. Making colocation living easier.</small></p>
        </div>
    </div>
</body>
</html>