<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class TestController
{
    //

    public function ping(Request $request)
    {
        return response()->json(['message' => 'pong'], 200);
    }
}
