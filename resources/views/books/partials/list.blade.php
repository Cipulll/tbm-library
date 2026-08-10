<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th width="80" class="ps-3">Cover</th>
                <th>Informasi Buku</th>
                <th>Kategori & Rak</th>
                <th class="text-center">Jumlah Eksemplar</th>
                <th>Status Distribusi</th>
                <th class="text-end pe-3" width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($catalog as $baseCode => $item)
                @php
                    $totalCopies = count($item['copies']);
                    $statusCounts = [
                        'Tersedia' => 0,
                        'Dipinjam' => 0,
                        'Rusak' => 0,
                        'Hilang' => 0,
                        'Perbaikan' => 0,
                    ];
                    foreach ($item['copies'] as $copy) {
                        if (isset($statusCounts[$copy->status])) {
                            $statusCounts[$copy->status]++;
                        }
                    }
                @endphp
                <tr>
                    <td class="ps-3">
                        @if($item['cover'] && file_exists(public_path($item['cover'])))
                            <img src="{{ asset($item['cover']) }}" alt="Cover" class="rounded shadow-sm" style="width: 50px; height: 70px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center border" style="width: 50px; height: 70px;">
                                <i class="fa-solid fa-image text-secondary opacity-50 fs-5"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div class="fw-bold text-dark fs-6">{{ $item['judul'] }}</div>
                        <div class="text-secondary small mt-1">
                            <span class="me-2"><i class="fa-solid fa-pen-nib me-1"></i>{{ $item['penulis'] }}</span> | 
                            <span class="mx-2"><i class="fa-solid fa-barcode me-1"></i>ISBN: {{ $item['isbn'] }}</span>
                        </div>
                        <div class="text-secondary small">
                            <span class="me-2"><i class="fa-regular fa-building me-1"></i>{{ $item['penerbit'] }} ({{ $item['tahun'] }})</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-primary border mb-1 d-inline-block">{{ $item['kategori'] }}</span>
                        <div class="small text-secondary"><i class="fa-solid fa-layer-group me-1"></i>Rak: <strong class="text-dark">{{ $item['rak'] }}</strong></div>
                    </td>
                    <td class="text-center">
                        <span class="fw-bold text-dark fs-6">{{ $totalCopies }}</span>
                        <span class="d-block text-secondary small">Buku</span>
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            @if($statusCounts['Tersedia'] > 0)
                                <span class="badge badge-status badge-tersedia">{{ $statusCounts['Tersedia'] }} Tersedia</span>
                            @endif
                            @if($statusCounts['Dipinjam'] > 0)
                                <span class="badge badge-status badge-dipinjam">{{ $statusCounts['Dipinjam'] }} Dipinjam</span>
                            @endif
                            @if($statusCounts['Rusak'] > 0)
                                <span class="badge badge-status badge-rusak">{{ $statusCounts['Rusak'] }} Rusak</span>
                            @endif
                            @if($statusCounts['Hilang'] > 0)
                                <span class="badge badge-status badge-hilang">{{ $statusCounts['Hilang'] }} Hilang</span>
                            @endif
                            @if($statusCounts['Perbaikan'] > 0)
                                <span class="badge badge-status badge-perbaikan">{{ $statusCounts['Perbaikan'] }} Perbaikan</span>
                            @endif
                        </div>
                    </td>
                    <td class="text-end pe-3">
                        <div class="d-flex justify-content-end gap-1">
                            <a href="{{ route('books.show', $item['id']) }}" class="btn btn-outline-primary btn-sm px-2.5 rounded-3" title="Detail & Eksemplar">
                                <i class="fa-solid fa-eye"></i> Detail
                            </a>
                            <a href="{{ route('books.edit', $item['id']) }}" class="btn btn-outline-secondary btn-sm px-2.5 rounded-3" title="Edit Katalog">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <button type="button" class="btn btn-outline-danger btn-sm px-2.5 rounded-3" onclick="confirmDelete('{{ $item['id'] }}', '{{ $item['judul'] }}')" title="Hapus Katalog">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                            <form id="delete-form-{{ $item['id'] }}" action="{{ route('books.destroy', $item['id']) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-secondary">
                        <i class="fa-solid fa-book-open fs-1 mb-3 d-block opacity-40"></i>
                        <span class="fs-6">Tidak ada data buku ditemukan.</span>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
