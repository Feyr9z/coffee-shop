<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function about()
    {
        $team = [
            [
                'name' => 'Tuan Haji',
                'position' => 'Founder',
                'image' => 'images/team/test.jpg',
                'description' => 'With over 15 years of culinary experience.'
            ],
            [
                'name' => 'Irsyad',
                'position' => 'Founder & Head Barista',
                'image' => 'images/team/barista.jpg',
                'description' => 'Certified coffee expert with international experience.'
            ],
            // Add more team members as needed
        ];

        return view('pages.about', compact('team'));
    }

    public function gallery()
    {
        $galleries = [
            [
                'image' => 'images/gallery/coffee1.jpg',
                'title' => 'Our Special Coffee',
                'category' => 'Drinks'
            ],
            [
                'image' => 'images/gallery/interior1.jpg',
                'title' => 'Cozy Interior',
                'category' => 'Interior'
            ],
            // Add more gallery items
        ];

        return view('pages.gallery', compact('galleries'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        // Send email
        Mail::to('noreply@coffeehouse.test')->send(new ContactFormMail($validated));

        return back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }
}
