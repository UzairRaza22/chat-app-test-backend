<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTestMessageRequest;
use App\Http\Resources\TestMessageResource;
use App\Models\Testing;

class TestMessageController extends Controller
{
    public function store(StoreTestMessageRequest $request)
    {
        $message = Testing::create([
            'text'       => $request->text,
            'sender_id'  => $request->sender_id,
            'created_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Message created successfully.',
            'data'    => new TestMessageResource($message),
        ], 201);
    }
}