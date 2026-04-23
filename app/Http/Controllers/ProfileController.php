<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = [
            'name' => 'Muhamad Faiz',
            'title' => 'Fullstack Developer & UI Designer',
            'bio' => 'A passionate developer from Indonesia specializing in Laravel, Vue.js, and modern web architectures. I build high-performance, scalable applications with a focus on clean code and user experience.',
            'email' => 'faiz@example.com',
            'location' => 'Jakarta, Indonesia',
            'social' => [
                'github' => 'https://github.com',
                'linkedin' => 'https://linkedin.com',
                'twitter' => 'https://twitter.com',
            ],
            'skills' => [
                ['name' => 'Laravel', 'level' => 95, 'icon' => 'laravel'],
                ['name' => 'Vue.js', 'level' => 90, 'icon' => 'vuejs'],
                ['name' => 'Tailwind CSS', 'level' => 95, 'icon' => 'tailwind'],
                ['name' => 'PostgreSQL', 'level' => 85, 'icon' => 'database'],
                ['name' => 'Docker', 'level' => 80, 'icon' => 'docker'],
            ],
            'projects' => [
                [
                    'title' => 'E-Funding Platform',
                    'description' => 'A comprehensive funding platform for startups and investors built with Laravel and Vue.',
                    'image' => asset('images/project1.png'),
                    'tags' => ['Laravel', 'Vue', 'PostgreSQL'],
                ],
                [
                    'title' => 'Admin CMS Dashboard',
                    'description' => 'A custom-built CMS dashboard with real-time analytics and user management.',
                    'image' => asset('images/project2.png'),
                    'tags' => ['Laravel', 'Livewire', 'Tailwind'],
                ],
                [
                    'title' => 'Portfolio v2',
                    'description' => 'A minimal and high-performance portfolio website with glassmorphism design.',
                    'image' => asset('images/project1.png'), // Using project1 as placeholder for 3rd
                    'tags' => ['Next.js', 'Framer Motion'],
                ],
            ]
        ];

        return view('profile', compact('profile'));
    }
}
