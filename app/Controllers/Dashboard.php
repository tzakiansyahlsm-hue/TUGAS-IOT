<?php

namespace App\Controllers;

use App\Models\TdsModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $model = new TdsModel();

        $latest = $model->orderBy('id', 'DESC')->first();
        $rows = $model->orderBy('id', 'DESC')->findAll(10);

        return view('dashboard', [
            'latest' => $latest,
            'rows'   => $rows,
        ]);
    }
}
