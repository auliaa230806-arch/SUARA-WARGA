<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComplaintController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $complaint = Complaint::create([
            'user_id' => $request->user()->id,
            'category_id' => $validated['category_id'],
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'lokasi' => $validated['lokasi'],
            'status' => 'pending',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('complaints', 'public');

            $complaint->attachments()->create([
                'file_path' => $path,
                'keterangan' => 'Bukti kerusakan fasilitas umum',
            ]);
        }

        return response()->json([
            'message' => 'Laporan berhasil dikirim',
            'data' => $complaint->load('attachments'),
        ], 201);
    }

    public function updateStatus(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);

        $status = $request->validate([
            'status' => 'required|in:pending,proses,selesai',
        ])['status'];

        if ($status === 'selesai' && !$complaint->responses()->exists()) {
            return response()->json([
                'message' => 'Pengaduan belum memiliki tanggapan',
            ], 422);
        }

        DB::transaction(function () use ($complaint, $status) {
            $statusLama = $complaint->status;

            $complaint->update([
                'status' => $status,
            ]);

            $complaint->logs()->create([
                'status_lama' => $statusLama,
                'status_baru' => $status,
                'waktu' => now(),
            ]);
        });

        return response()->json([
            'message' => 'Status pengaduan berhasil diperbarui',
            'data' => $complaint->fresh()->load('logs'),
        ], 200);

    }

    public function update(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);

        if (
            $complaint->user_id !== $request->user()->id ||
            $complaint->status === 'proses'
        ) {
            return response()->json([
                'message' => 'Laporan tidak dapat diubah',
            ], 403);
        }

        $validated = $request->validate([
            'category_id' => 'sometimes|required|exists:categories,id',
            'judul' => 'sometimes|required|string|max:255',
            'isi' => 'sometimes|required|string',
            'lokasi' => 'sometimes|required|string|max:255',
        ]);

        $complaint->update($validated);

        return response()->json([
            'message' => 'Laporan berhasil diperbarui',
            'data' => $complaint->fresh(),
        ], 200);
    
        //
    }
}
