<?php

namespace App\Controllers;

use Leaf\Controller;

class IndexController extends Controller
{
    public function index()
    {
        return $this->view('index');
    }
}
