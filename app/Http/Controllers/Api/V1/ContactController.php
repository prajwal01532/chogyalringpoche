<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessageMail;
use App\Models\ContactMessage;
use App\Models\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

/**
 * Contact page (App\Livewire\Contact + livewire/contact.blade.php) and the contact form
 * (App\Livewire\ContactForm + livewire/contact-form.blade.php).
 */
class ContactController extends Controller
{
    /** Same as ContactForm::$rules */
    private const RULES = [
        'name' => 'required|string|min:2|max:100',
        'email' => 'required|email',
        'subject' => 'required|string|min:3|max:150',
        'message' => 'required|string|min:10|max:2000',
    ];

    /** Same as ContactForm::$messages */
    private const MESSAGES = [
        'name.required' => 'Please enter your name.',
        'email.required' => 'We need your email address to get back to you.',
        'email.email' => 'Please enter a valid email address.',
        'subject.required' => 'Please provide a subject.',
        'message.required' => 'Please write your message.',
        'message.min' => 'Your message should be at least 10 characters long.',
    ];

    /** GET /api/v1/pages/contact */
    public function page()
    {
        $settings = SiteContent::getAllSettings();

        $g = function ($key, $default = null) use ($settings) {
            $transKey = "site.contact_page.{$key}";
            if (App::getLocale() === 'zh' && Lang::has($transKey)) {
                return __($transKey);
            }

            return $settings[$key] ?? $default;
        };

        $s = [
            'hero_title' => $g('hero_title', __('site.contact_page.hero_title')),
            'hero_title_italic' => $g('hero_title_italic', __('site.contact_page.hero_title_italic')),
            'hero_desc' => $g('hero_desc', __('site.contact_page.hero_desc')),
            'hero_quote' => $g('hero_quote', __('site.contact_page.hero_quote')),
            'hero_quote_author' => $g('hero_quote_author', __('site.contact_page.hero_quote_author')),
            // null → /images/chogyal-rinpoche-compassion.png (frontend copy of public/images)
            'contact_hero_image' => $g('contact_hero_image'),
            'form_badge' => $g('form_badge', __('site.contact_page.form_badge')),
            'form_heading' => $g('form_heading', __('site.contact_page.form_heading')),
            'form_desc' => $g('form_desc', __('site.contact_page.form_desc')),
            'hubs_title' => $g('hubs_title', __('site.contact_page.hubs_title')),
            'note_badge' => $g('note_badge', __('site.contact_page.note_badge')),
            'note_text' => $g('note_text', __('site.contact_page.note_text')),
            'bases_badge' => $g('bases_badge', __('site.contact_page.bases_badge')),
            'bases_title' => $g('bases_title', __('site.contact_page.bases_title')),
        ];

        $hubEmails = [1 => 'info@chogyalrinpoche.org', 2 => 'office@biainstitute.org', 3 => 'media@chogyalrinpoche.org', 4 => 'sertshang@biainstitute.org'];
        $hubs = [];
        foreach ($hubEmails as $i => $email) {
            $hubs[] = [
                'title' => $g("hub_{$i}_title", __("site.contact_page.hubs.{$i}.title")),
                'desc' => $g("hub_{$i}_desc", __("site.contact_page.hubs.{$i}.desc")),
                'email' => $g("hub_{$i}_email", $email),
            ];
        }

        $bases = [];
        foreach ([1, 2, 3] as $i) {
            $bases[] = [
                'image' => $g("base_{$i}_image"), // null → frontend default image
                'country' => $g("base_{$i}_country", __("site.contact_page.bases.{$i}.country")),
                'city' => $g("base_{$i}_city", __("site.contact_page.bases.{$i}.city")),
                'address' => $g("base_{$i}_address", __("site.contact_page.bases.{$i}.address")), // HTML ({!! !!})
            ];
        }

        return response()->json(['settings' => $s, 'hubs' => $hubs, 'bases' => $bases]);
    }

    /**
     * POST /api/v1/contact/validate {field, value} — ContactForm::updated() → validateOnly($field)
     * (wire:model.blur). 422 with the same messages, or {ok: true}.
     */
    public function validateField(Request $request)
    {
        $field = (string) $request->input('field');
        if (!array_key_exists($field, self::RULES)) {
            abort(422, 'Unknown field.');
        }

        Validator::make([$field => $request->input('value', '')], [$field => self::RULES[$field]], self::MESSAGES)->validate();

        return response()->json(['ok' => true]);
    }

    /** POST /api/v1/contact — ContactForm::submitForm() */
    public function store(Request $request)
    {
        $data = [];
        foreach (array_keys(self::RULES) as $field) {
            $data[$field] = $request->input($field, '');
        }
        $validatedData = Validator::make($data, self::RULES, self::MESSAGES)->validate();

        // Save message to database
        $contactMessage = ContactMessage::create($validatedData);

        // Send email to administrator
        try {
            $toAddress = env('CONTACT_FORM_TO_ADDRESS', config('mail.from.address', 'hello@example.com'));
            Mail::to($toAddress)->send(new ContactMessageMail($contactMessage));
        } catch (\Exception $e) {
            Log::error('Failed to send contact message email: ' . $e->getMessage());
        }

        // Log the submission details
        Log::info('Contact form submission received', $validatedData);

        return response()->json([
            'success_message' => 'Thank you, ' . $validatedData['name'] . '! Your message has been sent successfully. We will get back to you soon.',
        ]);
    }
}
