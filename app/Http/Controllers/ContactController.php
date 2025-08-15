<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $contacts = Contact::all();  // paginate هنشيل دي عشان نقدر نعمل 
        $contacts = Contact::where('user_id',Auth::user()->id)->paginate( 3);
        return view('contact_list', compact('contacts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:contacts,email',
            'phone' => 'required'
        ]);
        // Contact::create($request->all()); // دي اتغيرت عشان حطيت auth
        $contact = new Contact;
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->phone = $request->phone;
        $contact->user_id = Auth::user()->id;
        $contact->save();
        return redirect()->route('contacts.index')->with('success', 'Contact added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // لازم اجيب row الهعدل عليه 
        $contact = Contact::findOrFail($id);
        return view('Edit_Contact', compact('contact'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:contacts,email,' . $id,
            'phone' => 'required'
        ]);

        $contact = Contact::findOrFail($id);
        $contact->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone
        ]);
        // back هيرحع علي نفس الصفحه عشان الرساله تتعرض
        return back()->with('success', 'Contact Update successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();
        // back هيرحع علي نفس الصفحه عشان الرساله تتعرض
        return back()->with('fail', 'Contact Delete successfully.');
    }
}
