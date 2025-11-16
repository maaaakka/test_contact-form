<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;


class TestContactController extends Controller
{
    public function index()
    {
        return view('index');
    }

    // public function confirm(Request $request)
    public function confirm(ContactRequest $request)
    {
        $contact = $request->only(['first_name', 'last_name', 'gender', 'email', 'tel', 'address', 'building', 'content', 'detail']);
        return view('confirm', ['contact' => $contact]);
    }
    // public function store(Request $request)
    public function store(ContactRequest $request)
{
    {
        $contact = $request->only(['first_name', 'last_name', 'gender', 'email', 'tel', 'address', 'building', 'content', 'detail']);
        Contact::create($contact);
        return view('thanks');
    }
}
}