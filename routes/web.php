<?php

use Illuminate\Support\Facades\Route;
use App\Models\Email;
use Illuminate\Http\Request;

// Show all emails
Route::get('/emails', function () {
    $emails = Email::all(); // get all emails from DB
    return view('emails', compact('emails'));
});

// Add new email
Route::post('/emails', function (Request $request) {

    // Validation: required, email format, unique in database
    $request->validate([
        'email' => 'required|email|unique:emails,email'
    ]);

    // Limit: only 5 emails
    if (Email::count() >= 5) {
        return back()->with('error', 'Cannot add more than 5 emails.');
    }

    // Save email to database
    Email::create([
        'email' => $request->email
    ]);

    return back()->with('success', 'Email added successfully!');
});

// Delete specific email
Route::delete('/emails/{id}', function ($id) {
    Email::findOrFail($id)->delete();
    return back()->with('success', 'Email deleted successfully!');
});