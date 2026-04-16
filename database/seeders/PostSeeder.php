<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'slug' => 'early-symptoms-of-diabetes',
                'title' => '10 Early Symptoms of Diabetes You Should Never Ignore',
                'subtitle' => 'Recognize the warning signs before complications start.',
                'short_description' => 'Diabetes is a silent disease that often shows mild symptoms at first. Recognizing the early signs can help prevent serious health complications.',
                'content' => view('blog.samples.early-symptoms-of-diabetes')->render(),
                'meta_title' => '10 Early Symptoms of Diabetes You Should Never Ignore | DS Healthcare',
                'meta_description' => 'Learn the early warning signs of diabetes, causes, prevention tips, and when to consult a doctor. Early diagnosis saves lives.',
                'keywords' => 'diabetes symptoms, early signs of diabetes, diabetes prevention, blood sugar levels',
                'author' => 'DS Healthcare Medical Team',
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(3),
                'featured_image' => 'images/life-insurance-concept-with-stethoscope.jpg',
            ],
            [
                'slug' => 'heart-health-basics',
                'title' => 'Heart Health Basics: Everyday Habits That Protect Your Heart',
                'subtitle' => 'Small lifestyle changes that add up to a stronger heart.',
                'short_description' => 'Practical daily tips to improve heart health, from nutrition to stress management and activity.',
                'content' => '<p>Protecting your heart starts with everyday choices. Focus on balanced meals, 30 minutes of movement most days, and managing stress.</p><ul><li>Eat more fiber, greens, and lean proteins.</li><li>Walk, cycle, or do light cardio 5x/week.</li><li>Limit salt and sugary drinks.</li><li>Sleep 7-8 hours and manage stress.</li><li>Know your blood pressure and cholesterol numbers.</li></ul><p>Talk to your doctor if you notice chest discomfort, shortness of breath, or persistent fatigue.</p>',
                'meta_title' => 'Heart Health Basics: Everyday Habits | DS Healthcare',
                'meta_description' => 'Simple habits to improve heart health: nutrition, activity, stress, sleep, and regular checkups.',
                'keywords' => 'heart health, hypertension, cholesterol, cardiac wellness',
                'author' => 'Dr. Sarah Johnson',
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(5),
                'featured_image' => 'images/3472698.jpg',
            ],
            [
                'slug' => 'family-health-checklist',
                'title' => 'Family Health Checklist: Screenings to Schedule This Year',
                'subtitle' => 'Age-based preventive tests that keep your loved ones safer.',
                'short_description' => 'A quick guide to important health screenings for adults and kids, plus when to book them.',
                'content' => '<p>Prevention keeps families healthier. Use this checklist:</p><ul><li>Blood pressure: yearly for adults.</li><li>Blood sugar: every 1-3 years or sooner if at risk.</li><li>Cholesterol: every 4-6 years, more often if high risk.</li><li>Dental and vision: yearly.</li><li>Kids: vaccinations on schedule, growth and development checks.</li></ul><p>Book appointments in advance and keep records updated to stay on top of care.</p>',
                'meta_title' => 'Family Health Checklist | DS Healthcare',
                'meta_description' => 'Preventive screenings by age for the whole family to stay ahead of health issues.',
                'keywords' => 'family health, screenings, prevention, pediatrics, adults',
                'author' => 'DS Healthcare Care Team',
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(7),
                'featured_image' => 'images/5115975.jpg',
            ],
            [
                'slug' => 'world-health-day-tips',
                'title' => 'World Health Day: 5 Actions to Boost Your Wellbeing',
                'subtitle' => 'Celebrate health with small steps that make a big difference.',
                'short_description' => 'Practical tips you can start today: hydrate, move, eat colorful plates, sleep better, and unplug.',
                'content' => '<p>On World Health Day, pick 5 actions:</p><ol><li>Drink water through the day.</li><li>Move for 30 minutes.</li><li>Fill half your plate with veggies.</li><li>Sleep 7-8 hours.</li><li>Unplug for 30 minutes to reduce stress.</li></ol><p>Repeat these daily for lasting benefits.</p>',
                'meta_title' => 'World Health Day: 5 Actions for Wellbeing | DS Healthcare',
                'meta_description' => 'Simple actions to improve wellbeing: hydration, movement, nutrition, sleep, and stress relief.',
                'keywords' => 'world health day, wellness tips, hydration, sleep, stress',
                'author' => 'DS Healthcare Wellness',
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(9),
                'featured_image' => 'images/life-insurance-concept-with-stethoscope.jpg',
            ],
            [
                'slug' => 'nurses-and-tech',
                'title' => 'How Nurses Use Tech to Improve Patient Care',
                'subtitle' => 'From telehealth to electronic records, tech is transforming nursing.',
                'short_description' => 'A look at how nurses leverage technology for safer, faster, and more personalized care.',
                'content' => '<p>Modern nursing pairs compassion with technology:</p><ul><li>Telehealth triage and follow-ups.</li><li>Electronic records for safer meds.</li><li>Remote monitoring for chronic care.</li><li>Clinical decision tools for faster answers.</li></ul><p>Ask your care team how digital tools can support your treatment plan.</p>',
                'meta_title' => 'How Nurses Use Tech to Improve Patient Care | DS Healthcare',
                'meta_description' => 'Telehealth, EHRs, and remote monitoring are reshaping nursing and patient outcomes.',
                'keywords' => 'nursing technology, telehealth, remote monitoring, EHR',
                'author' => 'Nursing Innovation Team',
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(11),
                'featured_image' => 'images/istockphoto-1477483038-612x612.jpg',
            ],
        ];

        foreach ($posts as $data) {
            Post::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}

