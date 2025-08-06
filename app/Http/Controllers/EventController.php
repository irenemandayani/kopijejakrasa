<?php

namespace App\Http\Controllers;

class EventController extends Controller
{
    public function publicIndex()
    {
        $events = [
            [
                'title' => 'Festival Kopi Nusantara',
                'description' => 'Pameran kopi dari berbagai daerah di Indonesia.',
                'date' => '2025-08-10',
                'image' => 'img/event1.jpeg'
            ],
            [
                'title' => 'Lomba Barista Nasional',
                'description' => 'Kompetisi barista tingkat nasional.',
                'date' => '2025-09-05',
                'image' => 'img/event2.jpeg'
            ],
            [
                'title' => 'Workshop Brewing',
                'description' => 'Pelatihan teknik seduh manual brewing.',
                'date' => '2025-10-12',
                'image' => 'img/event3.png'
            ]
        ];

        return view('pages.event', compact('events'));
    }
}
