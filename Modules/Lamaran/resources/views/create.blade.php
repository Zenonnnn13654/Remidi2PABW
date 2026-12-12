
@extends('layouts.app')

@section('title', 'Tambah Lamaran')

@section('content')

<div class="card">
    <div class="card-header">
        <h4>Tambah Lamaran</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('lamaran.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">Pilih Lowongan</label>

                <select name="lowongan_id" class="form-select" required>
                    <option value="">-- Pilih Lowongan --</option>

                    @foreach ($lowongans as $lowongan)
                        <option value="{{ $lowongan->id }}"
                            {{ old('lowongan_id') == $lowongan->id ? 'selected' : '' }}>
                            {{ $lowongan->judul
                                ?? $lowongan->nama_lowongan
                                ?? $lowongan->title
                                ?? 'Lowongan #' . $lowongan->id }}
                        </option>
                    @endforeach
                </select>

                @error('lowongan_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Lamaran</label>

                <textarea name="deskripsi_lamaran"
                          class="form-control"
                          rows="5"
                          required>{{ old('deskripsi_lamaran') }}</textarea>

                @error('deskripsi_lamaran')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Upload CV</label>

                <input type="file"
                       name="cv_file"
                       class="form-control"
                       accept=".pdf,.doc,.docx">

                <small class="text-muted">
                    Format PDF, DOC, DOCX. Maksimal 2 MB.
                </small>

                @error('cv_file')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Lamaran
            </button>

            <a href="{{ route('lamaran.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>
    </div>
</div>

@endsection
