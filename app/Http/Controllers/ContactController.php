<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use App\Mail\ContactMessageCreated;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $successMessage = 'Votre message a bien été envoyé ! Je vous répondrai dans les plus brefs délais.';

        // Pot de miel anti-bot : un humain ne remplit jamais ce champ caché.
        if ($request->filled('website')) {
            return back()->with('success', $successMessage);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $message = ContactMessage::create($validated);

        try {
            Mail::to('daocheick383@gmail.com')->send(new ContactMessageCreated($message));
        } catch (\Exception $e) {
            Log::error('Échec de l\'envoi du mail de contact', [
                'contact_message_id' => $message->id,
                'exception' => $e,
            ]);

            return back()->with('error', 'Une erreur est survenue lors de l\'envoi de votre message. Veuillez réessayer plus tard.');
        }

        return back()->with('success', $successMessage);
    }
}
