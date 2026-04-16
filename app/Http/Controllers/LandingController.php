<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Post;

class LandingController extends Controller
{
    public function index()
    {
        // Later you can replace these arrays with DB queries
        $highlightServices = [
            [
                'icon' => 'bi-heart-pulse',
                'title' => 'Cardiology',
                'description' => 'Lorem ipsum dolor sit amet, consetet sadipscing elitr, sed dinonumy eirmod tempor invidunt ut labore et dolore magn.'
            ],
            [
                'icon' => 'bi-cpu',
                'title' => 'Neurology',
                'description' => 'Lorem ipsum dolor sit amet, consetet sadipscing elitr, sed dinonumy eirmod tempor invidunt ut labore et dolore magn.'
            ],
            [
                'icon' => 'bi-stomach',
                'title' => 'Gastroenterology',
                'description' => 'Lorem ipsum dolor sit amet, consetet sadipscing elitr, sed dinonumy eirmod tempor invidunt ut labore et dolore magn.'
            ],
            [
                'icon' => 'bi-bone',
                'title' => 'Orthopedics',
                'description' => 'Lorem ipsum dolor sit amet, consetet sadipscing elitr, sed dinonumy eirmod tempor invidunt ut labore et dolore magn.'
            ],
            [
                'icon' => 'bi-gender-ambiguous',
                'title' => 'Gynecology',
                'description' => 'Lorem ipsum dolor sit amet, consetet sadipscing elitr, sed dinonumy eirmod tempor invidunt ut labore et dolore magn.'
            ],
            [
                'icon' => 'bi-tooth',
                'title' => 'Dental Surgery',
                'description' => 'Lorem ipsum dolor sit amet, consetet sadipscing elitr, sed dinonumy eirmod tempor invidunt ut labore et dolore magn.'
            ],
        ];

        $doctors = [
            [
                'name'          => 'Dr. Sarah Johnson',
                'speciality'    => 'Cardiologist',
                'experience'    => '12+ Years',
                'image'         => 'novena/images/team/1.jpg',
                'qualification' => 'MD, Cardiology',
                'description'   => 'Dr. Sarah Johnson has over 12 years of experience in cardiology and is board certified in cardiovascular medicine. She has a special interest in preventive cardiology and heart disease management.',
            ],
            [
                'name'          => 'Dr. Michael Chen',
                'speciality'    => 'Orthopedic Surgeon',
                'experience'    => '10+ Years',
                'image'         => 'novena/images/team/2.jpg',
                'qualification' => 'MS, Orthopedics',
                'description'   => 'Dr. Michael Chen is a highly experienced orthopedic surgeon with over 10 years of experience. He is board-certified in orthopedics and has a special interest in joint replacement and sports medicine.',
            ],
            [
                'name'          => 'Dr. Emily Rodriguez',
                'speciality'    => 'Pediatrician',
                'experience'    => '8+ Years',
                'image'         => 'novena/images/team/3.jpg',
                'qualification' => 'MD, Pediatrics',
                'description'   => 'Dr. Emily Rodriguez is a skilled pediatrician with expertise in child development and preventive care. She is board-certified in pediatrics and has a special interest in childhood nutrition and wellness.',
            ],
            [
                'name'          => 'Dr. James Anderson',
                'speciality'    => 'Neurologist',
                'experience'    => '15+ Years',
                'image'         => 'novena/images/team/4.jpg',
                'qualification' => 'MD, Neurology',
                'description'   => 'Dr. James Anderson is a highly experienced neurologist with over 15 years of experience. He is board-certified in neurology and has a special interest in stroke prevention and neurological disorders.',
            ],
        ];

        $testimonials = [
            [
                'name'   => 'John Partho',
                'text'   => 'They provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.',
                'rating' => 5,
                'image'  => 'novena/images/team/test-thumb1.jpg',
                'title'  => 'Amazing service!',
            ],
            [
                'name'   => 'Mullar Sarth',
                'text'   => 'They provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.',
                'rating' => 5,
                'image'  => 'novena/images/team/test-thumb2.jpg',
                'title'  => 'Expert doctors!',
            ],
            [
                'name'   => 'Kolis Mullar',
                'text'   => 'They provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.',
                'rating' => 5,
                'image'  => 'novena/images/team/test-thumb3.jpg',
                'title'  => 'Good Support!',
            ],
            [
                'name'   => 'Partho Sarothi',
                'text'   => 'They provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.',
                'rating' => 5,
                'image'  => 'novena/images/team/test-thumb4.jpg',
                'title'  => 'Nice Environment!',
            ],
            [
                'name'   => 'Kolis Mullar',
                'text'   => 'They provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.',
                'rating' => 5,
                'image'  => 'novena/images/team/test-thumb1.jpg',
                'title'  => 'Modern Service!',
            ],
        ];

        // $latestPosts = Post::where('status', 'published')
        //     ->orderByDesc('published_at')
        //     ->take(3)
        //     ->get();

        return view('landing', compact('highlightServices', 'doctors', 'testimonials'));
    }

    public function appointment(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'phone'     => 'required|string|max:20',
            'service'   => 'nullable|string|max:255',
            'date_pref' => 'nullable|date',
            'message'   => 'nullable|string|max:1000',
        ]);

        // Log appointment request
        Log::info('Appointment request', $data);

        return back()->with('status', 'Your appointment request has been received. We will contact you shortly.');
    }

    public function page(string $slug)
    {
        // Example: resources/views/pages/about.blade.php -> /pages/about
        $view = 'pages.' . $slug;

        if (! view()->exists($view)) {
            abort(404);
        }

        return view($view);
    }
}


