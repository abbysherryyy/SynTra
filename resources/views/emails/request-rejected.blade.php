<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Access Request</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; padding: 20px 0; border-bottom: 2px solid #EF4444; }
        .header h1 { color: #EF4444; margin: 0; }
        .content { padding: 30px 0; }
        .footer { text-align: center; padding-top: 20px; border-top: 1px solid #ddd; color: #999; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SynTra</h1>
            <p>Access Request Update</p>
        </div>
        <div class="content">
            <h2>Hello {{ $request->name }},</h2>
            <p>Thank you for your interest in SynTra.</p>
            <p>Your request to access SynTra as a <strong>{{ ucfirst($request->role) }}</strong> has been <strong style="color: red;">reviewed</strong>.</p>
            <p>Unfortunately, we are unable to approve your request at this time.</p>
            <p>If you have any questions, please contact your administrator.</p>
            <br>
            <p>Best regards,</p>
            <p><strong>The SynTra Team</strong></p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} SynTra. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
