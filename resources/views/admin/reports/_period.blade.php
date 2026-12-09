{{-- Filter periode dan rekap pendapatan per jenis hewan.
     Disisipkan di atas panel laporan lain dengan @include('admin.reports._period'). --}}
<section>
    <h2>Filter periode pendapatan</h2>

    @if ($errors->any())
        <ul class="error">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="GET" action="{{ route('admin.reports.index') }}">
        <label for="from">Dari</label>
        <input type="date" id="from" name="from" value="{{ $from }}">

        <label for="to">Sampai</label>
        <input type="date" id="to" name="to" value="{{ $to }}">

        <button type="submit">Terapkan</button>
        <a href="{{ route('admin.reports.index') }}">Reset</a>
    </form>

    <p class="muted">
        Periode memakai tanggal WIB dan hanya berlaku untuk rekap pendapatan.
        @if ($from || $to)
            Periode aktif: {{ $from ?: 'awal' }} sampai {{ $to ?: 'sekarang' }}.
        @else
            Tanpa filter: semua waktu.
        @endif
    </p>
</section>

<section>
    <h2>Rekap pendapatan per jenis hewan</h2>

    <table>
        <thead>
            <tr>
                <th>Jenis hewan</th>
                <th>Jumlah pembayaran</th>
                <th>Total pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($byType as $row)
                <tr>
                    <td>{{ $row->jenis }}</td>
                    <td>{{ $row->jumlah_pembayaran }}</td>
                    <td>Rp{{ number_format($row->total_pendapatan, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada pembayaran terkonfirmasi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
