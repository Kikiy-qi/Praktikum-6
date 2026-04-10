<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - parktrack</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Poppins', 'sans-serif'] }, colors: { app: '#0B0E17', container: '#151A2D', card: '#1C233D', input: '#121624', primary: '#00E0FF', accent: '#007BFF', danger: '#FF3B3B' }, backgroundImage: { 'primary-gradient': 'linear-gradient(135deg, #00E0FF, #007BFF)', 'purple-gradient': 'linear-gradient(135deg, #7F5EFF, #C158FF)' }, boxShadow: { 'glow': '0 0 50px rgba(0, 224, 255, 0.15)', 'card': '0 4px 20px rgba(0, 0, 0, 0.2)' } } }
        }
    </script>
    <style>body { background-color: #0B0E17; color: white; background-image: radial-gradient(circle at top center, #1a2138 0%, #0B0E17 70%); }</style>
</head>
<body class="flex justify-center items-center min-h-screen p-5">
    <div class="w-full max-w-[1200px] bg-container rounded-3xl shadow-glow p-8 min-h-[800px] flex flex-col relative border border-white/10">
        <nav class="flex flex-col lg:flex-row justify-between items-center mb-10 pb-5 border-b border-white/10 gap-5 lg:gap-0">
            <div class="text-3xl font-bold text-transparent bg-clip-text bg-primary-gradient"><i class="fa-solid fa-car-tunnel"></i> parktrack</div>
            <div class="flex flex-wrap justify-center bg-app p-1.5 rounded-full border border-white/10">
                <a href="dashboard.php" class="flex items-center gap-2 px-6 py-2.5 rounded-full text-sm font-medium transition-all bg-primary-gradient text-white shadow-[0_4px_15px_rgba(0,224,255,0.3)]"><i class="fa-solid fa-grid-2"></i> Dashboard</a>
                <a href="info.php" class="flex items-center gap-2 px-6 py-2.5 rounded-full text-sm font-medium text-slate-400 hover:text-white hover:bg-white/5 transition-all"><i class="fa-solid fa-circle-info"></i> Info</a>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <div class="font-semibold"><?php echo htmlspecialchars($_SESSION['full_name']); ?></div>
                    <div class="text-slate-400 text-xs">User Level</div>
                </div>
                
                <a href="profile.php" class="relative group">
                    <img src="uploads/<?php echo isset($_SESSION['profile_picture']) ? htmlspecialchars($_SESSION['profile_picture']) : 'default.png'; ?>" 
                         alt="Profile" 
                         class="w-11 h-11 rounded-full object-cover border-2 border-primary shadow-[0_0_15px_rgba(0,224,255,0.3)] group-hover:scale-110 transition-transform cursor-pointer">
                    <div class="absolute -bottom-1 -right-1 bg-primary text-black text-[10px] px-1 rounded-full opacity-0 group-hover:opacity-100 transition-opacity">Edit</div>
                </a>

                <a href="logout.php">
                    <i class="fa-solid fa-right-from-bracket text-danger text-lg p-2.5 cursor-pointer hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </nav>

        <main>
            <h2 class="text-2xl font-semibold mb-6">System Overview</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-card rounded-2xl p-6 border border-white/10 shadow-card hover:scale-[1.02] transition-transform">
                    <div class="text-slate-400"><i class="fa-solid fa-square-parking text-primary"></i> SLOT TERSEDIA</div>
                    <div class="text-4xl font-bold mt-2.5">210</div>
                </div>
                <div class="bg-card rounded-2xl p-6 border border-white/10 shadow-card hover:scale-[1.02] transition-transform">
                    <div class="text-slate-400"><i class="fa-solid fa-users text-primary"></i> USER AKTIF</div>
                    <div class="text-4xl font-bold mt-2.5">321</div>
                </div>
                <div class="bg-card rounded-2xl p-6 border border-white/10 shadow-card hover:scale-[1.02] transition-transform">
                    <div class="text-slate-400"><i class="fa-solid fa-car text-primary"></i> MOBIL TERPARKIR</div>
                    <div class="text-4xl font-bold mt-2.5">135</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-card rounded-2xl p-6 border border-white/10 shadow-card">
                    <div class="text-slate-400">Wallet Balance</div>
                    <div class="text-5xl font-bold bg-primary-gradient text-transparent bg-clip-text mt-2">Rp 53.000</div>
                </div>
                <div class="bg-card rounded-2xl p-6 border border-white/10 shadow-card flex flex-col justify-center items-center text-center">
                    <h3 class="font-semibold text-xl">Quick Reservation</h3>
                    <div class="w-14 h-14 bg-primary-gradient rounded-full flex items-center justify-center text-2xl my-5 cursor-pointer shadow-[0_0_20px_rgba(0,224,255,0.5)] hover:scale-110 transition-transform" onclick="window.location.href='reservasi.php'">
                        <i class="fa-solid fa-arrow-right text-white"></i>
                    </div>
                    <p class="text-slate-400">Book your best spot now</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>