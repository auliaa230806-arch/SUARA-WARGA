<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Response;
use Illuminate\Http\Request;

class ResponseController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'complaint_id' => 'required|exists:complaints,id',
            'isi_tanggapan' => 'required|string',
        ]);

        $response = Response::create([
            'complaint_id' => $validated['complaint_id'],
            'user_id' => $request->user()->id,
            'isi_tanggapan' => $validated['isi_tanggapan'],
        ]);

        return response()->json([
            'message' => 'Tanggapan berhasil disimpan',
            'data' => $response,
        ], 201);
    }
}
