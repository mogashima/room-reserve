<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function responseJson($data, int $status = 200, array $headers = [], int $options = JSON_UNESCAPED_UNICODE)
    {
        return response()->json($data, $status, $headers, $options);
    }
}
