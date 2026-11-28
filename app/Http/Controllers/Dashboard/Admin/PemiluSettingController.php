<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Services\PemiluSettingService;
use Illuminate\Http\Request;

class PemiluSettingController extends Controller
{
    protected PemiluSettingService $pemiluSettingService;

    public function __construct(PemiluSettingService $pemiluSettingService)
    {
        $this->pemiluSettingService = $pemiluSettingService;
    }

    /**
     * Display Pemilu settings form.
     */
    public function index()
    {
        $settings = $this->pemiluSettingService->getSettings();

        return view('dashboard.admin.pemilu-settings.index', compact('settings'));
    }

    /**
     * Update Pemilu settings.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'tahun' => 'required|digits:4',
            'tema' => 'required|string|max:500',
            'campaign' => 'required|date',
            'start' => 'required|date|after_or_equal:campaign',
            'end' => 'required|date|after:start',
        ], [
            'tahun.required' => 'Tahun Pemilu harus diisi.',
            'tahun.digits' => 'Tahun Pemilu harus terdiri dari 4 digit angka.',
            'tema.required' => 'Tema Pemilu harus diisi.',
            'campaign.required' => 'Jadwal mulai kampanye harus diisi.',
            'start.required' => 'Jadwal mulai voting harus diisi.',
            'start.after_or_equal' => 'Jadwal mulai voting tidak boleh sebelum jadwal kampanye.',
            'end.required' => 'Jadwal selesai voting harus diisi.',
            'end.after' => 'Jadwal selesai voting harus setelah jadwal mulai voting.',
        ]);

        try {
            $this->pemiluSettingService->updateSettings($validated);

            return redirect()->route('dashboard.admin.pemilu-settings.index')->with([
                'type' => 'success',
                'message' => 'Pengaturan Pemilu berhasil diperbarui.',
            ]);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()->withInput()->with([
                'type' => 'danger',
                'message' => 'Pengaturan Pemilu gagal disimpan. Terjadi kesalahan pada sistem.',
            ]);
        }
    }
}
