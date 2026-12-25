<?php

return [
    'name' => 'Ferdinand Brian Gondosupadmo',
    'role' => 'Informatics Engineering Student',
    'location' => 'Bandung, Indonesia',
    'description' => 'Informatics Engineering student at Maranatha Christian University building web apps, machine learning projects, and 3D experiences.',
    'photo' => 'brian.jpg',
    'contact_email' => 'ferdinandbrian09@gmail.com',

    'links' => [
        'linkedin' => 'https://www.linkedin.com/in/ferdinand-brian-18028637a/',
        'github' => 'https://github.com/FerdinandBrian',
    ],

    'about' => 'An Informatics Engineering undergraduate at Maranatha Christian University. Has contributed to team based projects across web development, machine learning, and 3D game engine development using Python, JavaScript, Laravel, and Three.js, often self-learning new frameworks as projects demand. Beyond academics, serves as Vice Chairperson of the university Sports Activity Unit, supervising divisions and coordinating campus wide events. Combines technical skills, leadership, and visual content production, and is eager to keep growing through collaborative and challenging work environments.',

    'education' => [
        [
            'school' => 'Maranatha Christian University, Bandung',
            'degree' => 'Bachelor of Informatics Engineering',
            'period' => '2024 - Present',
            'note' => 'GPA 3.87 / 4.00',
        ],
        [
            'school' => 'Saint Mary 1 High School, Bandung',
            'degree' => 'Social Science Major',
            'period' => 'Graduated 2024',
            'note' => null,
        ],
    ],

    'skills' => [
        'Programming' => ['Python (Advanced)', 'JavaScript', 'PHP', 'Laravel', 'TypeScript', 'HTML & CSS', 'Java (Beginner)'],
        'Tools' => ['Three.js', 'MySQL', 'GitHub', 'OpenCV', 'MediaPipe'],
        'Design & Office' => ['Canva', 'Capcut', 'Microsoft Office'],
        'Language' => ['English (Upper-Intermediate)'],
    ],

    'projects' => [
        [
            'slug' => '3d-game',
            'title' => '3D Game Engine & RPG Game',
            'course' => 'Computer Graphics Course',
            'period' => 'November 2026 - January 2027',
            'tech' => ['JavaScript', 'Three.js', 'GSAP'],
            'points' => ['Co-developed a modular 3D browser game engine powering an in-progress souls-like action game', 'Implemented the cutscene manager using GSAP timelines for scripted in-game sequences', 'Built the audio manager system for scene-based sound playback, including test coverage'],
            'github' => [
                'Engine' => 'https://github.com/motoric-o/javascript-game-engine',
                'Game' => 'https://github.com/motoric-o/javascript-soulslike',
            ],
        ],
        [
            'slug' => 'ai-skill-evidence-builder',
            'title' => 'AI Skill Evidence Builder',
            'course' => 'Software Design Patterns Course',
            'period' => 'October - December 2026',
            'tech' => ['React', 'TypeScript', 'Node.js', 'Express', 'PostgreSQL', 'Prisma', 'Supabase', 'BullMQ', 'Redis', 'Tailwind CSS', 'DeepSeek AI'],
            'points' => ['Co-developed an AI platform for CV auditing and batch candidate screening in a team of 5', 'Built the screening job, preference, and batch CV upload features', 'Implemented the background queue, CV evidence extraction, and deterministic scoring pipeline', 'Developed CV audit and enhancement history features and upgraded the dashboard UI'],
            'github' => ['Repository' => 'https://github.com/Rafael1512-ctrl/AI-Skill-Evidence-Builder'],
        ],
        [
            'slug' => '2d-game',
            'title' => 'Angry Birds 2D Game',
            'course' => 'Computer Graphics Course',
            'period' => 'October - November 2026',
            'tech' => ['JavaScript', 'HTML Canvas', 'Custom Graphics Library'],
            'points' => ['Built a 2D browser game in JavaScript Canvas with a custom-built graphics library (myLib.js)', 'Implemented projectile physics and collision detection'],
            'github' => ['Repository' => 'https://github.com/FerdinandBrian/UTS_Grafkom'],
        ],
        [
            'slug' => 'hand-gesture-recognition',
            'title' => 'Hand Gesture Recognition',
            'course' => 'Machine Learning Course',
            'period' => 'June 2026',
            'tech' => ['Python', 'MediaPipe', 'OpenCV', 'CNN'],
            'points' => ['Built a real-time hand gesture classifier in Python using MediaPipe, OpenCV, and a CNN model'],
            'github' => ['Repository' => 'https://github.com/Xenss45/TubesMesin'],
        ],
        [
            'slug' => 'package-delivery-routing',
            'title' => 'Package Delivery Routing System',
            'course' => 'Algorithmic Strategies Course',
            'period' => 'June 2026',
            'tech' => ['JavaScript', 'HTML', "Dijkstra's Algorithm", 'Greedy Algorithm'],
            'points' => ['Developed a web-based routing system in JavaScript/HTML using Dijkstra algorithm with greedy scoring to optimize delivery routes'],
            'github' => ['Repository' => 'https://github.com/Krytop113/Dijkstra_ShortestPath'],
        ],
        [
            'slug' => 'lab-inventory-system',
            'title' => 'Laboratory Inventory Management System',
            'course' => 'Advanced Web Programming Course',
            'period' => 'May - June 2026',
            'tech' => ['Node.js', 'Express', 'Pug', 'Sequelize', 'MySQL', 'PDFKit', 'QR Code'],
            'points' => ['Co-developed a lab inventory system covering procurement, maintenance, and room management in a team of 2', 'Built role-based dashboards with filters for admin, lab staff, and head of laboratory', 'Implemented QR code scanning for inventory items and downloadable PDF reports', 'Developed the admin CRUD, staff administration, and in-app notification features'],
            'github' => ['Repository' => 'https://github.com/Hans-Maulana/Tubes-Capstone2'],
        ],
        [
            'slug' => 'easytix',
            'title' => 'EasyTix - Event Ticketing Platform',
            'course' => 'Advanced Web Programming Course',
            'period' => 'March - April 2026',
            'tech' => ['Laravel', 'PHP', 'Blade', 'Tailwind CSS', 'Alpine.js', 'MySQL', 'DomPDF', 'QR Code'],
            'points' => ['Co-developed a multi-role event ticketing platform (admin, organizer, user) in a team of 3', 'Built the admin ticketing module, organizer features, and QR-based ticket check-in', 'Implemented ticket purchasing, payment flow, and PDF ticket generation with role-based middleware', 'Designed separate dashboard layouts for admin, organizer, and user roles'],
            'github' => ['Repository' => 'https://github.com/Hans-Maulana/EasyTix'],
        ],
        [
            'slug' => 'academic-information-system',
            'title' => 'EduTrack - Academic Information System',
            'course' => 'Advanced Database Design Course, Software Engineering Course, Programming Paradigms Course',
            'period' => 'November 2025 - January 2026',
            'tech' => ['Laravel', 'PHP', 'Blade', 'MySQL', 'XAMPP'],
            'points' => ['Co-developed an academic information system in a team of 3 with role-based access for admin, lecturers, and students', 'Connected the system to a MySQL database using XAMPP', 'Self-taught Laravel to support project development'],
            'github' => ['Repository' => 'https://github.com/FerdinandBrian/edutrack'],
        ],
    ],

    'organizations' => [
        [
            'role' => 'Vice Chairperson',
            'org' => 'Unit Kegiatan Olahraga (UKOR)',
            'period' => 'February - December 2026',
            'points' => ['Supported strategic decision-making with the chairperson and supervised assigned divisions', 'PIC of the E-Sports Division, planning and running all club e-sports activities', 'Vice Chair of ICONIC 2026 (Oct 2026) and Person in Charge of Maranatha Sports Week 2026 (May - Jun 2026)'],
        ],
        [
            'role' => 'Equipment Committee',
            'org' => 'Badan Koordinasi Kemahasiswaan Perguruan Tinggi Kristen Indonesia (BK2PTKI)',
            'period' => 'November 2026 & October 2024',
            'points' => ['Managed event equipment and logistics for inter-university events, including the National MLBB Tournament 2024'],
        ],
        [
            'role' => 'Publication & Documentation Coordinator',
            'org' => 'Unit Kegiatan Olahraga (UKOR)',
            'period' => 'May 2025 - October 2026',
            'points' => ['Led visual design (banners, posters, ID cards, lanyards, certificates) and documentation for 5 events: ICONIC 2025 & 2026, Maranatha Sports Week 2025 & 2026, SPARK 2025', 'Created publication timelines and ensured on-time posting'],
        ],
        [
            'role' => 'Equipment Division',
            'org' => 'Wiratha Fest 2026',
            'period' => 'August - September 2026',
            'points' => ['Managed equipment inventory, venue setup and teardown, and on-site technical support'],
        ],
        [
            'role' => 'Food & Beverage Coordinator',
            'org' => 'DevFest Bandung 2025 (with Google Developer Group Bandung)',
            'period' => 'November 2025',
            'points' => ['Selected vendors from 100+ options and managed large-scale catering over 6 months of preparation'],
        ],
    ],
    'other_involvement' => ['Public Relations, HMIF (2025 - 2026)', 'Public Relations & Business Fund, UKOR (2025 - 2026)', 'Event Coordinator, Comparative Study with ITHB (2025)', 'Registration Committee, Easter Informatics (2025)'],

    'work' => [
        [
            'role' => 'Registration Desk',
            'org' => 'Urban Jungle 2026 (Istana Plaza Mall)',
            'period' => 'July 2026',
            'points' => ['Recorded data on incoming animals and managed the registration tagging system', 'Ensured hygiene compliance and supervised the safety of the lucky dip prize drawing', 'Conducted animal health checks for potentially contagious fleas or fungi'],
        ],
    ],

    'achievements' => [
        [
            'title' => "The Dean's Outstanding List Award",
            'detail' => '4th Semester - GPA 4.00',
            'note' => 'Awarded to students who achieved a GPA of 3.75 or higher.',
        ],
        [
            'title' => 'Academic Achievement Award',
            'detail' => '3rd Semester - GPA 3.55',
            'note' => 'Awarded to students who achieved a GPA of 3.55 or higher.',
        ],
        [
            'title' => 'Most Outstanding Academic Achievement',
            'detail' => '2nd Semester - GPA 4.00',
            'note' => 'Awarded to the Top 3 students in the department who achieved a perfect GPA of 4.00.',
        ],
        [
            'title' => 'Outstanding Academic Achievement',
            'detail' => '1st Semester - GPA 3.94',
            'note' => 'Awarded to students who achieved a GPA of 3.75 or higher.',
        ],
    ],

    'gallery' => [
        [
            'title' => 'UKOR Board 2026 - 2027',
            'org' => 'Unit Kegiatan Olahraga (UKOR)',
            'date' => 'February - December 2026',
            'photos' => [['file' => 'ukor-2026-2027.jpg', 'caption' => 'Orbit of Champions Cabinet']],
        ],
        [
            'title' => 'ICONIC 2026',
            'org' => 'Unit Kegiatan Olahraga (UKOR) - Vice Chair',
            'date' => 'October 2026',
            'photos' => [['file' => 'iconic-2026.jpg', 'caption' => 'ICONIC 2026 at Maranatha Christian University']],
        ],
        [
            'title' => 'Wiratha Fest 2026',
            'org' => 'Equipment Division',
            'date' => 'August - September 2026',
            'photos' => [['file' => 'wiratha-2026-day0.jpg', 'caption' => 'Day 0 preparation'], ['file' => 'wiratha-2026-team.jpg', 'caption' => 'Equipment team']],
        ],
        [
            'title' => 'DevFest Bandung 2025',
            'org' => 'Google Developer Group Bandung - Food & Beverage',
            'date' => 'November 2025',
            'photos' => [['file' => 'devfest-2025.jpg', 'caption' => 'HMIF Collaboration with GDG Bandung']],
        ],
        [
            'title' => 'ICONIC 2025',
            'org' => 'Unit Kegiatan Olahraga (UKOR) - Publication & Documentation',
            'date' => 'October - November 2025',
            'photos' => [['file' => 'iconic-2025.jpg', 'caption' => 'ICONIC at Villa El Shadai']],
        ],
        [
            'title' => 'SPARK 2025 - Sport and Kindness',
            'org' => 'Unit Kegiatan Olahraga (UKOR) - Publication & Documentation',
            'date' => 'June 2025',
            'photos' => [['file' => 'spark-2025.jpg', 'caption' => 'UKOR at LKSA Rumah Pengharapan baru']],
        ],
        [
            'title' => 'HMIF 2025 - 2026',
            'org' => 'Himpunan Mahasiswa Informatika - Public Relations',
            'date' => 'February 2025 - February 2026',
            'photos' => [['file' => 'hmif-2025-2026.jpg', 'caption' => 'Innovation Synergy Cabinet']],
        ],
        [
            'title' => 'UKOR Board 2025 - 2026',
            'org' => 'Unit Kegiatan Olahraga (UKOR)',
            'date' => 'February 2025 - February 2026',
            'photos' => [['file' => 'ukor-2025-2026.jpg', 'caption' => 'Cloud and Sea Cabinet']],
        ],
        [
            'title' => 'Most Outstanding Academic Achievement',
            'org' => 'Maranatha Christian University',
            'date' => '2nd Semester',
            'photos' => [['file' => 'most-outstanding.jpg', 'caption' => 'Award ceremony']],
        ],
        
    ],

    /*
    | Penutup sinematik sebelum Contact: portal emas (atau foto) membesar saat di-scroll.
    | Ganti foto/teksnya di sini.
    */
    'outro' => [
        'photo' => null, // isi nama file (mis. 'ukor-2026-2027.jpg') untuk versi foto, null = portal emas
        'left' => "Let's",
        'right' => 'connect.',
        'caption' => 'Scroll to get in touch',
    ],

];
