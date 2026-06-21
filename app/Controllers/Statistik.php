<?php

namespace App\Controllers;

use App\Models\TdsModel;

class Statistik extends BaseController
{
    public function index()
    {
        $model = new TdsModel();
        
        $all_rows = $model->findAll();
        
        $baik_count = $model->where('status', 'Baik')->countAllResults();
        $sedang_count = $model->where('status', 'Sedang')->countAllResults();
        $buruk_count = $model->where('status', 'Buruk')->countAllResults();
        
        $values = array_column($all_rows, 'nilai_tds');
        $average = !empty($values) ? array_sum($values) / count($values) : 0;
        $min = !empty($values) ? min($values) : 0;
        $max = !empty($values) ? max($values) : 0;

        return view('statistik', [
            'baik_count'  => $baik_count,
            'sedang_count' => $sedang_count,
            'buruk_count' => $buruk_count,
            'total'       => count($all_rows),
            'average'     => round($average, 2),
            'min'         => $min,
            'max'         => $max,
        ]);
    }
}
