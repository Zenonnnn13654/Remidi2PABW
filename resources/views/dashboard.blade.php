
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="mb-4">
    <h4 class="mb-1">
        Halo, {{ auth()->user()->name }}
    </h4>

    <p class="text-muted mb-0">
        Anda login sebagai
        <strong>{{ auth()->user()->role->label() }}</strong>.
        Pilih menu di bawah untuk mulai bekerja.
    </p>
</div>

<div class="row g-3">

    {{-- Total Lowongan --}}
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="icon-box green">
                    <i class="bi bi-briefcase"></i>
                </span>

                <div class="flex-grow-1">
                    <div class="text-muted small">Total Lowongan</div>
                    <div class="fs-4 fw-semibold">
                        {{ $totalLowongan }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Lamaran --}}
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="icon-box blue">
                    <i class="bi bi-clipboard-check"></i>
                </span>

                <div class="flex-grow-1">
                    <div class="text-muted small">Total Lamaran</div>
                    <div class="fs-4 fw-semibold">
                        {{ $totalLamaran }}
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-top-0 pt-0">
                <a href="{{ route('lamaran.index') }}"
                   class="small text-decoration-none">
                    Kelola Lamaran
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Khusus Admin --}}
    @if (auth()->user()->isAdmin())
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="icon-box green">
                        <i class="bi bi-people"></i>
                    </span>

                    <div class="flex-grow-1">
                        <div class="text-muted small">Total User</div>
                        <div class="fs-4 fw-semibold">
                            {{ $totalUsers }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>

@endsection
