<div class="w-64 min-h-screen bg-slate-900 text-white p-6 sticky top-0">
    <h1 class="text-xl font-bold mb-10 text-blue-400">ADMIN</h1>
    <nav class="space-y-4">
        <?php
        // Mendapatkan nama file saat ini untuk menentukan menu yang aktif
        $current_page = basename($_SERVER['PHP_SELF']);
        ?>
        <a href="index.php" class="block p-3 <?= ($current_page == 'index.php') ? 'bg-blue-600' : 'hover:bg-blue-800' ?> rounded-xl transition">
            <i class="fa fa-home mr-3"></i> Dashboard
        </a>
        <a href="projects.php" class="block p-3 <?= ($current_page == 'projects.php') ? 'bg-blue-600' : 'hover:bg-blue-800' ?> rounded-xl transition">
            <i class="fa fa-tasks mr-3"></i> Projects
        </a>
        <a href="skills.php" class="block p-3 <?= ($current_page == 'skills.php') ? 'bg-blue-600' : 'hover:bg-blue-800' ?> rounded-xl transition">
            <i class="fa fa-code mr-3"></i> Skills
        </a>
        <a href="education.php" class="block p-3 <?= ($current_page == 'education.php') ? 'bg-blue-600' : 'hover:bg-blue-800' ?> rounded-xl transition">
            <i class="fa fa-graduation-cap mr-3"></i> Education
        </a>
        <a href="logout.php" class="block p-3 hover:bg-red-600 rounded-xl transition mt-10">
            <i class="fa fa-sign-out-alt mr-3"></i> Logout
        </a>
    </nav>
</div>