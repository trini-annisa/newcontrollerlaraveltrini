ANALISIS PENJELASAN :

1.Method index() - Halaman Home
Fungsi: Menampilkan halaman utama portfolio
Data yang dikirim:

Informasi Personal: Nama, profesi, tagline, deskripsi
Stats: Experience (3+), Education, Certification
Skills: 3 kategori (Web Development, Data Analysis, Graphic Designer)
Projects: 2 proyek utama dengan teknologi yang digunakan

Return: view('index', $data) - Mengirim semua data ke file index.blade.php
Keunggulan:
- Data terstruktur dengan baik dalam array
- Mudah diupdate tanpa edit HTML
- Proficiency percentage untuk tracking skill level

2. Method about() - Halaman About
Fungsi: Menampilkan informasi detail tentang diri sendiri
Data yang dikirim:

Deskripsi Paragraf: 3 paragraf tentang latar belakang
Info Personal: Name, Email, Location, Experience
Keahlian: 3 domain utama (Web Dev, Data Analysis, UI/UX)
Skills List: 8 skill dengan emoji, persentase, level, dan warna
Values: 4 prinsip kerja (Innovation, Quality, Collaboration, Learning)

Fitur Unik:
Menggunakan emoji untuk visual appeal
Progress percentage untuk setiap skill
Color coding untuk setiap teknologi
Level kategorisasi (Advanced, Expert)


3.Method education() - Halaman Pendidikan
Fungsi: Menampilkan riwayat pendidikan formal dan non-formal

Data yang dikirim:
Timeline Pendidikan: 2 pendidikan formal (Universitas & SMA)

Achievements list
Coursework
Skills developed
Tags dengan color coding


Kursus & Training: 6 pembelajaran tambahan dengan emoji
Statistics: GPA, Programming Languages, Projects, Competitions

Fitur Menarik:
Gradient colors untuk setiap card
Badge system untuk status
Comprehensive achievement tracking
Visual tags dengan warna berbeda


4. Method experience() - Halaman Pengalaman
Fungsi: Menampilkan riwayat pekerjaan dan pengalaman profesional
Data yang dikirim:

3 Pengalaman Kerja:
Software Engineering (GitHub, 2023-Present)
Video Editor (Dinas LH Sulsel, 2021-2023)
Public Relations Staff (Paskibra, 2020-2021)


Kompetensi: 8 skill utama dengan emoji
Statistics: Years, Projects, Lines of Code, Client Satisfaction

Detail Per Pengalaman:
Posisi, perusahaan, lokasi, periode
Gradient colors untuk visual identity
Tanggung jawab (array of responsibilities)
Skills yang digunakan dengan color tags


5. Method licenses() - Halaman Sertifikasi
Fungsi: Menampilkan sertifikat dan lisensi profesional
Data yang dikirim:

6 Sertifikat:
Web Development Bootcamp (Udemy)
JavaScript Algorithms (freeCodeCamp)
Laravel for Beginners (Dicoding)
Git & GitHub Mastery (Udemy)
SQL Database Design (LinkedIn Learning)
UI/UX Design Fundamentals (Google)


Statistics: Certifications, Courses, Learning Hours, Technologies

Fitur:
Credential ID untuk setiap sertifikat
Issuer color coding
Gradient backgrounds
Badge system


6. Method contact() - Halaman Kontak
Fungsi: Menampilkan form kontak dan informasi kontak
Data yang dikirim:

Hero Section: Title, highlight, subtitle
Contact Info: Email, Phone, Location dengan icon & gradient
Social Media: 5 platform (Facebook, Twitter, LinkedIn, GitHub, Instagram)
Availability: Jam kerja per hari dengan color status
FAQs: 3 pertanyaan umum dengan jawaban

Keunggulan:
Structured contact information
Visual hierarchy dengan gradients
Icon system untuk setiap contact method
Status color untuk availability


7. Method contactSend() - Handle Form Submission
Fungsi: Memproses pengiriman form kontak
Validasi Rules:
php'name' => 'required|string|max:255'
'email' => 'required|email|max:255'
'subject' => 'required|string|max:255'
'message' => 'required|string|min:10|max:5000'
Custom Error Messages:

Pesan error dalam bahasa Inggris
User-friendly messaging
Specific validation feedback

Flow:
Validasi input form
(Optional) Simpan ke database
(Optional) Kirim email notifikasi
Redirect dengan success message

Return: back()->with('success', '...') - Kembali ke halaman form dengan pesan sukses