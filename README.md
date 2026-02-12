# Personal Portfolio CMS - Rosalia Salsabila

Sebuah platform portofolio pribadi dinamis yang dibangun dengan **PHP Native** dan **MySQL**. Proyek ini dilengkapi dengan dashboard Admin (CMS) untuk mengelola konten secara *real-time* tanpa harus menyentuh kode program.



## Tech Stack

* **Frontend:** HTML5, Tailwind CSS, GSAP (Animations), AOS (Scroll Effects).
* **Backend:** PHP Native (Procedural).
* **Database:** MySQL.
* **Tools:** FontAwesome, Google Fonts (Space Grotesk).

## Fitur Utama

* **Dynamic Portfolio:** Semua data project, skill, dan pendidikan ditarik langsung dari database.
* **Admin Dashboard:** Panel khusus untuk manajemen konten (Create, Read, Update, Delete).
* **Secure Authentication:** Sistem login admin dengan enkripsi password menggunakan `password_hash()`.
* **Skill Tracking:** Bar keahlian interaktif dengan persentase yang bisa diatur.
* **Education Timeline:** Visualisasi riwayat pendidikan yang rapi dan responsif.
* **Project Management:** Unggah project lengkap dengan gambar, deskripsi, dan link eksternal.

## Struktur Folder

```text
├── admin/            # Panel kendali admin (CMS)
├── assets/           # File statis (CSS, JS, Uploads, Img)
├── includes/         # Konfigurasi database dan komponen reusable
├── .gitignore        # Mengamankan file sensitif agar tidak terupload ke GitHub
└── index.php         # Halaman utama portofolio