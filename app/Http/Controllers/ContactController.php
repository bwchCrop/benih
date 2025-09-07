<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
            'message' => 'required',
            'g-recaptcha-response' => 'required|recaptchav3:contact,0.5'
        ]);

        try {
            Message::create($validatedData);
        } catch (\Throwable $th) {
            throw $th;
        }


        return redirect()->back()->withSuccess(
            [
                'submitted'
            ]
        );
    }
}
