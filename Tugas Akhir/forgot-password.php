<?php
session_start();
require_once 'Database.php';
require_once 'User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$message = '';
$message_type = '';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user->email = $_POST['email'];
    
    $check_query = "SELECT id FROM users WHERE email = :email LIMIT 0,1";
    $stmt = $db->prepare($check_query);
    $stmt->bindParam(":email", $user->email);
    $stmt->execute();
    
    if($stmt->rowCount() > 0) {
        $new_password = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);
        
        if($user->resetPassword($new_password)){
            $message = "Berhasil! Password baru Anda adalah: <strong>" . $new_password . "</strong>. Silakan copy dan login menggunakan password tersebut.";
            $message_type = "success";
        } else {
            $message = "Terjadi kesalahan saat mereset password.";
            $message_type = "danger";
        }
    } else {
        $message = "Email tidak ditemukan di sistem kami.";
        $message_type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - parktrack</title>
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
        <h3 class="mb-2.5 text-xl font-semibold">Reset Password</h3>
        <p class="text-slate-400 mb-8 text-sm">Masukan email yang terdaftar. Kami akan membuatkan password baru untuk Anda.</p>
        
        <?php if($message != ''): ?>
            <div class="bg-<?php echo ($message_type == 'success') ? 'green-500' : $message_type; ?>/20 border border-<?php echo ($message_type == 'success') ? 'green-500' : $message_type; ?> text-<?php echo ($message_type == 'success') ? 'green-400' : $message_type; ?> p-4 rounded-xl mb-6 text-sm text-left">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="forgot-password.php">
            <div class="mb-6 text-left">
                <label class="block mb-2 text-sm text-slate-400"><i class="fa-solid fa-envelope"></i> Email Address</label>
                <input type="email" name="email" required class="w-full p-3.5 bg-input border border-white/10 rounded-xl text-white outline-none focus:border-primary focus:shadow-[0_0_10px_rgba(0,224,255,0.2)] transition-all" placeholder="user@example.com">
            </div>
            
            <button type="submit" class="w-full py-3.5 px-6 rounded-xl font-semibold bg-primary-gradient text-white shadow-[0_4px_20px_rgba(0,224,255,0.4)] hover:brightness-110 hover:-translate-y-0.5 transition-all">GENERATE PASSWORD BARU</button>
            
            <p class="text-slate-400 mt-6">
                Kembali ke <a href="login.php" class="text-primary font-semibold hover:text-accent transition-colors">Halaman Login</a>
            </p>
        </form>
    </div>
</body>
</html>