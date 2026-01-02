<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index($id)
    {
        return 'Hello Sridhar with ID :' . $id .'';
    }
}
