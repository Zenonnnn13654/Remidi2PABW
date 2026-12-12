
<x-lamaran::layouts.master>
    <div class="container">
        <h1>Daftar Lamaran</h1>

        @if(session('success'))
            <p>{{ session('success') }}</p>
        @endif

        <a href="{{ route('lamaran.create') }}">Tambah Lamaran</a>

        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pelamar</th>
                    <th>Lowongan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($lamarans as $lamaran)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $lamaran->user->name ?? '-' }}</td>
                        <td>{{ $lamaran->lowongan->nama_lowongan ?? '-' }}</td>
                        <td>{{ $lamaran->status ?? 'Menunggu' }}</td>
                        <td>
                            <a href="{{ route('lamaran.show', $lamaran->id) }}">Detail</a>
                            <a href="{{ route('lamaran.edit', $lamaran->id) }}">Edit</a>

                            <form action="{{ route('lamaran.destroy', $lamaran->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada lamaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $lamarans->links() }}
    </div>
</x-lamaran::layouts.master>
