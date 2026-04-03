<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Mail\ContactReceived;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactPublicController extends Controller
{
    public function index()
    {
        return view('public.pages.contact');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        $contact = Contact::create($data);
        Mail::to(config('mail.from.address'))->queue(new ContactReceived($contact));

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => __('contact.success')]);
        }

        return back()->with('success', __('contact.success'));
    }
}
