<?php

namespace App\Controllers;

use App\Models\TdsModel;

class Laporan extends BaseController
{
    public function index()
    {
        $model = new TdsModel();
        $rows = $model->orderBy('id', 'DESC')->findAll();

        return view('laporan', [
            'rows' => $rows,
            'total' => count($rows),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
