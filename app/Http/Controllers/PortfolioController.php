<?php

namespace App\Http\Controllers;

class PortfolioController extends Controller
{
    // Data yang akan dipakai di semua halaman
    private function getData()
    {
        return (object) [
            'name' => 'Zahra Thanya Dewi',
            'short_bio' => 'Mahasiswa PPLG SMKN 4 Tasikmalaya',
            'about' => (object) [
                'description' => 'Saya Zahra Thanya Dewi, lahir di Tasikmalaya pada 26 Desember 2008. Saat ini saya sedang mendalami pemrograman dan desain aplikasi di dunia IT. Meskipun sering merasa kesulitan dan pusing dalam belajar, saya tetap berusaha memahami dan tidak mudah menyerah. Visi saya adalah menjadi profesional IT yang handal dan bermanfaat. Misi saya: terus belajar, menjadikan tantangan sebagai motivasi, dan pantang menyerah. Saya berdomisili di Tasikmalaya, Indonesia.',
                'location' => 'Tasikmalaya, Indonesia',
                'date_of_birth' => '2008-12-26'
            ],
            'skills' => [
                (object) ['skill_name' => 'HTML & CSS', 'proficiency_level' => 85, 'category' => 'Frontend'],
                (object) ['skill_name' => 'PHP', 'proficiency_level' => 70, 'category' => 'Backend'],
                (object) ['skill_name' => 'Laravel', 'proficiency_level' => 55, 'category' => 'Backend'],
                (object) ['skill_name' => 'MySQL', 'proficiency_level' => 75, 'category' => 'Database'],
                (object) ['skill_name' => 'Bootstrap', 'proficiency_level' => 80, 'category' => 'Frontend'],
            ],
            'experiences' => [
                (object) ['position_title' => 'Web Developer', 'organization_name' => 'Freelance', 'start_date' => '2023-01-01', 'is_current' => true, 'description' => 'Membangun website untuk berbagai klien, termasuk website company profile, portofolio, dan landing page.'],
                (object) ['position_title' => 'Intern Developer', 'organization_name' => 'PT Tech Solution', 'start_date' => '2021-06-01', 'end_date' => '2023-01-31', 'is_current' => false, 'description' => 'Magang sebagai developer junior. Bertanggung jawab dalam maintenance website perusahaan.'],
                (object) ['position_title' => 'Project Leader', 'organization_name' => 'SMKN 4 Tasikmalaya', 'start_date' => '2024-01-01', 'is_current' => true, 'description' => 'Memimpin tim dalam pengembangan aplikasi pembelajaran berbasis web.'],
            ],
            'contacts' => [
                (object) ['contact_type' => 'email', 'contact_value' => 'zahrahanya26@gmail.com'],
                (object) ['contact_type' => 'phone', 'contact_value' => '+6287762599878']
            ],
'projects' => [
    (object) [
        'project_title' => 'Website Portofolio Pribadi',
        'project_type' => 'Web Development',
        'role' => 'Full-stack Developer',
        'description' => 'Website portofolio pribadi berbasis database yang menampilkan profil, skill, pengalaman, dan project.',
        'technologies' => 'Laravel, MySQL, Bootstrap',
        'github_url' => '#'
    ],
    (object) [
        'project_title' => 'Aplikasi Kasir',
        'project_type' => 'Web App',
        'role' => 'Backend Developer',
        'description' => 'Aplikasi kasir untuk mengelola transaksi penjualan.',
        'technologies' => 'Laravel, MySQL',
        'github_url' => '#'
    ],
    (object) [
        'project_title' => 'Website Blog',
        'project_type' => 'Web Development',
        'role' => 'Frontend Developer',
        'description' => 'Website blog dengan fitur CRUD artikel.',
        'technologies' => 'PHP, Bootstrap',
        'github_url' => '#'
    ],
]
        ];
    }

    // ==================== HALAMAN BERANDA ====================
    public function home()
    {
        $data = $this->getData();
        return view('portfolio.home', compact('data'));
    }

    // ==================== HALAMAN TENTANG ====================
    public function about()
    {
        $data = $this->getData();
        return view('portfolio.about', compact('data'));
    }

    // ==================== HALAMAN KEAHLIAN ====================
    public function skills()
    {
        $data = $this->getData();
        return view('portfolio.skills', compact('data'));
    }

    // ==================== HALAMAN PENGALAMAN ====================
    public function experience()
    {
        $data = $this->getData();
        return view('portfolio.experience', compact('data'));
    }

    // ==================== HALAMAN PROYEK ====================
    public function projects()
    {
        $data = $this->getData();
        return view('portfolio.projects', compact('data'));
    }

    // ==================== HALAMAN KONTAK ====================
    public function contact()
    {
        $data = $this->getData();
        return view('portfolio.contact', compact('data'));
    }
}