<?php

namespace App\Http\Controllers;

class SettingsController extends Controller
{
    public function index()
    {
        $membres = [
            ['initiales' => 'JD', 'nom' => 'Jean Dupont',   'email' => 'jean@agence.com',  'admin' => true],
            ['initiales' => 'MC', 'nom' => 'Marie Courbois', 'email' => 'marie@agence.com', 'admin' => false],
        ];

        return view('settings', compact('membres'));
    }
}