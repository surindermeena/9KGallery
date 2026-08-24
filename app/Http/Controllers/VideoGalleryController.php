<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VideoGalleryController extends Controller
{
    public function index()
    {
        $results = DB::table('youtube_ids')->orderBy('id')->paginate(24);
        return view('index', compact('results'));
    }
}
