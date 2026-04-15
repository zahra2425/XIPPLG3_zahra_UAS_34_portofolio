<?php

namespace App\Http\Controllers;

class PortfolioController extends Controller
{
    // Data yang akan dipakai di semua halaman
    private function getData()
    {
        return (object) [
            'name' => 'Zahra Thanya Dewali',
            'short_bio' => 'Mahasiswa PPLG SMKN 4 Tasikmalaya',
            'about' => (object) [
                'description' => 'Perkenalkan nama saya Zahra Thanya Dewali. Saya lahir di Tasikmalaya pada 26 Desember 2008. Saya sedang mempelajari hal-hal baru yang berkaitan dengan dunia IT, seperti pemrograman dan desain aplikasi. Meskipun terkadang saya merasa kesulitan dan cukup pusing dalam mempelajari, saya tetap berusaha untuk memahami dan tidak mudah menyerah.',
                'location' => 'Tasikmalaya, Indonesia',
                'date_of_birth' => '2008-12-26'
            ],
            'skills' => [
                (object) ['skill_name' => 'HTML & CSS', 'proficiency_level' => 85, 'category' => 'Frontend'],
                (object) ['skill_name' => 'JavaScript', 'proficiency_level' => 65, 'category' => 'Frontend'],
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
                (object) ['contact_type' => 'email', 'contact_value' => 'zahrahanyaz26@gmail.com'],
                (object) ['contact_type' => 'phone', 'contact_value' => '+6287762599878'],
            ],
            'projects' => [
                (object) ['project_title' => 'Website Portofolio Pribadi', 'project_type' => 'Web Development', 'role' => 'Full-stack Developer', 'description' => 'Website portofolio pribadi berbasis database yang menampilkan profil, skill, pengalaman, dan project.', 'technologies' => 'Laravel, MySQL, Bootstrap', 'github_url' => '#'],
                
            ]
        ];
    }

    // Halaman Beranda
    public function home()
    {
        $data = $this->getData();
        return view('portfolio.home', compact('data'));
    }

    // Halaman Tentang
    public function about()
    {
        $data = $this->getData();
        return view('portfolio.about', compact('data'));
    }

    // Halaman Keahlian
    public function skills()
    {
        $data = $this->getData();
        return view('portfolio.skills', compact('data'));
    }

    // Halaman Pengalaman
    public function experience()
    {
        $data = $this->getData();
        return view('portfolio.experience', compact('data'));
    }

    // Halaman Proyek
    public function projects()
    {
        $data = $this->getData();
        return view('portfolio.projects', compact('data'));
    }

    // Halaman Kontak
    public function contact()
    {
        $data = $this->getData();
        return view('portfolio.contact', compact('data'));
    }
}