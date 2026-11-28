<?php

namespace App\Http\Controllers\Frontpage;

use App\Http\Controllers\Controller;
use App\Models\PemiluCandidate;
use App\Models\PemiluVote;
use App\Services\PemiluSettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Repositories\PemiluVoteRepository;
use App\Repositories\PemiluCandidateRepository;

class PemiluController extends Controller
{
    protected $pemiluVoteRepository; 
    protected $pemiluCandidateRepository;
    protected PemiluSettingService $pemiluSettingService;

    public function __construct()
    {
        $this->pemiluVoteRepository = new PemiluVoteRepository;
        $this->pemiluCandidateRepository = new PemiluCandidateRepository;
        $this->pemiluSettingService = app(PemiluSettingService::class);
    }

    public function showPemilu()
    {
        $candidates = $this->pemiluCandidateRepository->get();
        $settings = $this->pemiluSettingService->getSettings();
        $tahun = $settings['tahun'];
        $tema = $settings['tema'];

        return view('frontpage.modules.pemilu-index', compact('candidates', 'tahun', 'tema'));
    }

    public function votePemilu()
    {
        $candidates = $this->pemiluCandidateRepository->get();
        $tahun = $this->pemiluSettingService->getSettings()['tahun'];

        return view('frontpage.modules.pemilu-vote', compact('candidates', 'tahun'));
    }

    public function infoPemilu()
    {
        $tahun = $this->pemiluSettingService->getSettings()['tahun'];

        return view('frontpage.modules.pemilu-info', compact('tahun'));
    }

    public function vote(Request $request)
{

    // Validate the request data
    $messages = [
        'nim.required' => 'NIM harus diisi.',
        'nim.digits' => 'NIM harus terdiri dari 12 digit angka.',
        'token.required' => 'Token harus diisi.',
        'candidate_id.required' => 'Anda harus memilih seorang kandidat.',
    ];

    // Validate the request data
    $validator = \Validator::make($request->all(), [
        'nim' => 'required|digits:12',  // NIM must be exactly 12 digits
        'token' => 'required|string|max:255',
        'candidate_id' => 'required|integer',
    ], $messages);

    // If validation fails, redirect back with errors
    if ($validator->fails()) {
        return redirect()->back()->with([
            'type' => 'error',
            'message' => $validator->errors()->first() // Use the first error message
        ])->withInput();
    }
    
    $candidate = PemiluCandidate::find($request->candidate_id);
    if (!$candidate) {
        return redirect()->back()->with([
            'type' => 'error',
            'message' => 'Kandidat yang Anda pilih tidak ditemukan, silahkan hubungi panitia bila ada kesalahan.'
        ])->withInput();
    }

    $errorMessage = DB::transaction(function () use ($request) {
        $voter = PemiluVote::where('nim', $request->nim)->lockForUpdate()->first();
        if (!$voter) {
            return 'NIM anda belum terdaftar, silahkan hubungi panitia bila ada kesalahan.';
        }

        if ($voter->vote_status !== 0) {
            return 'Suara sudah pernah dipakai, silahkan hubungi panitia bila ada kesalahan.';
        }

        if ($voter->token !== $request->token) {
            return 'Token tidak valid, silahkan hubungi panitia bila ada kesalahan.';
        }

        $voter->update([
            'vote_status' => $request->candidate_id,
        ]);

        return null;
    });

    if ($errorMessage !== null) {
        return redirect()->back()->with([
            'type' => 'error',
            'message' => $errorMessage,
        ])->withInput();
    }

    return redirect()->route('frontpage.pemilu.info', ['status' => 'success']);
}
}
