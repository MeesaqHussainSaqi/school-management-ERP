<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BaseController extends Controller
{
    protected function getCampusIdFromToken(Request $request)
    {
        return $request->user()->currentAccessToken()->abilities['campus_id'] ?? null;
    }
}