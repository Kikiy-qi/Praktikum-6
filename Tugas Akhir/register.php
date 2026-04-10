<?php
require_once 'Database.php';
require_once 'User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$message = '';
$message_type = '';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if($_POST['password'] !== $_POST['confirm_password']){
        $message = "Password tidak cocok!";
        $message_type = "danger";
    } else {
        $user->full_name = $_POST['full_name'];
        $user->email = $_POST['email'];
        $user->password = $_POST['password'];

        if($user->register()){
            $message = "Akun berhasil dibuat! Silakan login.";
            echo "<script>alert('$message'); window.location.href='login.php';</script>";
        } else {
            $message = "Gagal mendaftarkan akun. Email sudah terdaftar.";
            $message_type = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - parktrack</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Poppins', 'sans-serif'] }, colors: { app: '#0B0E17', container: '#151A2D', card: '#1C233D', input: '#121624', primary: '#00E0FF', accent: '#007BFF', danger: '#FF3B3B', success: '#00E676' }, backgroundImage: { 'primary-gradient': 'linear-gradient(135deg, #00E0FF, #007BFF)' }, boxShadow: { 'glow': '0 0 50px rgba(0, 224, 255, 0.15)' } } } }
    </script>
    <style>body { background-color: #0B0E17; color: white; background-image: radial-gradient(circle at top center, #1a2138 0%, #0B0E17 70%); }</style>
</head>
<body class="flex justify-center items-center min-h-screen p-5">
    <div class="w-full max-w-[450px] bg-container rounded-3xl p-10 border border-white/10 shadow-glow text-center">
        <div class="text-4xl font-bold text-transparent bg-clip-text bg-primary-gradient mb-2.5">parktrack</div>
        <p class="text-slate-400 mb-8">Create new account for better parking.</p>
        
        <?php if($message != ''): ?>
            <div class="bg-<?php echo $message_type; ?>/20 border border-<?php echo $message_type; ?> text-<?php echo $message_type; ?> p-3 rounded-xl mb-5 text-sm">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="mb-5 text-left">
                <label class="block mb-2 text-sm text-slate-400">Full Name</label>
                <input type="text" name="full_name" required class="w-full p-3.5 bg-input border border-white/10 rounded-xl text-white outline-none focus:border-primary focus:shadow-[0_0_10px_rgba(0,224,255,0.2)] transition-all" placeholder="User Name">
            </div>
            <div class="mb-5 text-left">
                <label class="block mb-2 text-sm text-slate-400">Email Address</label>
                <input type="email" name="email" required class="w-full p-3.5 bg-input border border-white/10 rounded-xl text-white outline-none focus:border-primary focus:shadow-[0_0_10px_rgba(0,224,255,0.2)] transition-all" placeholder="user@example.com">
            </div>
            <div class="mb-5 text-left">
                <label class="block mb-2 text-sm text-slate-400">Password</label>
                <input type="password" name="password" required class="w-full p-3.5 bg-input border border-white/10 rounded-xl text-white outline-none focus:border-primary focus:shadow-[0_0_10px_rgba(0,224,255,0.2)] transition-all" placeholder="Create password">
            </div>
            <div class="mb-5 text-left">
                <label class="block mb-2 text-sm text-slate-400">Confirm Password</label>
                <input type="password" name="confirm_password" required class="w-full p-3.5 bg-input border border-white/10 rounded-xl text-white outline-none focus:border-primary focus:shadow-[0_0_10px_rgba(0,224,255,0.2)] transition-all" placeholder="Confirm password">
            </div>
            
            <button type="submit" class="w-full py-3.5 px-6 rounded-xl font-semibold bg-primary-gradient text-white shadow-[0_4px_20px_rgba(0,224,255,0.4)] hover:brightness-110 hover:-translate-y-0.5 transition-all">CREATE ACCOUNT</button>
            
            <p class="text-slate-400 mt-5">
                Already have an account? <a href="login.php" class="text-primary font-semibold hover:text-accent transition-colors">Login</a>
            </p>
        </form>
    </div>
</body>
</html>