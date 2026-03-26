<?php
// ==========================================
// EXE 1: Định nghĩa hằng số cấu hình hệ thống AI
// ==========================================
define('APP_NAME', 'Gemini Assistant Clone');
define('AI_MODEL_VERSION', 'v2.5-pro');
define('MAX_TOKENS', 4096);
define('IS_PREMIUM_ENABLED', true);
define('AI_PI', 3.14159265359); // Số PI theo hình mẫu
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EXE 1 - Thông số cấu hình AI</title>
    <!-- Sử dụng Tailwind CSS qua CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans text-gray-800 antialiased p-4 md:p-8 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-2xl">
        <header class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-blue-700 tracking-tight">Bài 1: Khai báo Hằng số</h1>
        </header>

        <section class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <div class="p-6 border-b border-gray-100 bg-blue-50/50">
                <h2 class="text-2xl font-bold text-blue-600 flex items-center justify-center">
                    <span class="bg-blue-100 p-2 rounded-lg mr-3 text-xl">⚙️</span>
                    Thông số cấu hình AI
                </h2>
            </div>
            <div class="p-8">
                <ul class="space-y-3 font-medium text-lg">
                    <li class="flex items-center p-4 bg-gray-50 rounded-lg border-l-4 border-blue-500">
                        <span class="w-1/2 text-gray-700 font-semibold">Tên ứng dụng:</span>
                        <span class="w-1/2 text-pink-500 font-mono"><?= APP_NAME ?></span>
                    </li>
                    <li class="flex items-center p-4 bg-white rounded-lg border-l-4 border-blue-500 shadow-sm">
                        <span class="w-1/2 text-gray-700 font-semibold">Phiên bản mô hình:</span>
                        <span class="w-1/2 text-pink-500 font-mono"><?= AI_MODEL_VERSION ?></span>
                    </li>
                    <li class="flex items-center p-4 bg-gray-50 rounded-lg border-l-4 border-blue-500">
                        <span class="w-1/2 text-gray-700 font-semibold">Giới hạn Tokens:</span>
                        <span class="w-1/2 text-pink-500 font-mono"><?= MAX_TOKENS ?></span>
                    </li>
                    <li class="flex items-center p-4 bg-white rounded-lg border-l-4 border-blue-500 shadow-sm">
                        <span class="w-1/2 text-gray-700 font-semibold">Trạng thái Premium:</span>
                        <span class="w-1/2 text-pink-500 font-mono"><?= IS_PREMIUM_ENABLED ? 'true' : 'false' ?></span>
                    </li>
                    <li class="flex items-center p-4 bg-gray-50 rounded-lg border-l-4 border-blue-500">
                        <span class="w-1/2 text-gray-700 font-semibold">Số PI (Độ chính xác AI):</span>
                        <span class="w-1/2 text-pink-500 font-mono"><?= AI_PI ?></span>
                    </li>
                </ul>
            </div>
        </section>
    </div>

</body>
</html>
