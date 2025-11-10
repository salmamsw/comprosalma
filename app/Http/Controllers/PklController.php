<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PklController extends Controller
{
    public function index()
    {
        $pkl1 = ['name' => 'Salma mulya sri wahyuni',  'email' => 'salmasw@gmail.com'];
        $pkl2 = ['name' => 'Anggi rianna hutasuhut',  'email' => 'anggi@gmail.com'];
        $pkl3 = ['name' => 'Arief muhammad akbar',  'email' => 'arief@gmail.com'];
        $pkl4 = ['name' => 'Zidan putra adhitya',  'email' => 'zidan@gmail.com'];
        $pkl5 = ['name' => 'Silma sintia',   'email' =>'silma@gmail.com'];
        $pkl6 = ['name' => 'Putri agnia',  'email' => 'putri@gmail.com'];
        $pkl7 = ['name' => 'Syaifa putria janati', 'email' => 'syaifa@gmail.com'];

        return view('pkl.index', compact(
            'pkl1','pkl2','pkl3',
            'pkl4','pkl5','pkl6','pkl7'
        ));
    }
}