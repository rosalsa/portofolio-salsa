<?php 
include 'auth.php'; 
include '../includes/db.php';

// --- LOGIKA TAMBAH SKILL ---
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $level = (int)$_POST['level'];
    
    // Kita set default kategori 'General' karena struktur database awal membutuhkannya
    mysqli_query($conn, "INSERT INTO skills (name, level, category) VALUES ('$name', $level, 'General')");
    header("Location: skills.php?status=added");
}

// --- LOGIKA HAPUS SKILL ---
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM skills WHERE id=$id");
    header("Location: skills.php?status=deleted");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manage Skills | ADMIN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 flex">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 p-10">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold tracking-tight text-slate-800">Manage Skills</h2>
            <a href="../index.php" target="_blank" class="text-blue-600 hover:underline text-sm font-medium">Lihat Website <i class="fa fa-external-link-alt ml-1"></i></a>
        </div>
        
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 mb-10">
            <form action="" method="POST" class="flex gap-4">
                <input type="text" name="name" placeholder="Skill Name (e.g. PHP)" class="flex-1 border p-3 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 transition" required>
                <input type="number" name="level" placeholder="Level % (0-100)" class="w-48 border p-3 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 transition" required min="0" max="100">
                <button type="submit" name="add" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200">Add Skill</button>
            </form>
        </div>

        <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-slate-200">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b">
                    <tr>
                        <th class="p-6 text-sm font-bold uppercase text-slate-600">Skill Name</th>
                        <th class="p-6 text-sm font-bold uppercase text-slate-600 text-center">Level</th>
                        <th class="p-6 text-sm font-bold uppercase text-slate-600 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php 
                    $res = mysqli_query($conn, "SELECT * FROM skills ORDER BY level DESC");
                    if(mysqli_num_rows($res) > 0):
                        while($row = mysqli_fetch_assoc($res)): 
                    ?>
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-6 font-bold text-slate-800"><?= $row['name']; ?></td>
                        <td class="p-6 text-center font-semibold text-blue-600"><?= $row['level']; ?>%</td>
                        <td class="p-6 text-center">
                            <a href="?delete=<?= $row['id']; ?>" class="text-red-500 hover:bg-red-50 p-3 rounded-xl transition inline-block" onclick="return confirm('Hapus skill ini?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    else:
                    ?>
                    <tr>
                        <td colspan="3" class="p-10 text-center text-slate-400 italic">Belum ada data skill.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>