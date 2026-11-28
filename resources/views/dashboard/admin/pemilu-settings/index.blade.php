@extends('dashboard._layouts.app')

@section('title', 'Pengaturan Pemilu')
@section('header', 'Pengaturan Pemilu')

@section('breadcrumb')
    <div class="breadcrumb-item">Pemilu</div>
    <div class="breadcrumb-item">Pengaturan</div>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4>Pengaturan Umum &amp; Jadwal Pemilu</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.admin.pemilu-settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="input-tahun">Tahun Pemilu</label>
                            <input type="number" id="input-tahun" name="tahun"
                                class="form-control @error('tahun') is-invalid @enderror"
                                value="{{ old('tahun', $settings['tahun']) }}" placeholder="Contoh: 2026"
                                min="2000" max="2099" required>
                            @error('tahun')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="input-tema">Tema Pemilu</label>
                            <textarea id="input-tema" name="tema" rows="3"
                                class="form-control @error('tema') is-invalid @enderror"
                                placeholder="Masukkan tema Pemilu HIMATIF" required>{{ old('tema', $settings['tema']) }}</textarea>
                            @error('tema')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>
                        <h6 class="mb-3 text-muted">Jadwal Periode Pemilu</h6>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="input-campaign">Mulai Kampanye</label>
                                    <input type="datetime-local" id="input-campaign" name="campaign"
                                        class="form-control @error('campaign') is-invalid @enderror"
                                        value="{{ old('campaign', \Carbon\Carbon::parse($settings['campaign'])->format('Y-m-d\TH:i')) }}"
                                        required>
                                    @error('campaign')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="input-start">Mulai Voting</label>
                                    <input type="datetime-local" id="input-start" name="start"
                                        class="form-control @error('start') is-invalid @enderror"
                                        value="{{ old('start', \Carbon\Carbon::parse($settings['start'])->format('Y-m-d\TH:i')) }}"
                                        required>
                                    @error('start')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="input-end">Selesai Voting</label>
                                    <input type="datetime-local" id="input-end" name="end"
                                        class="form-control @error('end') is-invalid @enderror"
                                        value="{{ old('end', \Carbon\Carbon::parse($settings['end'])->format('Y-m-d\TH:i')) }}"
                                        required>
                                    @error('end')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-end mt-3">
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Simpan Pengaturan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
