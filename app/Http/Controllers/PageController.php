<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    private function emotionsData(): array
    {
        return [
            [
                'key' => 'please',
                'name' => 'PLEASE',
                'subtitle' => 'Gentle, polite request',
                'confidence' => '92%',
                'percent' => 92,
                'tone' => 'calm',
                'note' => 'Soft posture, lifted paw, and calm heart-rate rhythm signal a polite request for attention, a treat, or going outside.',
            ],
            [
                'key' => 'play',
                'name' => "LET'S PLAY",
                'subtitle' => 'Playful, excited',
                'confidence' => '94%',
                'percent' => 94,
                'tone' => 'play',
                'note' => 'Play-bow motion pattern paired with upbeat tail cadence and elevated joyful arousal — time for fetch or tug!',
            ],
            [
                'key' => 'like',
                'name' => 'I LIKE YOU',
                'subtitle' => 'Friendly, affectionate',
                'confidence' => '91%',
                'percent' => 91,
                'tone' => 'calm',
                'note' => 'Loose, wiggly gait and steady parasympathetic heart-rate variability indicate warmth, trust, and social bonding.',
            ],
            [
                'key' => 'scared',
                'name' => 'SCARED',
                'subtitle' => 'Anxious, nervous',
                'confidence' => '95%',
                'percent' => 95,
                'tone' => 'stress',
                'note' => 'Low crouched posture, stillness spikes, and rapid breathing alert you immediately so you can comfort or move away from triggers.',
            ],
            [
                'key' => 'alert',
                'name' => 'ALERT',
                'subtitle' => 'Focused, watchful',
                'confidence' => '93%',
                'percent' => 93,
                'tone' => 'alert',
                'note' => 'Forward weight shift, fixed head orientation, and heightened vigilance — your dog noticed something new in the environment.',
            ],
            [
                'key' => 'defensive',
                'name' => 'DEFENSIVE',
                'subtitle' => 'Uncomfortable, threatened',
                'confidence' => '94%',
                'percent' => 94,
                'tone' => 'stress',
                'note' => 'Micro-tension signatures and defensive stance detected early — gives you a crucial window to create distance safely.',
            ],
            [
                'key' => 'destress',
                'name' => 'DE-STRESS',
                'subtitle' => 'Calming down, relaxing',
                'confidence' => '90%',
                'percent' => 90,
                'tone' => 'play',
                'note' => 'Heart rate is steadily returning to baseline after excitement or stress — great proof your decompression routine is working.',
            ],
            [
                'key' => 'comfortable',
                'name' => 'COMFORTABLE',
                'subtitle' => 'Relaxed, content',
                'confidence' => '93%',
                'percent' => 93,
                'tone' => 'calm',
                'note' => 'Deep resting rhythm, relaxed muscle tone, and calm breathing confirm your dog feels completely safe and content.',
            ],
            [
                'key' => 'space',
                'name' => 'NEEDS SPACE',
                'subtitle' => 'Overwhelmed, avoiding',
                'confidence' => '92%',
                'percent' => 92,
                'tone' => 'stress',
                'note' => 'Avoidance micro-movements and rising stress index tell you your dog is socially saturated and needs a quiet break.',
            ],
        ];
    }

    private function packagesData(): array
    {
        return [
            [
                'id' => 'kovu-collar',
                'tag' => 'MOST POPULAR',
                'title' => 'KOVU Smart Collar',
                'price' => '$199',
                'image' => '/img/5807837047933309625.jpg',
                'summary' => 'Our flagship lightweight AI smart collar with IP68 waterproofing, heart-rate & body-temp monitoring, and real-time 9-emotion decoding.',
                'best_for' => 'Everyday dog parents who want instant emotional clarity and daily wellness summaries.',
                'includes' => 'KOVU Smart Collar (S / M / L), magnetic fast charger, free iOS & Android app, 3-month Pro AI trial.',
                'outcome' => 'Know how your dog feels within seconds — on walks, at home, or while you are away.',
            ],
            [
                'id' => 'kovu-pro-bundle',
                'tag' => 'BEST VALUE',
                'title' => 'KOVU Collar + 1-Year Pro AI',
                'price' => '$279',
                'image' => '/img/5807837047933309628.jpg',
                'summary' => 'Pair the KOVU Smart Collar with a full year of deep behavioural trend analytics, trigger heatmaps, and personalised insights.',
                'best_for' => 'Reactive, rescue, or sensitive dogs who benefit from long-term trigger & stress trend tracking.',
                'includes' => 'KOVU Smart Collar, 12 months KOVU Pro AI insights, vet-ready PDF wellness reports, priority support.',
                'outcome' => 'Spot anxiety patterns weeks earlier and share objective emotional data with your trainer or vet.',
            ],
            [
                'id' => 'family-pack',
                'tag' => 'SAVE $39',
                'title' => 'Multi-Dog Family Pack (2 Collars)',
                'price' => '$359',
                'image' => '/img/5807837047933309627.jpg',
                'summary' => 'Track two dogs side by side in one unified KOVU app dashboard — see how their moods influence each other all day.',
                'best_for' => 'Multi-dog households managing play energy, resource tension, or introducing a new pup.',
                'includes' => '2× KOVU Smart Collars (mix & match sizes), dual charging dock, shared family app access.',
                'outcome' => 'Harmony at home with clear visibility into when play is fun versus when one dog needs space.',
            ],
            [
                'id' => 'clinic-bundle',
                'tag' => 'PRO & CLINICS',
                'title' => 'KOVU Trainer & Vet Bundle',
                'price' => '$549',
                'image' => '/img/5807837047933309629.jpg',
                'summary' => 'Built for certified dog trainers, behaviourists, and veterinary clinics monitoring multiple client dogs with clinical precision.',
                'best_for' => 'Dog trainers, board-and-train facilities, shelters, and fear-free veterinary practices.',
                'includes' => '3× KOVU Smart Collars, multi-client Pro dashboard, CSV/PDF behaviour exports, dedicated onboarding.',
                'outcome' => 'Deliver measurable, science-backed emotional progress reports that clients can see and trust.',
            ],
        ];
    }

    public function home()
    {
        return view('pages.home', [
            'emotions' => $this->emotionsData(),
            'packages' => $this->packagesData(),
        ]);
    }

    public function about()
    {
        return view('pages.about');
    }

    public function collar()
    {
        return view('pages.collar', [
            'packages' => $this->packagesData(),
        ]);
    }

    public function emotions()
    {
        return view('pages.emotions', [
            'emotions' => $this->emotionsData(),
        ]);
    }

    public function faq()
    {
        return view('pages.faq');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function submitLead(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:80',
            'dog_name' => 'required|string|max:80',
            'email' => 'required|email|max:120',
            'goal' => 'required|string|max:100',
        ]);

        return back()->with(
            'lead_success',
            "Thanks, {$validated['first_name']}! We've sent the Free Dog Body Language Guide & \$25 KOVU welcome code for {$validated['dog_name']} to {$validated['email']}."
        );
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:120',
            'topic' => 'required|string|max:100',
            'message' => 'required|string|min:10|max:2000',
        ]);

        return back()->with(
            'contact_success',
            "Thank you, {$validated['name']}! Our KOVU care team received your message and will reply to {$validated['email']} within 1 business day."
        );
    }
}

