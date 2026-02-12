<?php 
include 'auth.php'; 
include '../includes/db.php';

// --- LOGIKA TAMBAH PROJECT ---
if (isset($_POST['add'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $tech  = mysqli_real_escape_string($conn, $_POST['tech']);
    $desc  = mysqli_real_escape_string($conn, $_POST['desc']);
    $link  = mysqli_real_escape_string($conn, $_POST['link']); // Ambil link
    
    // Upload Gambar
    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];
    $path  = "../assets/uploads/" . $image;

    if (move_uploaded_file($tmp, $path)) {
        // Tambahkan variabel $link ke query
        mysqli_query($conn, "INSERT INTO projects (title, tech_stack, description, link, image) VALUES ('$title', '$tech', '$desc', '$link', '$image')");
        header("Location: projects.php?status=success");
    }
}

// --- LOGIKA HAPUS PROJECT ---
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    $res = mysqli_query($conn, "SELECT image FROM projects WHERE id=$id");
    $data = mysqli_fetch_assoc($res);
    if ($data && !empty($data['image'])) {
        unlink("../assets/uploads/" . $data['image']); // Hapus file fisiknya
    }
    
    mysqli_query($conn, "DELETE FROM projects WHERE id=$id");
    header("Location: projects.php?status=deleted");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manage Projects | ADMIN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 flex">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 p-10">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold tracking-tight text-slate-800">Manage Projects</h2>
            <a href="../index.php" target="_blank" class="text-blue-600 hover:underline text-sm font-medium">Lihat Website <i class="fa fa-external-link-alt ml-1"></i></a>
        </div>
        
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 mb-10">
            <h3 class="text-lg font-bold mb-6 text-slate-700">Add New Project</h3>
            <form action="" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block mb-2 text-sm font-medium text-slate-600">Project Title</label>
                    <input type="text" name="title" placeholder="e.g. FPS Game Python" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-slate-600">Tech Stack</label>
                    <input type="text" name="tech" placeholder="e.g. Python, Ursina" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="md:col-span-2">
                    <label class="block mb-2 text-sm font-medium text-slate-600">Project Link (Optional)</label>
                    <input type="url" name="link" placeholder="https://github.com/username/repo" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block mb-2 text-sm font-medium text-slate-600">Description</label>
                    <textarea name="desc" placeholder="Tell about your project..." class="w-full border p-3 rounded-xl h-32 outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block mb-2 text-sm font-medium text-slate-600">Project Thumbnail</label>
                    <input type="file" name="image" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                </div>
                <button type="submit" name="add" class="md:col-span-2 bg-blue-600 text-white p-4 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200">Publish Project</button>
            </form>
        </div>

        <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-slate-200">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b">
                    <tr>
                        <th class="p-6 text-sm font-bold uppercase text-slate-600">Preview</th>
                        <th class="p-6 text-sm font-bold uppercase text-slate-600">Project Details</th>
                        <th class="p-6 text-sm font-bold uppercase text-slate-600 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php 
                    $res = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
                    if(mysqli_num_rows($res) > 0):
                        while($row = mysqli_fetch_assoc($res)): 
                    ?>
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-6 w-48">
                            <img src="../assets/uploads/<?= $row['image']; ?>" class="w-32 h-20 object-cover rounded-2xl shadow-sm border border-slate-100">
                        </td>
                        <td class="p-6">
                            <h4 class="font-bold text-slate-800 text-lg">
                                <?php if(!empty($row['link'])): ?>
                                    <a href="<?= $row['link']; ?>" target="_blank" class="hover:text-blue-600 transition">
                                        <?= $row['title']; ?> <i class="fa fa-external-link-alt text-xs ml-1 opacity-50"></i>
                                    </a>
                                <?php else: ?>
                                    <?= $row['title']; ?>
                                <?php endif; ?>
                            </h4>
                            <p class="text-blue-600 text-xs font-bold uppercase mb-2"><?= $row['tech_stack']; ?></p>
                            <p class="text-slate-500 text-sm line-clamp-2"><?= $row['description']; ?></p>
                        </td>
                        <td class="p-6 text-center">
                            <a href="?delete=<?= $row['id']; ?>" 
                               class="text-red-500 hover:bg-red-50 p-3 rounded-xl transition inline-block"
                               onclick="return confirm('Hapus project ini secara permanen?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    else:
                    ?>
                    <tr>
                        <td colspan="3" class="p-10 text-center text-slate-400 italic font-medium">
                            Belum ada project. Mulai tambah project pertama lu di atas!
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>