<?php

namespace App\Controllers;

class Pengaturan extends BaseController
{
    public function index()
    {
        return view('pengaturan', [
            'app_name' => 'TirtaSense IoT',
            'version' => '1.0.0',
        ]);
    }
}
