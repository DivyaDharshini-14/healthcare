<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // List all services
    public function index()
    {
        $services = $this->getServices();
        return view('services.index', compact('services'));
    }

    // Show a single service by slug
    public function show($slug)
    {
        // Handle special pages
        if ($slug === 'department-single') {
            return view('services.department-single');
        }
        
        if ($slug === 'doctor-single') {
            return view('services.doctor-single');
        }

        $services = $this->getServices();
        $service = collect($services)->firstWhere('slug', $slug);

        if (!$service) {
            abort(404);
        }

        // Get other services for sidebar
        $otherServices = collect($services)->where('slug', '!=', $slug)->take(3)->values();

        // Determine which category this service belongs to
        $whyChooseSlugs = ['knee-injury', 'ankle-fracture', 'ligament-sprain'];
        $servicesSectionSlugs = ['cardiology', 'neurology', 'gastroenterology', 'orthopedics', 'gynecology', 'dental-surgery'];
        
        $isWhyChooseService = in_array($slug, $whyChooseSlugs);
        
        // Show only the relevant category based on the service
        if ($isWhyChooseService) {
            $relevantServices = collect($services)->filter(function($s) use ($whyChooseSlugs) {
                return in_array($s['slug'], $whyChooseSlugs);
            })->values();
            $categoryTitle = 'Specialized Treatments';
        } else {
            $relevantServices = collect($services)->filter(function($s) use ($servicesSectionSlugs) {
                return in_array($s['slug'], $servicesSectionSlugs);
            })->values();
            $categoryTitle = 'Healthcare Services';
        }

        return view('services.show', compact('service', 'otherServices', 'services', 'relevantServices', 'categoryTitle'));
    }

    public function getServices()
    {
        return [
            // Services from why-choose section
            [
                'slug' => 'knee-injury',
                'title' => 'Knee Injury',
                'description' => 'It is a long established fact that reader will be distracted.',
                'full_description' => 'Knee injuries are common and can range from minor sprains to serious ligament tears. Our orthopedic specialists provide comprehensive care for all types of knee injuries, including diagnostic imaging, non-surgical treatments, and advanced surgical procedures when necessary.',
                'image' => 'novena/images/service/service-1.jpg',
                'alt' => 'Knee injury service',
                'icon' => '<svg class="w-12 h-12 text-[#6BA0B8]" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M11.9976 10.2119C11.2978 9.43279 10.1309 9.22321 9.25414 9.93666C8.37738 10.6501 8.25394 11.843 8.94247 12.6868C9.33119 13.1632 10.2548 13.9983 10.9854 14.6353C11.3319 14.9374 11.5051 15.0884 11.7147 15.1503C11.8934 15.203 12.1018 15.203 12.2805 15.1503C12.4901 15.0884 12.6633 14.9374 13.0098 14.6353C13.7404 13.9983 14.664 13.1632 15.0527 12.6868C15.7413 11.843 15.6329 10.6426 14.7411 9.93666C13.8492 9.23071 12.6974 9.43279 11.9976 10.2119Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.3586 20.683C11.5639 20.79 11.6666 20.8435 11.809 20.8712C11.92 20.8928 12.08 20.8928 12.191 20.8712C12.3334 20.8435 12.4361 20.79 12.6414 20.683C14.54 19.6937 20 16.4611 20 12V8.21759C20 7.41808 20 7.01833 19.8692 6.6747C19.7537 6.37113 19.566 6.10027 19.3223 5.88552C19.0465 5.64243 18.6722 5.50207 17.9236 5.22134L12.5618 3.21067C12.3539 3.13271 12.25 3.09373 12.143 3.07827C12.0482 3.06457 11.9518 3.06457 11.857 3.07827C11.75 3.09373 11.6461 3.13271 11.4382 3.21067L6.0764 5.22134C5.3278 5.50207 4.9535 5.64243 4.67766 5.88552C4.43398 6.10027 4.24627 6.37113 4.13076 6.6747C4 7.01833 4 7.41808 4 8.21759V12C4 16.4611 9.45996 19.6937 11.3586 20.683Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                'benefits' => [
                    'Advanced diagnostic imaging and assessment',
                    'Non-surgical treatment options',
                    'Expert surgical intervention when needed',
                    'Comprehensive rehabilitation programs',
                    'Personalized care plans'
                ],
                'main_image' => 'novena/images/service/service-1.jpg',
            ],
            [
                'slug' => 'ankle-fracture',
                'title' => 'Ankle Fracture',
                'description' => 'It is a long established fact that reader will be distracted.',
                'full_description' => 'Ankle fractures require immediate medical attention and expert care. Our orthopedic team specializes in treating all types of ankle fractures, from simple breaks to complex injuries requiring surgical intervention. We provide comprehensive care throughout your recovery journey.',
                'image' => 'novena/images/service/service-2.jpg',
                'alt' => 'Ankle fracture service',
                'icon' => '<svg class="w-12 h-12 text-[#6BA0B8]" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.5 5V4C8.5 2.89543 9.39543 2 10.5 2H13.5C14.6046 2 15.5 2.89543 15.5 4V5" stroke="currentColor" stroke-width="1.5"/><path d="M9 14H15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M9 17H15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><rect x="5" y="5" width="14" height="16" rx="2" stroke="currentColor" stroke-width="1.5"/></svg>',
                'benefits' => [
                    'Immediate expert assessment',
                    'State-of-the-art imaging technology',
                    'Surgical expertise for complex cases',
                    'Post-operative care and monitoring',
                    'Physical therapy and rehabilitation'
                ],
                'main_image' => 'novena/images/service/service-2.jpg',
            ],
            [
                'slug' => 'ligament-sprain',
                'title' => 'Ligament Sprain',
                'description' => 'It is a long established fact that reader will be distracted.',
                'full_description' => 'Ligament sprains can cause significant pain and mobility issues. Our sports medicine and orthopedic specialists provide expert diagnosis and treatment for ligament injuries, helping you return to your active lifestyle safely and effectively.',
                'image' => 'novena/images/service/service-3.jpg',
                'alt' => 'Ligament sprain service',
                'icon' => '<svg class="w-12 h-12 text-[#6BA0B8]" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2L3 7L12 12L21 7L12 2Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M3 17L12 22L21 17" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M3 12L12 17L21 12" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>',
                'benefits' => [
                    'Accurate diagnosis and grading',
                    'RICE protocol implementation',
                    'Physical therapy programs',
                    'Prevention strategies',
                    'Return-to-activity guidance'
                ],
                'main_image' => 'novena/images/service/service-3.jpg',
            ],
            // Services from services section
            [
                'slug' => 'cardiology',
                'title' => 'Cardiology',
                'description' => 'Lorem ipsum dolor sit amet, consetet sadipscing elitr, sed dinonumy eirmod tempor invidunt ut labore et dolore magn.',
                'full_description' => 'Cardiology is a medical specialty that focuses on the diagnosis, treatment, and prevention of heart and cardiovascular system diseases. Our experienced cardiologists provide comprehensive cardiac care including heart health screenings, diagnostic tests, and advanced treatment options.',
                'image' => 'novena/images/service/service-2.jpg',
                'alt' => 'Cardiology service',
                'icon' => 'bi-heart-pulse',
                'benefits' => [
                    'Comprehensive heart health assessments',
                    'Advanced cardiac imaging and diagnostics',
                    'Preventive cardiology programs',
                    'Cardiac rehabilitation services',
                    'Expert treatment for heart conditions'
                ],
                'main_image' => 'novena/images/service/service-2.jpg',
            ],
            [
                'slug' => 'neurology',
                'title' => 'Neurology',
                'description' => 'Lorem ipsum dolor sit amet, consetet sadipscing elitr, sed dinonumy eirmod tempor invidunt ut labore et dolore magn.',
                'full_description' => 'Neurology focuses on the diagnosis and treatment of disorders affecting the nervous system, including the brain, spinal cord, and peripheral nerves. Our neurologists provide expert care for conditions ranging from headaches to complex neurological diseases.',
                'image' => 'novena/images/service/service-6.jpg',
                'alt' => 'Neurology service',
                'icon' => 'bi-cpu',
                'benefits' => [
                    'Comprehensive neurological evaluations',
                    'Advanced neuroimaging and diagnostics',
                    'Treatment for brain and nerve disorders',
                    'Epilepsy and seizure management',
                    'Memory and cognitive assessments'
                ],
                'main_image' => 'novena/images/service/service-6.jpg',
            ],
            [
                'slug' => 'gastroenterology',
                'title' => 'Gastroenterology',
                'description' => 'Lorem ipsum dolor sit amet, consetet sadipscing elitr, sed dinonumy eirmod tempor invidunt ut labore et dolore magn.',
                'full_description' => 'Gastroenterology is the medical specialty focused on the digestive system and its disorders. Our gastroenterologists provide expert care for conditions affecting the esophagus, stomach, intestines, liver, pancreas, and gallbladder.',
                'image' => 'novena/images/service/service-4.jpg',
                'alt' => 'Gastroenterology service',
                'icon' => 'bi-stomach',
                'benefits' => [
                    'Comprehensive digestive health evaluations',
                    'Advanced endoscopic procedures',
                    'Liver disease management',
                    'Colon cancer screening and prevention',
                    'Treatment for GI disorders'
                ],
                'main_image' => 'novena/images/service/service-4.jpg',
            ],
            [
                'slug' => 'orthopedics',
                'title' => 'Orthopedics',
                'description' => 'Lorem ipsum dolor sit amet, consetet sadipscing elitr, sed dinonumy eirmod tempor invidunt ut labore et dolore magn.',
                'full_description' => 'Orthopedics is the medical specialty that focuses on the musculoskeletal system. Our orthopedic specialists treat conditions affecting bones, joints, muscles, ligaments, and tendons, providing both surgical and non-surgical treatment options.',
                'image' => 'novena/images/service/service-1.jpg',
                'alt' => 'Orthopedics service',
                'icon' => 'bi-bone',
                'benefits' => [
                    'Bone and joint injury treatment',
                    'Arthritis and joint replacement',
                    'Sports medicine services',
                    'Spinal surgery and treatment',
                    'Rehabilitation and physical therapy'
                ],
                'main_image' => 'novena/images/service/service-1.jpg',
            ],
            [
                'slug' => 'gynecology',
                'title' => 'Gynecology',
                'description' => 'Lorem ipsum dolor sit amet, consetet sadipscing elitr, sed dinonumy eirmod tempor invidunt ut labore et dolore magn.',
                'full_description' => 'Gynecology focuses on women\'s reproductive health and the care of the female reproductive system. Our gynecologists provide comprehensive women\'s health services including preventive care, screenings, and treatment for various gynecological conditions.',
                'image' => 'novena/images/service/service-8.jpg',
                'alt' => 'Gynecology service',
                'icon' => 'bi-gender-ambiguous',
                'benefits' => [
                    'Comprehensive women\'s health exams',
                    'Pap smears and cancer screenings',
                    'Menstrual disorder treatment',
                    'Contraception counseling',
                    'Menopause management'
                ],
                'main_image' => 'novena/images/service/service-8.jpg',
            ],
            [
                'slug' => 'dental-surgery',
                'title' => 'Dental Surgery',
                'description' => 'Lorem ipsum dolor sit amet, consetet sadipscing elitr, sed dinonumy eirmod tempor invidunt ut labore et dolore magn.',
                'full_description' => 'Dental surgery encompasses various surgical procedures performed in and around the mouth. Our oral and maxillofacial surgeons provide expert care for complex dental issues, extractions, implant placement, and corrective jaw surgery.',
                'image' => 'novena/images/service/service-3.jpg',
                'alt' => 'Dental Surgery service',
                'icon' => 'bi-tooth',
                'benefits' => [
                    'Tooth extractions and oral surgery',
                    'Dental implant placement',
                    'Corrective jaw surgery',
                    'Wisdom tooth removal',
                    'Treatment for oral diseases'
                ],
                'main_image' => 'novena/images/service/service-3.jpg',
            ],
        ];
    }
}

