<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function create(Request $request)
    {
        // user dari middleware auth.userid
        $user = $request->user();

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string'],
            'target_donasi' => ['required', 'integer', 'min:0'],
            'tanggal_kejadian' => ['nullable', 'date'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'string', 'max:255'], // sementara string path dulu
        ]);

        $now = now();

        $campaign = Campaign::create([
            'user_id' => $user->id,
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'target_donasi' => (int) $data['target_donasi'],
            'terkumpul' => 0,
            'tanggal_kejadian' => $data['tanggal_kejadian'] ?? null,
            'lokasi' => $data['lokasi'] ?? null,

            // AI verifikasi nanti
            'risk_level' => 'UNVERIFIED',
            'risk_score' => 0,
            'risk_reasons' => null,

            'thumbnail' => $data['thumbnail'] ?? null,

            // ✅ langsung publish biar simpel
            'status' => 'PUBLISHED',

            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return response()->json([
            'value' => 1,
            'message' => 'Campaign berhasil dibuat!',
            'data' => [
                'id_campaign' => (int) $campaign->id_campaign,
                'status' => $campaign->status,
            ],
        ], 200);
    }

    public function list(Request $request)
    {
        $search = $request->input('search', '');

        $q = Campaign::query()
            ->where('status', 'PUBLISHED'); // ✅ cuma published

        if ($search !== '') {
            $q->where('judul', 'LIKE', '%' . $search . '%');
        }

        $items = $q->orderByDesc('id_campaign')->get([
            'id_campaign',
            'user_id',
            'judul',
            'deskripsi',
            'target_donasi',
            'terkumpul',
            'lokasi',
            'tanggal_kejadian',
            'thumbnail',
            'status',
            'risk_level',
            'risk_score',
            'created_at',
        ]);

        return response()->json([
            'value' => 1,
            'message' => 'Berhasil!',
            'data' => $items,
        ], 200);
    }

    public function detail(Request $request)
    {
        $id = $request->input('id_campaign');

        if (!$id) {
            return response()->json([
                'value' => 0,
                'message' => 'id_campaign wajib dikirim!',
            ], 200);
        }

        $c = Campaign::where('id_campaign', $id)->first();

        if (!$c) {
            return response()->json([
                'value' => 0,
                'message' => 'Campaign tidak ditemukan!',
            ], 200);
        }

        // opsional: kalau kamu mau detail juga cuma untuk PUBLISHED
        // if ($c->status !== 'PUBLISHED') { ... }

        return response()->json([
            'value' => 1,
            'message' => 'Berhasil!',
            'data' => [
                'id_campaign' => (int) $c->id_campaign,
                'user_id' => (int) $c->user_id,
                'judul' => $c->judul,
                'deskripsi' => $c->deskripsi,
                'target_donasi' => (int) $c->target_donasi,
                'terkumpul' => (int) $c->terkumpul,
                'lokasi' => $c->lokasi,
                'tanggal_kejadian' => $c->tanggal_kejadian,
                'thumbnail' => $c->thumbnail,
                'status' => $c->status,
                'risk_level' => $c->risk_level,
                'risk_score' => (int) $c->risk_score,
                'risk_reasons' => $c->risk_reasons,
                'created_at' => $c->created_at,
            ],
        ], 200);
    }
}
