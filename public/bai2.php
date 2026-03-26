<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EXE 2 - AI Model Training Log</title>
    <!-- Sử dụng Tailwind CSS qua CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #0d1117; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #30363d; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #8b949e; }
    </style>
</head>
<body class="bg-slate-100 font-sans text-gray-800 antialiased p-4 md:p-8 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-4xl space-y-6">
        <header class="text-center mb-6">
            <h1 class="text-3xl font-extrabold text-blue-700 tracking-tight">Bài 2: Vòng lặp For & Match</h1>
        </header>

        <section class="bg-[#0d1117] rounded-2xl shadow-2xl overflow-hidden border border-gray-800">
            <div class="p-5 border-b border-gray-800 bg-[#161b22] flex items-center">
                <div class="flex space-x-2 mr-4">
                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                </div>
                <h2 class="text-xl font-bold text-orange-500 tracking-wide font-mono">
                    >_ AI Model Training Log (30 Epochs)
                </h2>
            </div>
            
            <div class="p-6 font-mono text-sm leading-relaxed h-[500px] overflow-y-auto custom-scrollbar">
                <?php
                for ($i = 1; $i <= 30; $i++) {
                    // Căn lề số Epoch cho thẳng hàng (1-9 thêm khoảng trắng)
                    $epochStr = str_pad($i, 2, " ", STR_PAD_LEFT);

                    $logMessage = match(true) {
                        $i % 5 === 0 => "<span class='text-green-500 border border-dashed border-green-600 px-2 py-0.5 rounded'>[SUCCESS] Checkpoint Saved - Model weights backed up.</span>",
                        $i % 2 === 0 => "<span class='text-gray-400'>[WAITING] Validation in progress...</span>",
                        default      => "<span class='text-blue-400 font-bold'>[ACTIVE] Processing data batch... <span class='font-normal text-blue-300'>(Optimizing weights)</span></span>"
                    };

                    echo "<div class='mb-2 hover:bg-white/5 p-1.5 rounded transition-colors'>
                    <span class='text-gray-300 mr-4'>Epoch {$epochStr}:</span> {$logMessage}</div>";
                }
                ?>
            </div>
        </section>
    </div>

</body>
</html>
