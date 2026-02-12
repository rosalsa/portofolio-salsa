<?php 
include 'auth.php'; 
include '../includes/db.php';

// Ambil jumlah project
$q_proj = mysqli_query($conn, "SELECT COUNT(*) as total FROM projects");
$count_proj = mysqli_fetch_assoc($q_proj)['total'];

// Ambil jumlah skill
$q_skill = mysqli_query($conn, "SELECT COUNT(*) as total FROM skills");
$count_skill = mysqli_fetch_assoc($q_skill)['total'];

// Ambil jumlah pendidikan
$q_edu = mysqli_query($conn, "SELECT COUNT(*) as total FROM education");
$count_edu = mysqli_fetch_assoc($q_edu)['total'];

// --- LOGIKA GANTI PASSWORD ---
if (isset($_POST['change_password'])) {
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    $username = $_SESSION['user'];

    if ($new_pass === $confirm_pass) {
        $hashed_password = password_hash($new_pass, PASSWORD_DEFAULT);
        $update = mysqli_query($conn, "UPDATE users SET password = '$hashed_password' WHERE username = '$username'");
        
        if ($update) {
            $success = "Password berhasil diperbarui!";
        } else {
            $error = "Gagal memperbarui database.";
        }
    } else {
        $error = "Konfirmasi password tidak cocok!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Salsa Dirga</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 flex">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 p-10">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold tracking-tight text-slate-800">Welcome back, <?= $_SESSION['user']; ?>!</h2>
            <a href="../index.php" target="_blank" class="flex items-center gap-2 bg-white border border-slate-200 px-5 py-2.5 rounded-xl text-blue-600 font-bold hover:bg-blue-50 transition shadow-sm">
                <i class="fa fa-external-link-alt"></i> View Website
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xl"><i class="fa fa-briefcase"></i></div>
                    <div>
                        <p class="text-slate-500 text-sm font-medium uppercase tracking-wider">Total Projects</p>
                        <h3 class="text-4xl font-bold"><?= $count_proj; ?></h3>
                    </div>
                </div>
            </div>
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center text-xl"><i class="fa fa-laptop-code"></i></div>
                    <div>
                        <p class="text-slate-500 text-sm font-medium uppercase tracking-wider">Skills Tracked</p>
                        <h3 class="text-4xl font-bold"><?= $count_skill; ?></h3>
                    </div>
                </div>
            </div>
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center text-xl"><i class="fa fa-graduation-cap"></i></div>
                    <div>
                        <p class="text-slate-500 text-sm font-medium uppercase tracking-wider">Education</p>
                        <h3 class="text-4xl font-bold"><?= $count_edu; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-md bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
            <h3 class="text-xl font-bold mb-6 text-slate-800"><i class="fa fa-key mr-2 text-blue-500"></i> Change Password</h3>
            
            <?php if(isset($success)): ?>
                <div class="bg-green-100 text-green-700 p-3 rounded-xl mb-4 text-sm font-medium">
                    <?= $success; ?>
                </div>
            <?php endif; ?>

            <?php if(isset($error)): ?>
                <div class="bg-red-100 text-red-700 p-3 rounded-xl mb-4 text-sm font-medium">
                    <?= $error; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">New Password</label>
                    <input type="password" name="new_password" class="w-full border border-slate-200 p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="w-full border border-slate-200 p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition" required>
                </div>
                <button type="submit" name="change_password" class="w-full bg-slate-900 text-white p-3 rounded-xl font-bold hover:bg-blue-600 transition shadow-lg shadow-slate-200">
                    Update Password
                </button>
            </form>
        </div>
    </main>
</body>
</html>