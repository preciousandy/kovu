<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormSubmitted;
use App\Mail\FreeGuideDelivery;
use App\Mail\FreeGuideRequested;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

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
                'note' => 'Soft posture, lifted paw or gentle cheek rub, and calm heart-rate rhythm signal a polite request for attention, food, or play.',
            ],
            [
                'key' => 'play',
                'name' => "LET'S PLAY",
                'subtitle' => 'Playful, excited',
                'confidence' => '94%',
                'percent' => 94,
                'tone' => 'play',
                'note' => 'Dog play-bows or cat pounce crouches paired with upbeat movement cadence and joyful arousal — time for fetch, chase, or wand toys!',
            ],
            [
                'key' => 'like',
                'name' => 'I LIKE YOU',
                'subtitle' => 'Friendly, affectionate',
                'confidence' => '91%',
                'percent' => 91,
                'tone' => 'calm',
                'note' => 'Loose, wiggly gait in dogs or slow-blink, purring warmth in cats with steady heart-rate variability indicate deep trust and affection.',
            ],
            [
                'key' => 'scared',
                'name' => 'SCARED',
                'subtitle' => 'Anxious, nervous',
                'confidence' => '95%',
                'percent' => 95,
                'tone' => 'stress',
                'note' => 'Crouched posture, freeze spikes, hiding tendencies, and rapid breathing alert you immediately so you can comfort your pet or remove triggers.',
            ],
            [
                'key' => 'alert',
                'name' => 'ALERT',
                'subtitle' => 'Focused, watchful',
                'confidence' => '93%',
                'percent' => 93,
                'tone' => 'alert',
                'note' => 'Forward weight shift, fixed head orientation, and heightened vigilance — your dog or cat noticed something new in the environment.',
            ],
            [
                'key' => 'defensive',
                'name' => 'DEFENSIVE',
                'subtitle' => 'Uncomfortable, threatened',
                'confidence' => '94%',
                'percent' => 94,
                'tone' => 'stress',
                'note' => 'Micro-tension signatures, arched posture, or defensive stance detected early — gives you a crucial window to create calm space safely.',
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
                'note' => 'Deep resting rhythm, relaxed muscle tone, and calm breathing confirm your dog or cat feels completely safe and content.',
            ],
            [
                'key' => 'space',
                'name' => 'NEEDS SPACE',
                'subtitle' => 'Overwhelmed, avoiding',
                'confidence' => '92%',
                'percent' => 92,
                'tone' => 'stress',
                'note' => 'Avoidance micro-movements, tail flicks, and rising stress index tell you your pet is socially saturated and needs a quiet break.',
            ],
        ];
    }

    private function packagesData(): array
    {
        return [
            [
                'id' => 'kovu-collar',
                'tag' => 'MOST POPULAR · DOGS & CATS',
                'title' => 'KovuPet Smart Pet Collar',
                'image' => '/img/5807837047933309625.jpg',
                'summary' => 'Our flagship lightweight AI smart collar for dogs and cats — featuring IP68 waterproofing, heart-rate & body-temp monitoring, breakaway cat strap option, and real-time 9-emotion decoding.',
                'best_for' => 'Everyday dog and cat parents who want instant emotional clarity and daily wellness summaries.',
                'includes' => 'KovuPet Smart Collar (Cat Breakaway or Dog S/M/L), magnetic fast charger, free iOS & Android app, 3-month Pro AI trial.',
                'outcome' => 'Know how your dog or cat feels within seconds — on walks, at home, or while you are away.',
            ],
            [
                'id' => 'kovu-pro-bundle',
                'tag' => 'BEST VALUE',
                'title' => 'KovuPet Collar + 1-Year Pro AI',
                'image' => '/img/5807837047933309628.jpg',
                'summary' => 'Pair the KovuPet Smart Collar with a full year of deep behavioural trend analytics, trigger heatmaps, and personalised canine & feline insights.',
                'best_for' => 'Sensitive, anxious, or rescue dogs and cats who benefit from long-term trigger & stress trend tracking.',
                'includes' => 'KovuPet Smart Collar, 12 months KovuPet Pro AI insights, vet-ready PDF wellness reports, priority support.',
                'outcome' => 'Spot hidden feline stress or canine anxiety patterns weeks earlier and share objective data with your vet.',
            ],
            [
                'id' => 'family-pack',
                'tag' => 'MULTI-PET PACK',
                'title' => 'Dog & Cat Multi-Pet Pack (2 Collars)',
                'image' => '/images/kovu-dog-cat.jpg',
                'summary' => 'Track two pets side by side in one unified KovuPet app dashboard — mix and match dog and cat sizes to see how their moods influence each other all day.',
                'best_for' => 'Multi-pet households with dogs, cats, or both managing play energy, territory tension, or introducing a new pet.',
                'includes' => '2× KovuPet Smart Collars (any mix of Cat Breakaway & Dog S/M/L), dual charging dock, shared family app access.',
                'outcome' => 'Harmony at home with clear visibility into when play is fun versus when one pet needs space.',
            ],
            [
                'id' => 'clinic-bundle',
                'tag' => 'PRO & CLINICS',
                'title' => 'KovuPet Vet & Behaviourist Bundle',
                'image' => '/images/kovu-cat.jpg',
                'summary' => 'Built for veterinarians, certified pet behaviourists, and fear-free clinics monitoring canine and feline patients with clinical precision.',
                'best_for' => 'Vet clinics, dog & cat behaviourists, boarding facilities, and animal shelters.',
                'includes' => '3× KovuPet Smart Collars (dog & cat straps), multi-patient Pro dashboard, CSV/PDF behaviour exports, dedicated onboarding.',
                'outcome' => 'Deliver measurable, science-backed emotional wellness reports that pet parents can see and trust.',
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
            'pet_name' => 'required|string|max:80',
            'email' => 'required|email|max:120',
            'goal' => 'required|string|max:100',
        ]);

        try {
            // Notify info@kovupet.com of the new Free Guide lead
            Mail::to('info@kovupet.com')->send(new FreeGuideRequested($validated));

            // Deliver the 9-Emotions Pet Body Language Guide directly to the user
            Mail::to($validated['email'])->send(new FreeGuideDelivery($validated, $this->emotionsData()));
        } catch (Throwable $e) {
            Log::error('Free guide email failed: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('lead_error', 'We could not send your guide right now. Please email info@kovupet.com and we will send it right over.');
        }

        return back()->with(
            'lead_success',
            "Thanks, {$validated['first_name']}! We've sent the Free Dog & Cat Body Language Guide for {$validated['pet_name']} to {$validated['email']}."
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

        try {
            Mail::to('info@kovupet.com')->send(new ContactFormSubmitted($validated));
        } catch (Throwable $e) {
            Log::error('Contact form email failed: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('contact_error', 'We could not send your message right now. Please email us directly at info@kovupet.com or call +44 7301546119.');
        }

        return back()->with(
            'contact_success',
            "Thank you, {$validated['name']}! Your message has been sent to our KovuPet team and we'll reply to {$validated['email']} within 1 business day."
        );
    }
}
