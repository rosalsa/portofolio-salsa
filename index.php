<?php 
include 'includes/db.php'; 

// --- LOGIKA DUMMY DATA ---
$query = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
$db_projects = mysqli_fetch_all($query, MYSQLI_ASSOC);

$dummy_projects = [
    [
        'title' => 'FPS Survival - Python Ursina',
        'tech_stack' => 'Python, Ursina Engine',
        'description' => 'Membangun mekanik shooter dan sistem AI musuh menggunakan Python untuk performa ringan.',
        'image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=800'
    ],
    [
        'title' => 'Secure VPN Gateway',
        'tech_stack' => 'Network Security, OpenVPN',
        'description' => 'Konfigurasi jaringan aman untuk transmisi data terenkripsi pada infrastruktur skala menengah.',
        'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc51?q=80&w=800'
    ],
    [
        'title' => 'Custom Moodle Moove',
        'tech_stack' => 'PHP, CSS, LMS',
        'description' => 'Kustomisasi antarmuka Moodle untuk meningkatkan user experience pada platform edukasi digital.',
        'image' => 'https://images.unsplash.com/photo-1501504905252-473c47e087f8?q=80&w=800'
    ]
];

$display_projects = !empty($db_projects) ? $db_projects : $dummy_projects;
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rosalia Salsabila | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&display=swap');
        body { font-family: 'Space Grotesk', sans-serif; background-color: #050505; color: #fff; }
        .glass { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.08); }
        .skill-bar { height: 8px; border-radius: 4px; background: rgba(255,255,255,0.1); overflow: hidden; }
        .skill-progress { height: 100%; background: linear-gradient(90deg, #3b82f6, #8b5cf6); width: 0; }
        .hero-text { font-size: clamp(3rem, 10vw, 8rem); line-height: 0.9; }
        .timeline-line { width: 2px; background: linear-gradient(to bottom, #3b82f6, #8b5cf6); }
    </style>
</head>
<body class="overflow-x-hidden">

    <nav class="fixed w-full z-50 px-6 py-6">
        <div class="max-w-6xl mx-auto flex justify-between items-center glass py-4 px-8 rounded-full">
            <a href="#" class="text-2xl font-bold tracking-tighter">SALSA<span class="text-blue-500">.</span></a>
            <div class="hidden md:flex space-x-8 text-sm font-medium uppercase tracking-widest">
                <a href="#home" class="hover:text-blue-400 transition">Home</a>
                <a href="#about" class="hover:text-blue-400 transition">About</a>
                <a href="#education" class="hover:text-blue-400 transition">Education</a>
                <a href="#skills" class="hover:text-blue-400 transition">Skills</a>
                <a href="#projects" class="hover:text-blue-400 transition">Projects</a>
                <a href="#contact" class="hover:text-blue-400 transition">Contact</a>
            </div>
            <a href="admin/login.php" class="text-white/30 hover:text-white transition"><i class="fa fa-user-lock"></i></a>
        </div>
    </nav>

    <section id="home" class="min-h-screen flex items-center justify-center relative pt-20">
        <div class="absolute inset-0 z-0 opacity-20">
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-600 rounded-full blur-[150px]"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-indigo-600 rounded-full blur-[150px]"></div>
        </div>
        <div class="text-center z-10 px-6">
            <h1 class="hero-text font-bold mb-6 tracking-tighter" data-aos="fade-up">ROSALIA <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-500">SALSABILA BP.</span></h1>
            <p class="max-w-xl mx-auto text-slate-400 text-lg md:text-xl mb-10" data-aos="fade-up" data-aos-delay="200">
                Computer Science Student | Lab Assistant
            </p>
        </div>
    </section>

    <section id="about" class="py-32 max-w-6xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <h2 class="text-4xl font-bold mb-6 italic text-blue-500">Who am I?</h2>
                <p class="text-slate-400 text-lg leading-relaxed mb-6">
                    Halo, saya <strong>Rosalia Salsabila</strong>. Saya adalah seorang mahasiswa Ilmu Komputer semester 4 di Universitas Pakuan, Bogor. Sebagai seorang mahasiswa, saya sering membuat project sederhana baik itu untuk keperluan tugas ataupun pribadi. Di samping kegiatan kuliah, saya juga berkesempatan untuk menjadi seorang Asisten Praktikum di Laboratorium Komputer (LabKom Maroon).
                </p>
                </div>
            <div class="glass p-2 rounded-3xl" data-aos="zoom-in">
                <img src="assets/uploads/profile.jpg" alt="Rosalia Salsabila" class="rounded-2xl w-full grayscale hover:grayscale-0 transition duration-700 object-cover h-[500px]">
            </div>
        </div>
    </section>

    <section id="education" class="py-32 bg-white/5 relative">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-5xl font-bold uppercase tracking-tighter">My <span class="text-blue-500">Education</span></h2>
                <div class="h-1.5 w-20 bg-blue-600 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="relative">
                <div class="absolute left-0 md:left-1/2 transform md:-translate-x-1/2 h-full timeline-line opacity-20"></div>

                <?php 
                $edu_q = mysqli_query($conn, "SELECT * FROM education ORDER BY id DESC");
                $i = 0;
                while($e = mysqli_fetch_assoc($edu_q)): 
                    $is_even = ($i % 2 == 0);
                ?>
                <div class="relative z-10 mb-12 flex flex-col md:flex-row items-center w-full" data-aos="fade-up">
                    <div class="hidden md:block w-1/2 <?= $is_even ? 'pr-12 text-right' : 'order-3 pl-12'; ?>">
                        <span class="text-blue-500 font-bold text-lg"><?= $e['years']; ?></span>
                    </div>
                    <div class="w-10 h-10 bg-blue-600 rounded-full border-4 border-[#050505] z-20 <?= !$is_even ? 'order-2' : ''; ?>"></div>
                    <div class="w-full md:w-1/2 <?= $is_even ? 'md:pl-12 mt-4 md:mt-0' : 'order-1 md:pr-12 mt-4 md:mt-0 md:text-right'; ?>">
                        <div class="glass p-6 rounded-2xl">
                            <h3 class="text-xl font-bold text-white"><?= $e['school_name']; ?></h3>
                            <p class="text-blue-400 font-medium"><?= $e['major']; ?></p>
                            <p class="text-slate-400 text-sm mt-2 italic"><?= $e['description']; ?></p>
                            <span class="md:hidden text-blue-500 font-bold text-sm block mt-2"><?= $e['years']; ?></span>
                        </div>
                    </div>
                </div>
                <?php $i++; endwhile; ?>
            </div>
        </div>
    </section>

    <section id="skills" class="py-32">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center mb-20" data-aos="fade-up">
                <h2 class="text-5xl font-bold uppercase tracking-tighter">My <span class="text-blue-500">Skills</span></h2>
                <div class="h-1.5 w-20 bg-blue-600 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-16 gap-y-8" data-aos="fade-up">
                <?php
                $skills_q = mysqli_query($conn, "SELECT * FROM skills ORDER BY level DESC");
                if(mysqli_num_rows($skills_q) > 0):
                    while($s = mysqli_fetch_assoc($skills_q)):
                ?>
                <div class="glass p-6 rounded-2xl hover:border-blue-500/30 transition-all duration-300 group">
                    <div class="flex justify-between mb-3 items-center">
                        <span class="text-lg font-bold tracking-tight group-hover:text-blue-400 transition-colors"><?= $s['name']; ?></span>
                        <span class="text-blue-400 font-bold"><?= $s['level']; ?>%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" data-width="<?= $s['level']; ?>%"></div>
                    </div>
                </div>
                <?php 
                    endwhile; 
                else:
                    echo "<p class='col-span-2 text-center text-slate-500 italic'>Belum ada data skill di database.</p>";
                endif;
                ?>
            </div>
        </div>
    </section>

    <section id="projects" class="py-32 max-w-6xl mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-center mb-16 gap-4">
            <h2 class="text-4xl font-bold tracking-tighter">MY PROJECTS</h2>
            <div class="h-px bg-white/20 flex-1 w-full mx-4"></div>
        </div>
        <div class="grid md:grid-cols-2 gap-10">
            <?php foreach($display_projects as $row): ?>
            <div class="group relative glass rounded-3xl overflow-hidden transition-transform duration-500 hover:-translate-y-2" data-aos="fade-up">
                <?php 
                    $img_path = (filter_var($row['image'], FILTER_VALIDATE_URL)) ? $row['image'] : 'assets/uploads/'.$row['image'];
                ?>
                
                <a href="<?= (!empty($row['link'])) ? $row['link'] : '#' ?>" target="<?= (!empty($row['link'])) ? '_blank' : '_self' ?>">
                    <img src="<?= $img_path ?>" class="w-full h-80 object-cover opacity-60 group-hover:opacity-100 transition duration-700">
                </a>

                <div class="absolute inset-0 p-8 flex flex-col justify-end bg-gradient-to-t from-black via-black/40 to-transparent pointer-events-none">
                    <span class="text-blue-400 text-xs font-bold mb-2 uppercase tracking-widest"><?= $row['tech_stack'] ?></span>
                    
                    <h3 class="text-2xl font-bold mb-2">
                        <?php if(!empty($row['link'])): ?>
                            <a href="<?= $row['link'] ?>" target="_blank" class="hover:text-blue-400 transition-colors pointer-events-auto">
                                <?= $row['title'] ?>
                            </a>
                        <?php else: ?>
                            <?= $row['title'] ?>
                        <?php endif; ?>
                    </h3>
                    
                    <p class="text-slate-400 text-sm mb-4"><?= $row['description'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="contact" class="py-32 max-w-5xl mx-auto px-6 text-center">
        <div class="glass p-12 rounded-[3rem] border border-white/10 relative overflow-hidden" data-aos="flip-up">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-600/20 rounded-full blur-3xl"></div>
            
            <h2 class="text-5xl font-bold mb-6 tracking-tighter">LET'S <span class="text-blue-500">CONNECT.</span></h2>
            <p class="text-slate-400 mb-12 text-lg max-w-xl mx-auto">
                Tertarik diskusi? atau kolaborasi IT lainnya? Gassken!
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <a href="mailto:rsalsabila1585@gmail.com" class="glass p-6 rounded-2xl hover:bg-white/5 transition group border border-white/5 hover:border-blue-500/50">
                    <i class="fa fa-envelope text-3xl text-blue-500 mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-bold">Email</h4>
                    <p class="text-[10px] text-slate-500 mt-1 break-words">rsalsabila1585@gmail.com</p>
                </a>
                
                <a href="https://github.com/rosalsa" target="_blank" class="glass p-6 rounded-2xl hover:bg-white/5 transition group border border-white/5 hover:border-blue-500/50">
                    <i class="fab fa-github text-3xl text-white mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-bold">GitHub</h4>
                    <p class="text-xs text-slate-500 mt-1">Check My Code</p>
                </a>

                <a href="https://linkedin.com/in/rosalia-salsabila" target="_blank" class="glass p-6 rounded-2xl hover:bg-white/5 transition group border border-white/5 hover:border-blue-500/50">
                    <i class="fab fa-linkedin text-3xl text-blue-400 mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-bold">LinkedIn</h4>
                    <p class="text-xs text-slate-500 mt-1">Professional Profile</p>
                </a>
            </div>

            <a href="https://instagram.com/rosaliasalsabila_" target="_blank" class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition font-medium">
                <i class="fab fa-instagram"></i> Follow on Instagram
            </a>
        </div>
    </section>

    <footer class="py-12 text-center text-slate-600 border-t border-white/5">
        <p>&copy; 2026 ROSALIA SALSABILA. Built with Love and Logic.</p>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
        
        gsap.utils.toArray(".skill-progress").forEach(bar => {
            gsap.to(bar, {
                width: bar.getAttribute('data-width'),
                duration: 2,
                scrollTrigger: { trigger: bar, start: "top 90%" }
            });
        });
    </script>
</body>
</html>