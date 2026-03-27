<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Enregistrement dans la base
        Contact::create($request->only('name', 'email', 'subject', 'message'));

        // Retour avec message de succès
        return redirect()->back()->with('success', 'Message envoyé avec succès !');
    }
}
