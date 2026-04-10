<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

require_once 'Database.php';
require_once 'User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$message = '';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user->id = $_SESSION['user_id'];
    $user->full_name = $_POST['full_name'];

    if($user->updateProfile($_FILES['photo'])){
        $_SESSION['full_name'] = $user->full_name;
        if(!empty($user->profile_picture)){
            $_SESSION['profile_picture'] = $user->profile_picture;
        }
        $message = "Profil dan foto berhasil diperbarui!";
    } else {
        $message = "Gagal memperbarui profil.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - parktrack</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { theme: { extend: { colors: { app: '#0B0E17', container: '#151A2D', input: '#121624', primary: '#00E0FF' } } } }
    </script>
    <style>body { background-color: #0B0E17; color: white; font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="flex justify-center items-center min-h-screen p-5">
    <div class="w-full max-w-[500px] bg-container rounded-3xl p-10 border border-white/10 text-center">
        <h2 class="text-2xl font-bold mb-6 text-primary">Edit Profil</h2>
        
        <?php if($message != ''): ?>
            <div class="bg-green-500/20 border border-green-500 text-green-400 p-3 rounded-xl mb-5 text-sm">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="profile.php" enctype="multipart/form-data">
            <div class="mb-5 text-left">
                <label class="block mb-2 text-sm text-slate-400">Nama Lengkap</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($_SESSION['full_name']); ?>" required class="w-full p-3.5 bg-input border border-white/10 rounded-xl text-white outline-none focus:border-primary transition-all">
            </div>
            
            <div class="mb-8 text-left">
                <label class="block mb-2 text-sm text-slate-400">Foto Profil (Opsional)</label>
                <input type="file" name="photo" accept="image/*" class="w-full p-3.5 bg-input border border-white/10 rounded-xl text-white outline-none focus:border-primary transition-all file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-black hover:file:bg-cyan-300">
            </div>

            <button type="submit" class="w-full py-3.5 px-6 rounded-xl font-semibold bg-primary text-black shadow-[0_4px_20px_rgba(0,224,255,0.4)] hover:brightness-110 transition-all mb-4">SIMPAN PERUBAHAN</button>
            <a href="dashboard.php" class="text-sm text-slate-400 hover:text-white">Kembali ke Dashboard</a>
        </form>
    </div>
</body>
</html>