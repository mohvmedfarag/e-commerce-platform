<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:contacts');
    }

    public function index()
    {
        $contacts = Contact::latest()->paginate(10);
        return view('dashboard.contacts.index', compact('contacts'));
    }
}
