<?php

namespace App\Http\Controllers\Api;

use App\Models\Meeting;
use App\Http\Controllers\Controller;

class MeetingController extends Controller
{
    public function index()
    {
        // 会議情報をすべて取得（必要に応じてページネーションも検討）
        $meetings = Meeting::all();

        return $this->responseJson($meetings);
    }
}
