<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ErrorController extends Controller
{
    public function show(string $type)
    {
        $errors = [
            'menu-habis' => [
                'title' => 'Menu Sedang Habis',
                'message' => 'Maaf, menu yang kamu pilih sedang habis. Silakan pilih menu lainnya.',
                'icon' => 'package-x',
                'buttonText' => 'KEMBALI KE MENU',
            ],

            'pesanan-gagal' => [
                'title' => 'Pesanan Gagal',
                'message' => 'Pesanan gagal diproses. Silakan coba kembali.',
                'icon' => 'circle-alert',
                'buttonText' => 'KEMBALI KE MENU',
            ],
        ];

        abort_unless(isset($errors[$type]), 404);

        return view('errors.screen', [
            'title' => $errors[$type]['title'],
            'message' => $errors[$type]['message'],
            'icon' => $errors[$type]['icon'],
            'buttonText' => $errors[$type]['buttonText'],
            'buttonUrl' => route('products.index'),
        ]);
    }
}