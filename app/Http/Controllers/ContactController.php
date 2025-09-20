<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    // public function showForm()
    // {
    //     return view('contact');
    // }

    public function submitForm(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'prenom' => 'required|string|max:100',
            'nom' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'telephone' => 'nullable|string|max:20',
            'sujet' => 'required|string|max:100',
            'message' => 'required|string|max:2000',
            'rgpd' => 'required|accepted'
        ], [
            'rgpd.required' => 'Vous devez accepter la politique de confidentialité',
            'rgpd.accepted' => 'Vous devez accepter la politique de confidentialité'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Contact::create([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'sujet' => $request->sujet,
            'message' => $request->message,
            'consentement_rgpd' => (bool)$request->rgpd
        ]);

        return redirect()->back()
            ->with('success', 'Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.');
    }
}
