<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Menampilkan halaman home dengan data dari controller
     */
    public function index()
    {
        $data = [
            'title' => 'Home - Portfolio',
            'nama' => 'Trini Annisa Pratiwi',
            'profesi' => 'Video Editor & Designer',
            'tagline' => 'Passionate about Environmental Awareness Campaigns | Software Engineering Student',
            'deskripsi' => 'Passionate about creating elegant solutions to complex problems. Specializing in modern web technologies and data-driven applications.',
            'experience' => '3+',
            'education' => 'Software Engineering',
            'certification' => 'Dicoding',
            'skills' => [
                [
                    'kategori' => 'Web Development',
                    'icon' => 'code',
                    'deskripsi' => 'Laravel, PHP, JavaScript, React, C#, Node.js',
                    'profisiensi' => [
                        ['nama' => 'Laravel', 'persen' => 90]
                    ]
                ],
                [
                    'kategori' => 'Data Analysis',
                    'icon' => 'database',
                    'deskripsi' => 'Python, SQL, Data Visualization, Statistical Analysis',
                    'profisiensi' => [
                        ['nama' => 'Python', 'persen' => 85]
                    ]
                ],
                [
                    'kategori' => 'Graphic Designer',
                    'icon' => 'filter',
                    'deskripsi' => 'Video Editor, Canva, Figma',
                    'profisiensi' => [
                        ['nama' => 'Canva', 'persen' => 88]
                    ]
                ]
            ],
            'projects' => [
                [
                    'judul' => 'Full-Stack Web Application',
                    'deskripsi' => 'Modern web application built with Laravel and Vue.js, featuring real-time data processing and responsive design.',
                    'gradien' => 'from-indigo-600 to-purple-600',
                    'teknologi' => ['Laravel', 'C#', 'Tailwind']
                ],
                [
                    'judul' => 'Graphic Designer',
                    'deskripsi' => 'Creating attractive and effective visual designs for various brand needs, with a harmonious blend of creativity, color, and typography.',
                    'gradien' => 'from-pink-600 to-red-600',
                    'teknologi' => ['Figma', 'Canva', 'VCapcut']
                ]
            ]
        ];
        
        return view('index', $data);
    }

    /**
     * Menampilkan halaman about
     */
    public function about()
    {
        $data = [
            'title' => 'About Me - Portfolio',
            'nama' => 'Trini Annisa Pratiwi',
            'profesi' => 'Video Editor & Designer | Passionate about Environmental Awareness Campaigns | Software Engineering Student',
            'deskripsi_paragraf' => [
                'I am an Electrical Engineering student specializing in Software Engineering at Universitas Negeri Makassar, with a strong interest in technology, design, and web-based system development.
                Throughout my studies, I have worked on various projects on GitHub — from building simple websites using HTML, CSS, and JavaScript to experimenting with interactive user interfaces.',
                'Beyond software development, I also have experience in video editing and visual content production, including working as a Video Editor at the Environmental Office of South Sulawesi Province, where I helped produce documentation videos and contributed to award-winning projects at the provincial level.',
                'I enjoy learning new things, especially those that combine logical problem-solving with creative visual expression, and I am open to opportunities for collaboration, projects, or internships in web development, UI/UX design, or creative media production.'
            ],
            'info_personal' => [
                ['label' => 'Name', 'nilai' => 'Trini Annisa Pratiwi'],
                ['label' => 'Email', 'nilai' => 'triniannisapratiwi@gmail.com'],
                ['label' => 'Location', 'nilai' => 'Makassar, Indonesia'],
                ['label' => 'Experience', 'nilai' => '3+ Years']
            ],
            'what_i_do_desc' => 'My expertise spans across multiple domains of technology',
            'keahlian' => [
                [
                    'judul' => 'Web Development',
                    'deskripsi' => 'Building responsive and scalable web applications using modern frameworks like Laravel, React, and Vue.js. Focused on clean code and best practices.'
                ],
                [
                    'judul' => 'Data Analysis',
                    'deskripsi' => 'Extracting insights from complex datasets using Python, SQL, and visualization tools. Specializing in statistical analysis and predictive modeling.'
                ],
                [
                    'judul' => 'UI/UX Design',
                    'deskripsi' => 'Creating intuitive and beautiful user interfaces with attention to detail. Proficient in Tailwind CSS, design systems, and user-centered design principles.'
                ]
            ],
            'skills_desc' => 'Technologies and tools I work with regularly',
            'skills_list' => [
                [
                    'emoji' => '🚀',
                    'nama' => 'Laravel',
                    'persen' => 90,
                    'level' => 'Advanced',
                    'warna' => 'linear-gradient(to right, #4f46e5, #7c3aed)'
                ],
                [
                    'emoji' => '⚛️',
                    'nama' => 'C#',
                    'persen' => 85,
                    'level' => 'Advanced',
                    'warna' => '#2563eb'
                ],
                [
                    'emoji' => '🐍',
                    'nama' => 'Python',
                    'persen' => 80,
                    'level' => 'Advanced',
                    'warna' => '#16a34a'
                ],
                [
                    'emoji' => '💾',
                    'nama' => 'MySQL',
                    'persen' => 90,
                    'level' => 'Expert',
                    'warna' => '#ea580c'
                ],
                [
                    'emoji' => '🎨',
                    'nama' => 'Tailwind CSS',
                    'persen' => 88,
                    'level' => 'Expert',
                    'warna' => '#06b6d4'
                ],
                [
                    'emoji' => '🎬',
                    'nama' => 'Video Editing',
                    'persen' => 85,
                    'level' => 'Advanced',
                    'warna' => '#db2777'
                ],
                [
                    'emoji' => '🎯',
                    'nama' => 'Figma',
                    'persen' => 82,
                    'level' => 'Advanced',
                    'warna' => '#ec4899'
                ],
                [
                    'emoji' => '📊',
                    'nama' => 'Git/GitHub',
                    'persen' => 88,
                    'level' => 'Expert',
                    'warna' => '#1f2937'
                ]
            ],
            'values_desc' => 'The principles that guide my work and decisions',
            'nilai' => [
                [
                    'emoji' => '💡',
                    'judul' => 'Innovation',
                    'deskripsi' => 'Constantly exploring new ideas and technologies to create better solutions'
                ],
                [
                    'emoji' => '✨',
                    'judul' => 'Quality',
                    'deskripsi' => 'Delivering high-quality work with attention to detail and best practices'
                ],
                [
                    'emoji' => '🤝',
                    'judul' => 'Collaboration',
                    'deskripsi' => 'Working together with teams to achieve common goals and share knowledge'
                ],
                [
                    'emoji' => '📚',
                    'judul' => 'Learning',
                    'deskripsi' => 'Committed to continuous learning and staying updated with industry trends'
                ]
            ]
        ];
        
        return view('about', $data);
    }

    /**
     * Menampilkan halaman education
     */
    public function education()
    {
        $data = [
            'title' => 'Education - Portfolio',
            'hero_subtitle' => 'A journey of continuous learning and academic excellence',
            'pendidikan_timeline' => [
                [
                    'degree' => "Bachelor's Degree, Electrical Engineering",
                    'institution' => 'Universitas Negeri Makassar',
                    'detail' => 'Software Engineering Concentration (GCS Singapore Program)',
                    'periode' => 'Mar 2023 - Jun 2026',
                    'gradient' => 'from-indigo-600 to-purple-600',
                    'color' => '#818cf8',
                    'badge_bg' => '#4f46e5',
                    'deskripsi' => 'Currently pursuing a Bachelor\'s degree in Electrical Engineering with a concentration in Software Engineering through the prestigious GCS Singapore Program. Actively developing skills in programming, software development, and engineering principles.',
                    'achievements' => [
                        'Grade: 3.92/4.00',
                        'Attended seminars by Google Developer Group (GDG) Makassar at IndigoHub',
                        'Practiced programming in Java, HTML, CSS, and C# as part of coursework',
                        'Engaged in coding projects and collaborative learning environments'
                    ],
                    'coursework' => [
                        'Basic Programming',
                        'Software Engineering Principles',
                        'Web Development (HTML, CSS, Java)',
                        'C# Programming'
                    ],
                    'coursework_label' => 'Relevant Coursework:',
                    'skills_developed' => 'Java, HTML, CSS, C#, Web Development, Basic Programming, Microsoft Office, Software Engineering Principles, Team Collaboration, Research, and Presentation Skills.',
                    'skills_label' => 'Skills Developed:',
                    'tags' => [
                        ['label' => 'Engineering', 'color' => '#818cf8'],
                        ['label' => 'Java', 'color' => '#a78bfa'],
                        ['label' => 'HTML/CSS', 'color' => '#ec4899'],
                        ['label' => 'C#', 'color' => '#60a5fa'],
                        ['label' => 'Software Engineering', 'color' => '#34d399'],
                        ['label' => 'Web Development', 'color' => '#fbbf24']
                    ]
                ],
                [
                    'degree' => 'High School Diploma, Natural Science',
                    'institution' => 'SMAN 1 Pangkep',
                    'detail' => 'Pangkajene, South Sulawesi',
                    'periode' => 'Mar 2019 - May 2022',
                    'gradient' => 'from-pink-600 to-red-600',
                    'color' => '#f472b6',
                    'badge_bg' => '#ec4899',
                    'deskripsi' => 'Completed high school education with a focus on Natural Science. Active participant in extracurricular activities, competitions, and leadership roles. Developed strong foundations in content creation, public speaking, and teamwork.',
                    'achievements' => [
                        'Top 3 students with the best grades in grades 10–12',
                        'Overall third place in the Flag Raising Creativity Competition Vol. 2 (South Sulawesi level)',
                        '3rd Place – Creativity Competition (South Sulawesi High School Level)',
                        'Member of Paskibra (School Flag-Raising Troop)',
                        'Member of Basketball, English Corner, and Math Club',
                        'Active in school competitions involving content creation, public speaking, and video editing'
                    ],
                    'tags' => [
                        ['label' => 'Leadership', 'color' => '#f472b6'],
                        ['label' => 'Content Creation', 'color' => '#f87171'],
                        ['label' => 'Public Speaking', 'color' => '#fb923c'],
                        ['label' => 'Video Editing', 'color' => '#facc15'],
                        ['label' => 'Team Collaboration', 'color' => '#34d399'],
                        ['label' => 'Basketball', 'color' => '#60a5fa']
                    ]
                ]
            ],
            'additional_learning_desc' => 'Workshops, seminars, and self-learning initiatives',
            'kursus_training' => [
                [
                    'judul' => 'Google Developer Group',
                    'sumber' => 'GDG Makassar',
                    'emoji' => '💻',
                    'bg_color' => '#4f46e5',
                    'text_color' => '#818cf8',
                    'deskripsi' => 'Attended technical seminars and workshops on modern software development practices at IndigoHub, Makassar.',
                    'periode' => '2023-2024'
                ],
                [
                    'judul' => 'Web Development Practice',
                    'sumber' => 'Self-Learning',
                    'emoji' => '🎨',
                    'bg_color' => '#ec4899',
                    'text_color' => '#f472b6',
                    'deskripsi' => 'Hands-on experience building responsive websites using HTML, CSS, and JavaScript frameworks.',
                    'periode' => '2023-Present'
                ],
                [
                    'judul' => 'Java Programming',
                    'sumber' => 'University Coursework',
                    'emoji' => '☕',
                    'bg_color' => '#a855f7',
                    'text_color' => '#d8b4fe',
                    'deskripsi' => 'Learned object-oriented programming concepts, data structures, and algorithm implementation in Java.',
                    'periode' => '2023-2024'
                ],
                [
                    'judul' => 'C# Programming',
                    'sumber' => 'University Coursework',
                    'emoji' => '🔧',
                    'bg_color' => '#3b82f6',
                    'text_color' => '#93c5fd',
                    'deskripsi' => 'Developed desktop and console applications using C# and .NET framework principles.',
                    'periode' => '2024'
                ],
                [
                    'judul' => 'Video Editing & Production',
                    'sumber' => 'Professional Experience',
                    'emoji' => '🎬',
                    'bg_color' => '#16a34a',
                    'text_color' => '#86efac',
                    'deskripsi' => 'Mastered Adobe Premiere Pro and CapCut for professional video editing and content creation.',
                    'periode' => '2021-2023'
                ],
                [
                    'judul' => 'Public Relations & Design',
                    'sumber' => 'Paskibra Experience',
                    'emoji' => '📢',
                    'bg_color' => '#ca8a04',
                    'text_color' => '#fcd34d',
                    'deskripsi' => 'Developed skills in graphic design, content creation, and communication management using Canva and MS Office.',
                    'periode' => '2020-2021'
                ]
            ],
            'growth_title' => 'Committed to Continuous Growth',
            'growth_desc' => 'As a Software Engineering student, I believe in the power of continuous learning. From attending tech seminars to hands-on coding practice, every experience shapes my journey toward becoming a skilled software engineer.',
            'stats' => [
                ['value' => '3.92', 'label' => 'Current GPA', 'color' => '#818cf8'],
                ['value' => '4+', 'label' => 'Programming Languages', 'color' => '#a78bfa'],
                ['value' => '10+', 'label' => 'Projects Completed', 'color' => '#f472b6'],
                ['value' => '5+', 'label' => 'Competitions Joined', 'color' => '#60a5fa']
            ]
        ];
        
        return view('education', $data);
    }

    /**
     * Menampilkan halaman experience
     */
    public function experience()
    {
        $data = [
            'title' => 'Experience - Portfolio',
            'hero_subtitle' => 'Building innovative solutions and contributing to meaningful projects',
            'pengalaman' => [
                [
                    'posisi' => 'Software Engineering',
                    'perusahaan' => 'GitHub. Self-employed.',
                    'lokasi' => 'Remote',
                    'periode' => '2023 - Present',
                    'durasi' => '2 year +',
                    'gradient_start' => '#4f46e5',
                    'gradient_end' => '#7c3aed',
                    'company_color' => '#818cf8',
                    'badge_bg' => '#4f46e5',
                    'deskripsi' => 'Developed and maintained multiple personal projects on GitHub using HTML, CSS, and Java fundamentals.',
                    'tanggung_jawab' => [
                        'Created responsive web structures, explored algorithm problem-solving, and practiced version control workflows using Git and GitHub.',
                        'Actively applied software engineering principles through small-scale projects and code collaboration simulations.',
                        'Demonstrated continuous learning and consistency by publishing open-source repositories focused on design and front-end logic.'
                    ],
                    'skills' => [
                        ['nama' => 'Laravel', 'color' => '#818cf8'],
                        ['nama' => 'HTML', 'color' => '#a78bfa'],
                        ['nama' => 'CSS', 'color' => '#60a5fa'],
                        ['nama' => 'C#', 'color' => '#34d399'],
                        ['nama' => 'MySQL', 'color' => '#f472b6'],
                        ['nama' => 'Problem Solving', 'color' => '#fbbf24']
                    ]
                ],
                [
                    'posisi' => 'Video Editor',
                    'perusahaan' => 'Dinas Lingkungan Hidup Provinsi Sulawesi Selatan.',
                    'lokasi' => 'Makassar, Indonesia',
                    'periode' => '2021 - 2023',
                    'durasi' => '2 years',
                    'gradient_start' => '#a855f7',
                    'gradient_end' => '#ec4899',
                    'company_color' => '#d8b4fe',
                    'badge_bg' => '#a855f7',
                    'deskripsi' => 'Assisted in producing environmental campaign videos and short documentaries for the Department of Environment.',
                    'tanggung_jawab' => [
                        'Edited and enhanced footage using Adobe Premiere Pro and CapCut to support public awareness projects.',
                        'Collaborated with the communications team to ensure consistent storytelling and alignment with government messaging.',
                        'Contributed to concept development, scene arrangement, and sound design for social media content distribution.'
                    ],
                    'skills' => [
                        ['nama' => 'Photography', 'color' => '#a78bfa'],
                        ['nama' => 'Videography', 'color' => '#f472b6'],
                        ['nama' => 'Graphic Design', 'color' => '#60a5fa'],
                        ['nama' => 'Video Production', 'color' => '#06b6d4'],
                        ['nama' => 'Ideas Development', 'color' => '#34d399']
                    ]
                ],
                [
                    'posisi' => 'Public Relations Staff',
                    'perusahaan' => 'Paskibra SMAN 1 Pangkep',
                    'lokasi' => 'Pangkajene, Indonesia',
                    'periode' => '2020 - 2021',
                    'durasi' => '1 year',
                    'gradient_start' => '#ec4899',
                    'gradient_end' => '#f43f5e',
                    'company_color' => '#f472b6',
                    'badge_bg' => '#ec4899',
                    'deskripsi' => 'Managed communication between the organization and external communities to support event promotions.',
                    'tanggung_jawab' => [
                        'Created visual content and handled publication designs for announcements and activities.',
                        'Collaborated with team members to plan, design, and execute promotional materials using Canva and Microsoft Office tools.',
                        'Developed management skills through organizational projects and events.'
                    ],
                    'skills' => [
                        ['nama' => 'Content Creation', 'color' => '#f472b6'],
                        ['nama' => 'Poster Design', 'color' => '#f87171'],
                        ['nama' => 'Managed Communication', 'color' => '#fb923c'],
                        ['nama' => 'Creative Communication', 'color' => '#fbbf24']
                    ]
                ]
            ],
            'competencies_desc' => 'Key skills developed through professional experience',
            'kompetensi' => [
                [
                    'emoji' => '💻',
                    'judul' => 'Full Stack Development',
                    'deskripsi' => 'End-to-end application development with modern frameworks'
                ],
                [
                    'emoji' => '🎨',
                    'judul' => 'UI/UX Implementation',
                    'deskripsi' => 'Pixel-perfect, responsive interfaces with great UX'
                ],
                [
                    'emoji' => '📊',
                    'judul' => 'Data Analysis',
                    'deskripsi' => 'Extract insights from data to drive decisions'
                ],
                [
                    'emoji' => '⚡',
                    'judul' => 'Performance Optimization',
                    'deskripsi' => 'Speed improvements and efficient code'
                ],
                [
                    'emoji' => '🎥',
                    'judul' => 'Video Editor',
                    'deskripsi' => 'Editing video Content'
                ],
                [
                    'emoji' => '🚀',
                    'judul' => 'CI/CD & DevOps',
                    'deskripsi' => 'Automated deployment pipelines'
                ],
                [
                    'emoji' => '🤝',
                    'judul' => 'Team Leadership',
                    'deskripsi' => 'Mentoring and guiding development teams'
                ],
                [
                    'emoji' => '📱',
                    'judul' => 'API Development',
                    'deskripsi' => 'RESTful APIs and microservices architecture'
                ]
            ],
            'stats_title' => 'By The Numbers',
            'stats' => [
                ['value' => '3+', 'label' => 'Years Experience', 'color' => '#818cf8'],
                ['value' => '10+', 'label' => 'Projects Completed', 'color' => '#a78bfa'],
                ['value' => '3K+', 'label' => 'Lines of Code', 'color' => '#f472b6'],
                ['value' => '90%', 'label' => 'Client Satisfaction', 'color' => '#60a5fa']
            ]
        ];
        
        return view('experience', $data);
    }

    /**
     * Menampilkan halaman licenses
     */
    public function licenses()
    {
        $data = [
            'title' => 'Licenses & Certifications - Portfolio',
            'hero_subtitle' => 'Professional credentials and certifications that validate my expertise',
            'sertifikat' => [
                [
                    'nama' => 'Web Development Bootcamp',
                    'issuer' => 'Udemy',
                    'tahun' => '2024',
                    'issuer_color' => '#818cf8',
                    'gradient_start' => '#4f46e5',
                    'gradient_end' => '#7c3aed',
                    'badge_text' => 'Certified',
                    'deskripsi' => 'Comprehensive full-stack web development program.',
                    'credential_id' => 'Credential ID: UC-12345678'
                ],
                [
                    'nama' => 'JavaScript Algorithms',
                    'issuer' => 'freeCodeCamp',
                    'tahun' => '2023',
                    'issuer_color' => '#60a5fa',
                    'gradient_start' => '#0ea5e9',
                    'gradient_end' => '#06b6d4',
                    'badge_text' => 'Certified',
                    'deskripsi' => 'Mastered data structures and algorithms in JavaScript.',
                    'credential_id' => 'Credential ID: FCC-23456789'
                ],
                [
                    'nama' => 'Laravel for Beginners',
                    'issuer' => 'Dicoding',
                    'tahun' => '2025',
                    'issuer_color' => '#34d399',
                    'gradient_start' => '#16a34a',
                    'gradient_end' => '#14b8a6',
                    'badge_text' => 'Certified',
                    'deskripsi' => 'Learned Laravel fundamentals and modern MVC structure.',
                    'credential_id' => 'Credential ID: DC-34567890'
                ],
                [
                    'nama' => 'Git & GitHub Mastery',
                    'issuer' => 'Udemy',
                    'tahun' => '2023',
                    'issuer_color' => '#06b6d4',
                    'gradient_start' => '#06b6d4',
                    'gradient_end' => '#0ea5e9',
                    'badge_text' => 'Certified',
                    'deskripsi' => 'Version control and collaborative development workflows.',
                    'credential_id' => 'Credential ID: UC-78901234'
                ],
                [
                    'nama' => 'SQL Database Design',
                    'issuer' => 'LinkedIn Learning',
                    'tahun' => '2023',
                    'issuer_color' => '#14b8a6',
                    'gradient_start' => '#14b8a6',
                    'gradient_end' => '#16a34a',
                    'badge_text' => 'Certified',
                    'deskripsi' => 'Database architecture, optimization, and best practices.',
                    'credential_id' => 'Credential ID: LI-89012345'
                ],
                [
                    'nama' => 'UI/UX Design Fundamentals',
                    'issuer' => 'Google UX Design',
                    'tahun' => '2024',
                    'issuer_color' => '#818cf8',
                    'gradient_start' => '#4f46e5',
                    'gradient_end' => '#0ea5e9',
                    'badge_text' => 'Certified',
                    'deskripsi' => 'User-centered design and prototyping principles.',
                    'credential_id' => 'Credential ID: GG-90123456'
                ]
            ],
            'stats_title' => 'Continuous Professional Development',
            'stats_desc' => 'Committed to staying current with industry trends and best practices through ongoing education',
            'stats' => [
                ['value' => '6+', 'label' => 'Certifications Earned', 'color' => '#818cf8'],
                ['value' => '5+', 'label' => 'Courses Completed', 'color' => '#a78bfa'],
                ['value' => '37+', 'label' => 'Learning Hours', 'color' => '#f472b6'],
                ['value' => '3+', 'label' => 'Technologies Mastered', 'color' => '#60a5fa']
            ]
        ];
        
        return view('licenses', $data);
    }

    /**
     * Menampilkan halaman contact dengan data lengkap
     */
    public function contact()
    {
        $data = [
            'title' => 'Contact - Portfolio',
            
            // Data untuk Hero Section
            'hero' => [
                'title' => 'Get In Touch',
                'highlight' => 'Touch',
                'subtitle' => 'Have a project in mind? Let\'s work together to create something amazing'
            ],
            
            // Data Informasi Kontak
            'contactInfo' => [
                [
                    'icon' => 'email',
                    'title' => 'Email',
                    'description' => 'Drop me an email anytime',
                    'value' => 'triniannisapratiwi03@gmail.com',
                    'link' => 'mailto:triniannisapratiwi03@gmail.com',
                    'gradient' => 'from-indigo-600 to-purple-600',
                    'text_color' => 'text-indigo-400 hover:text-indigo-300'
                ],
                [
                    'icon' => 'phone',
                    'title' => 'Phone',
                    'description' => 'Call me for urgent matters',
                    'value' => '+62 812-3456-789',
                    'link' => 'tel:+628123456789',
                    'gradient' => 'from-pink-600 to-red-600',
                    'text_color' => 'text-pink-400 hover:text-pink-300'
                ],
                [
                    'icon' => 'location',
                    'title' => 'Location',
                    'description' => 'Based in Southeast Sulawesi',
                    'value' => 'Makassar, Indonesia',
                    'link' => null,
                    'gradient' => 'from-blue-600 to-cyan-600',
                    'text_color' => 'text-blue-400'
                ]
            ],
            
            // Data Social Media
            'socialMedia' => [
                [
                    'name' => 'Facebook',
                    'url' => '#',
                    'gradient' => 'from-blue-600 to-blue-700',
                    'icon' => 'facebook'
                ],
                [
                    'name' => 'Twitter',
                    'url' => '#',
                    'gradient' => 'from-blue-400 to-blue-600',
                    'icon' => 'twitter'
                ],
                [
                    'name' => 'LinkedIn',
                    'url' => '#',
                    'gradient' => 'from-blue-700 to-blue-900',
                    'icon' => 'linkedin'
                ],
                [
                    'name' => 'GitHub',
                    'url' => '#',
                    'gradient' => 'from-gray-700 to-gray-900',
                    'icon' => 'github'
                ],
                [
                    'name' => 'Instagram',
                    'url' => '#',
                    'gradient' => 'from-pink-600 to-purple-600',
                    'icon' => 'instagram'
                ]
            ],
            
            // Data Jam Kerja / Availability
            'availability' => [
                [
                    'day' => 'Monday - Friday',
                    'hours' => '9:00 AM - 6:00 PM',
                    'status' => 'available',
                    'color' => 'text-green-400'
                ],
                [
                    'day' => 'Saturday',
                    'hours' => '10:00 AM - 4:00 PM',
                    'status' => 'limited',
                    'color' => 'text-yellow-400'
                ],
                [
                    'day' => 'Sunday',
                    'hours' => 'Closed',
                    'status' => 'closed',
                    'color' => 'text-red-400'
                ]
            ],
            
            // Data FAQ
            'faqs' => [
                [
                    'question' => 'What is your response time?',
                    'answer' => 'I typically respond to all inquiries within 24 hours during business days.'
                ],
                [
                    'question' => 'Do you work on freelance projects?',
                    'answer' => 'Yes! I\'m open to freelance opportunities that align with my skills and interests.'
                ],
                [
                    'question' => 'Can you work remotely?',
                    'answer' => 'Absolutely! I have extensive experience working with remote teams across different time zones.'
                ]
            ]
        ];
        
        return view('contact', $data);
    }

    /**
     * Menangani pengiriman form contact
     */
    public function contactSend(Request $request)
    {
        // Validasi data form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:5000',
        ], [
            'name.required' => 'Name is required',
            'email.required' => 'Email is required',
            'email.email' => 'Please enter a valid email address',
            'subject.required' => 'Subject is required',
            'message.required' => 'Message is required',
            'message.min' => 'Message must be at least 10 characters',
        ]);

        // TODO: Di sini Anda bisa menambahkan logic untuk:
        // 1. Menyimpan ke database
        // 2. Mengirim email notifikasi
        // 3. Integrasi dengan sistem lain
        
        // Contoh menyimpan ke database (uncomment jika sudah membuat model Contact):
        // Contact::create([
        //     'name' => $validated['name'],
        //     'email' => $validated['email'],
        //     'subject' => $validated['subject'],
        //     'message' => $validated['message'],
        // ]);
        
        // Contoh mengirim email (uncomment jika sudah setup mail):
        // Mail::to('triniannisapratiwi03@gmail.com')->send(new ContactMail($validated));
        
        // Redirect kembali dengan pesan sukses
        return back()->with('success', 'Thank you for your message! I will get back to you soon.');
    }
}