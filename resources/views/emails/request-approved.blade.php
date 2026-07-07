<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Access Request Approved</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; padding: 20px 0; border-bottom: 2px solid #5B8DEF; }
        .header h1 { color: #5B8DEF; margin: 0; }
        .content { padding: 30px 0; }
        .footer { text-align: center; padding-top: 20px; border-top: 1px solid #ddd; color: #999; font-size: 12px; }
        .btn { display: inline-block; background: #5B8DEF; color: white; padding: 12px 30px; text-decoration: none; border-radius: 8px; }
        .info-box { background: #F8FAFC; padding: 15px; border-radius: 8px; margin: 15px 0; border-left: 4px solid #5B8DEF; }
        .info-box strong { display: inline-block; min-width: 80px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SynTra</h1>
            <p>Your Account Has Been Approved!</p>
        </div>
        <div class="content">
            <h2>Hello {{ $request->name }},</h2>
            <p>Good news! Your request to access <strong>SynTra</strong> as a <strong>{{ ucfirst($request->role) }}</strong> has been <strong style="color: green;">APPROVED</strong>!</p>

            <div class="info-box">
                <p><strong>Email:</strong> {{ $email ?? $request->email }}</p>
                <p><strong>Password:</strong> {{ $password ?? 'password123' }}</p>
            </div>

            <p style="color: #EF4444; font-size: 14px;">
                ⚠️ <strong>Important:</strong> Please change your password after your first login.
            </p>

            <p style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/login') }}" class="btn">Login to SynTra</a>
            </p>

            <p>If you have any questions, please contact your administrator.</p>
            <p>Thank you for joining SynTra!</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} SynTra. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
