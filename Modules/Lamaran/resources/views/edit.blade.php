
@extends('layouts.app')

@section('title', 'Edit Lamaran')

@section('content')

<div class="card">
    <div class="card-header">
        <h4>Edit Lamaran</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('lamaran.update', $lamaran->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Pilih Lowongan</label>

                <select name="lowongan_id" class="form-select" required>
                    @foreach ($lowongans as $lowongan)
                        <option value="{{ $lowongan->id }}"
                            {{ old('lowongan_id', $lamaran->lowongan_id) == $lowongan->id ? 'selected' : '' }}>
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
                          required>{{ old('deskripsi_lamaran', $lamaran->deskripsi_lamaran) }}</textarea>

                @error('deskripsi_lamaran')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">CV Saat Ini</label>

                @if ($lamaran->cv_file)
                    <p>
                        <a href="{{ asset('storage/' . $lamaran->cv_file) }}"
                           target="_blank">
                            {{ $lamaran->nama_cv ?? 'Lihat CV' }}
                        </a>
                    </p>
                @else
                    <p>Belum ada CV.</p>
                @endif

                <label class="form-label">Ganti CV</label>

                <input type="file"
                       name="cv_file"
                       class="form-control"
                       accept=".pdf,.doc,.docx">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti CV.
                </small>

                @error('cv_file')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update Lamaran
            </button>

            <a href="{{ route('lamaran.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>
    </div>
</div>

@endsection
