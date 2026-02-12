<?php 
include 'auth.php'; 
include '../includes/db.php';

// --- TAMBAH PENDIDIKAN ---
if (isset($_POST['add'])) {
    $school = mysqli_real_escape_string($conn, $_POST['school']);
    $major  = mysqli_real_escape_string($conn, $_POST['major']);
    $years  = mysqli_real_escape_string($conn, $_POST['years']);
    $desc   = mysqli_real_escape_string($conn, $_POST['desc']);
    
    mysqli_query($conn, "INSERT INTO education (school_name, major, years, description) VALUES ('$school', '$major', '$years', '$desc')");
    header("Location: education.php?status=added");
}

// --- HAPUS PENDIDIKAN ---
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM education WHERE id=$id");
    header("Location: education.php?status=deleted");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manage Education | ADMIN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 flex">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 p-10">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold tracking-tight text-slate-800">Manage Education</h2>
            <a href="../index.php" target="_blank" class="text-blue-600 hover:underline text-sm font-medium">Lihat Website <i class="fa fa-external-link-alt ml-1"></i></a>
        </div>
        
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 mb-10">
            <h3 class="text-lg font-bold mb-6 text-slate-700">Add New Education</h3>
            <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" name="school" placeholder="Nama Sekolah/Kampus" class="border p-3 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 transition" required>
                <input type="text" name="major" placeholder="Jurusan (e.g. Teknik Informatika)" class="border p-3 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 transition" required>
                <input type="text" name="years" placeholder="Tahun (e.g. 2022 - Present)" class="border p-3 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 transition" required>
                <input type="text" name="desc" placeholder="Keterangan Singkat (Optional)" class="border p-3 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 transition">
                <button type="submit" name="add" class="md:col-span-2 bg-blue-600 text-white p-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200">Add Education</button>
            </form>
        </div>

        <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-slate-200">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b">
                    <tr>
                        <th class="p-6 text-sm font-bold uppercase text-slate-600">School/University</th>
                        <th class="p-6 text-sm font-bold uppercase text-slate-600">Major & Years</th>
                        <th class="p-6 text-sm font-bold uppercase text-slate-600 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php 
                    $res = mysqli_query($conn, "SELECT * FROM education ORDER BY id DESC");
                    if(mysqli_num_rows($res) > 0):
                        while($row = mysqli_fetch_assoc($res)): 
                    ?>
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-6">
                            <h4 class="font-bold text-slate-800 text-lg"><?= $row['school_name']; ?></h4>
                            <p class="text-xs text-slate-500 italic"><?= $row['description']; ?></p>
                        </td>
                        <td class="p-6">
                            <p class="font-bold text-blue-600"><?= $row['major']; ?></p>
                            <p class="text-xs text-slate-400 font-medium"><?= $row['years']; ?></p>
                        </td>
                        <td class="p-6 text-center">
                            <a href="?delete=<?= $row['id']; ?>" class="text-red-500 hover:bg-red-50 p-3 rounded-xl transition inline-block" onclick="return confirm('Hapus data pendidikan ini?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    else:
                    ?>
                    <tr>
                        <td colspan="3" class="p-10 text-center text-slate-400 italic">Belum ada riwayat pendidikan.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>