<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // 会議室一覧取得API
    public function index()
    {
        $rooms = Room::all();
        return $this->responseJson(['rooms' => $rooms]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'capacity' => 'required|integer|min:1',
            'location' => 'required|string|max:255', // 追加
        ]);

        $room = Room::create($validated);

        return $this->responseJson([
            'message' => '会議室を登録しました。',
            'room' => $room,
        ]);
    }

    // 会議室情報更新
    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'location' => 'required|string|max:255',
        ]);

        $room->update($validated);

        return response()->json([
            'message' => '会議室を更新しました。',
            'room' => $room,
        ]);
    }

    // 会議室削除
    public function destroy(Room $room)
    {
        $room->delete();

        return response()->json([
            'message' => '会議室を削除しました。',
        ]);
    }
}