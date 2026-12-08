<div class="table-wrap"><table class="data-table"><thead><tr>@if($admin)<th>PELANGGAN</th>@endif<th>HEWAN</th><th>JADWAL</th><th>KAMAR</th><th>STATUS</th><th></th></tr></thead><tbody>
@forelse($bookings as $booking)
<tr>
    @if($admin)<td><div class="person-cell"><span class="mini-avatar">{{ strtoupper(substr($booking->customer->name, 0, 1)) }}</span><span><strong>{{ $booking->customer->name }}</strong><small>{{ $booking->customer->email }}</small></span></div></td>@endif
    <td><div class="pet-cell"><span class="pet-dot">🐾</span><span><strong>{{ $booking->pet->name }}</strong><small>{{ $booking->pet->animalType->name }}{{ $booking->pet->breed ? ' · '.$booking->pet->breed : '' }}</small></span></div></td>
    <td><strong>{{ $booking->check_in->format('d M Y') }}</strong><small class="cell-sub">s.d. {{ $booking->check_out->format('d M Y') }}</small></td>
    <td>{{ $booking->room?->name ?? 'Belum ditentukan' }}</td>
    <td><span class="status-pill status-{{ $booking->status }}"><i></i>{{ ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'rejected' => 'Ditolak'][$booking->status] ?? $booking->status }}</span></td>
    <td class="table-action">@if(auth()->user()->role === 'admin')<a class="link-arrow" href="{{ route('admin.bookings.show', $booking) }}" aria-label="Lihat pemesanan">→</a>@elseif(auth()->user()->role === 'user')<a class="link-arrow" href="{{ route('bookings.show', $booking) }}" aria-label="Lihat pemesanan">→</a>@endif</td>
</tr>
@empty
<tr><td colspan="{{ $admin ? 6 : 5 }}"><div class="table-empty"><span>🐾</span><strong>Belum ada pemesanan di sini</strong><small>Data akan muncul setelah ada aktivitas baru.</small></div></td></tr>
@endforelse
</tbody></table></div>
