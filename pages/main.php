<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kas Kelas</title>
    <!-- Tailwind CDN --> 
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <!-- Animated CSS CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>  
    
    <!-- Google Font CDN -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- Icon -->
    <link rel="icon" href="/cash-application/assets/favicon-brand.png">
</head>
<body class="bg-[#F9FAFB] font-[poppins] min-h-screen lg:flex">
    <!-- Main Sidebar -->
    <?php include __DIR__ . '/../components/main-sidebar.php'; ?>

    <!-- Main Content -->
    <main class="w-full overflow-y-auto lg:flex-1">
        <!-- Main Content Header Start --> 
        <?php include __DIR__ . '/../components/main-header.php'; ?>
        <!-- Main Content Header End --> 
                                        
        <!-- Main Content Body Start -->
        <div id="mainContent" class="p-5.5  overflow-y-auto">
        </div>
        <!-- Main Content Body End -->
    </main>

    <!-- Chart JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Sweet Alert CDN --> 
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- JavaScript Internal -->
    <script src="/cash-application/js/app.js" type="module"></script>
</body>
</html>