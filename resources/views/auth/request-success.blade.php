<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SynTra - Request Submitted</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * { font-family: 'Inter', sans-serif; }
        h1, h2, h3 { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#5B8DEF]/10 to-[#7FD6C2]/10 flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center">
            <div class="text-7xl mb-4">✅</div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Request Submitted!</h2>
            <p class="text-gray-600 mb-6">
                Your access request has been submitted successfully.<br>
                An administrator will review it shortly.
            </p>
            <div class="flex gap-3">
                <a href="{{ route('login') }}" class="flex-1 bg-[#5B8DEF] hover:bg-[#4A7BD6] text-white py-2.5 rounded-xl font-medium transition">
                    Back to Login
                </a>
            </div>
        </div>
    </div>

</body>
</html>
