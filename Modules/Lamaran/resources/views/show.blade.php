
@extends('layouts.app')

@section('title', 'Detail Lamaran')

@section('content')

<div class="card">
    <div class="card-header">
        <h4>Detail Lamaran</h4>
    </div>

    <div class="card-body">

        @if (auth()->user()->isAdmin())
            <div class="mb-3">
                <label class="fw-bold">Nama Pelamar</label>
                <p>{{ $lamaran->user->name ?? '-' }}</p>
            </div>
        @endif

        <div class="mb-3">
            <label class="fw-bold">Lowongan</label>
            <p>
                {{ $lamaran->lowongan->judul
                    ?? $lamaran->lowongan->nama_lowongan
                    ?? $lamaran->lowongan->title
                    ?? 'Lowongan #' . $lamaran->lowongan_id }}
            </p>
        </div>

        <div class="mb-3">
            <label class="fw-bold">Deskripsi Lamaran</label>
            <p>{{ $lamaran->deskripsi_lamaran }}</p>
        </div>

        <div class="mb-3">
            <label class="fw-bold">CV</label>

            @if ($lamaran->cv_file)
                <p>
                    <a href="{{ asset('storage/' . $lamaran->cv_file) }}"
                       target="_blank">
                        {{ $lamaran->nama_cv ?? 'Lihat CV' }}
                    </a>
                </p>
            @else
                <p>Belum mengunggah CV.</p>
            @endif
        </div>

        <div class="mb-3">
            <label class="fw-bold">Tanggal Lamaran</label>
            <p>{{ $lamaran->created_at->format('d-m-Y H:i') }}</p>
        </div>

        <a href="{{ route('lamaran.edit', $lamaran->id) }}"
           class="btn btn-warning">
            Edit
        </a>

        <a href="{{ route('lamaran.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </div>
</div>

@endsection
