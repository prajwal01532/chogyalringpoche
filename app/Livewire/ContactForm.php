<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Log;

class ContactForm extends Component
{
    public $name = '';
    public $email = '';
    public $subject = '';
    public $message = '';
    
    public $successMessage = null;

    protected $rules = [
        'name' => 'required|string|min:2|max:100',
        'email' => 'required|email',
        'subject' => 'required|string|min:3|max:150',
        'message' => 'required|string|min:10|max:2000',
    ];

    protected $messages = [
        'name.required' => 'Please enter your name.',
        'email.required' => 'We need your email address to get back to you.',
        'email.email' => 'Please enter a valid email address.',
        'subject.required' => 'Please provide a subject.',
        'message.required' => 'Please write your message.',
        'message.min' => 'Your message should be at least 10 characters long.',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function submitForm()
    {
        $validatedData = $this->validate();

        // Save message to database
        $contactMessage = \App\Models\ContactMessage::create($validatedData);

        // Send email to administrator
        try {
            $toAddress = env('CONTACT_FORM_TO_ADDRESS', config('mail.from.address', 'hello@example.com'));
            \Illuminate\Support\Facades\Mail::to($toAddress)->send(new \App\Mail\ContactMessageMail($contactMessage));
        } catch (\Exception $e) {
            Log::error('Failed to send contact message email: ' . $e->getMessage());
        }

        // Log the submission details
        Log::info('Contact form submission received', $validatedData);

        $this->successMessage = 'Thank you, ' . $this->name . '! Your message has been sent successfully. We will get back to you soon.';
        
        $this->reset(['name', 'email', 'subject', 'message']);
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
