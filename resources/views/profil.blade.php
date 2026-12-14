@extends('layouts.main')

@section('title', 'Profil')

@section('content')
@php
    $statusLabel = ['completed' => 'Selesai', 'pending' => 'Menunggu', 'paid' => 'Dibayar', 'cancelled' => 'Dibatalkan', 'cod' => 'COD'];
    $statusClass = [
        'completed' => 'bg-green-50 text-green-700 ring-green-600/20',
        'pending'   => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'paid'      => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'cancelled' => 'bg-red-50 text-red-700 ring-red-600/20',
        'cod'       => 'bg-orange-50 text-orange-700 ring-orange-600/20',
    ];
    $fallbackClass = 'bg-gray-50 text-gray-700 ring-gray-500/20';
@endphp

{{-- ==================== HEADER ==================== --}}
<section class="border-b border-gray-200 bg-gray-50">
    <div class="container-page py-10">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between" data-reveal>
            <div class="flex items-center gap-4">
                <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-green-100 text-xl font-bold text-green-800">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </span>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">{{ $user->name }}</h1>
                    <p class="mt-1 text-sm text-gray-600">{{ $user->phone ?? 'No. HP belum diatur' }}</p>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white px-6 py-4 sm:min-w-[260px]">
                <p class="text-xs text-gray-500">Saldo sampah</p>
                <p class="mt-1 text-3xl font-extrabold tracking-tight text-green-700" data-count="{{ (float) $user->wallet_balance }}" data-prefix="Rp ">Rp {{ number_format($user->wallet_balance, 0, ',', '.') }}</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="/reward" class="btn btn-secondary btn-sm">Tukar reward</a>
                    <a href="/setor" class="btn btn-primary btn-sm">Setor sampah</a>
                    <form action="/logout" method="POST" class="lg:hidden">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Keluar</button>
                    </form>
                </div>
            </div>
        </div>

        <dl data-reveal data-delay="150" class="mt-8 grid grid-cols-2 gap-px overflow-hidden rounded-xl border border-gray-200 bg-gray-200 sm:grid-cols-4">
            <div class="bg-white px-5 py-4">
                <dt class="text-xs text-gray-500">Total setoran</dt>
                <dd class="mt-1 text-xl font-bold" data-count="{{ $riwayatSetor->count() }}">{{ $riwayatSetor->count() }}</dd>
            </div>
            <div class="bg-white px-5 py-4">
                <dt class="text-xs text-gray-500">Setoran selesai</dt>
                <dd class="mt-1 text-xl font-bold" data-count="{{ $riwayatSetor->where('status', 'completed')->count() }}">{{ $riwayatSetor->where('status', 'completed')->count() }}</dd>
            </div>
            <div class="bg-white px-5 py-4">
                <dt class="text-xs text-gray-500">Sampah tersetor</dt>
                <dd class="mt-1 text-xl font-bold" data-count="{{ round($riwayatSetor->sum('total_weight'), 1) }}" data-decimals="1" data-suffix=" kg">{{ number_format($riwayatSetor->sum('total_weight'), 1) }} kg</dd>
            </div>
            <div class="bg-white px-5 py-4">
                <dt class="text-xs text-gray-500">Total belanja</dt>
                <dd class="mt-1 text-xl font-bold" data-count="{{ $riwayatBelanja->count() }}">{{ $riwayatBelanja->count() }}</dd>
            </div>
        </dl>
    </div>
</section>

<div class="container-page py-10">

    {{-- Notifikasi --}}
    @if($user->unreadNotifications && $user->unreadNotifications->count() > 0)
        <section class="mb-10">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold">Notifikasi baru</h2>
                <form action="/notif/baca" method="POST">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-green-700 hover:underline">Tandai semua sudah dibaca</button>
                </form>
            </div>
            <ul class="mt-4 space-y-3">
                @foreach($user->unreadNotifications as $notification)
                    <li class="rounded-lg border border-green-200 bg-green-50 px-4 py-3">
                        <p class="text-sm font-semibold text-green-900">{{ $notification->data['title'] }}</p>
                        <p class="mt-1 text-sm text-green-800">{{ $notification->data['message'] }}</p>
                        <p class="mt-2 text-xs text-green-700/70">{{ $notification->created_at->diffForHumans() }}</p>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Tab --}}
    <div class="flex gap-6 border-b border-gray-200" role="tablist">
        <button type="button" role="tab" data-tab="setor" onclick="switchTab('setor', this)"
                class="tab-btn -mb-px border-b-2 border-green-700 pb-3 text-sm font-semibold text-green-800">
            Riwayat setor <span class="ml-1 rounded-full bg-green-50 px-2 py-0.5 text-xs">{{ $riwayatSetor->count() }}</span>
        </button>
        <button type="button" role="tab" data-tab="belanja" onclick="switchTab('belanja', this)"
                class="tab-btn -mb-px border-b-2 border-transparent pb-3 text-sm font-medium text-gray-500 hover:text-ink">
            Riwayat belanja <span class="ml-1 rounded-full bg-gray-100 px-2 py-0.5 text-xs">{{ $riwayatBelanja->count() }}</span>
        </button>
        <button type="button" role="tab" data-tab="reward" onclick="switchTab('reward', this)"
                class="tab-btn -mb-px border-b-2 border-transparent pb-3 text-sm font-medium text-gray-500 hover:text-ink">
            Reward <span class="ml-1 rounded-full bg-gray-100 px-2 py-0.5 text-xs">{{ $riwayatReward->count() }}</span>
        </button>
    </div>

    {{-- ===== TAB SETOR ===== --}}
    <div id="tab-setor" class="tab-panel mt-6">
        <div class="card divide-y divide-gray-100 overflow-hidden" data-reveal>
            @forelse ($riwayatSetor as $setor)
                <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="truncate text-sm font-semibold">{{ $setor->transaction_code }}</p>
                            <span class="chip {{ $statusClass[$setor->status] ?? $fallbackClass }}">{{ $statusLabel[$setor->status] ?? $setor->status }}</span>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">{{ $setor->created_at->format('d M Y') }} &middot; {{ $setor->total_weight }} kg</p>

                        <div class="mt-3 flex gap-2">
                            <button type="button" class="btn btn-secondary btn-sm btn-detail-setor"
                                    data-kode="{{ $setor->transaction_code }}"
                                    data-tanggal="{{ $setor->created_at->format('d M Y, H:i') }}"
                                    data-berat="{{ $setor->total_weight }}"
                                    data-nilai="{{ number_format($setor->total_value, 0, ',', '.') }}"
                                    data-status="{{ $statusLabel[$setor->status] ?? $setor->status }}">
                                Detail
                            </button>
                            @if($setor->status === 'completed')
                                <form action="/transaksi/{{ $setor->id }}/hapus" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus riwayat ini dari daftar?')" class="btn btn-secondary btn-sm text-gray-500 hover:text-red-600">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <p class="shrink-0 text-base font-bold text-green-700 sm:text-right">+ Rp {{ number_format($setor->total_value, 0, ',', '.') }}</p>
                </div>
            @empty
                <div class="px-6 py-16 text-center">
                    <x-ico name="leaf" class="mx-auto h-10 w-10 text-gray-300" />
                    <h3 class="mt-4 font-semibold">Belum ada setoran</h3>
                    <p class="mt-1 text-sm text-gray-500">Setor sampahmu ke bank sampah terdekat dan dapatkan saldo.</p>
                    <a href="/peta" class="btn btn-primary mt-5">Cari bank sampah</a>
                </div>
            @endforelse
        </div>
    </div>

    {{-- ===== TAB BELANJA ===== --}}
    <div id="tab-belanja" class="tab-panel mt-6 hidden">
        <div class="card divide-y divide-gray-100 overflow-hidden" data-reveal>
            @forelse ($riwayatBelanja as $belanja)
                @php $namaProduk = $belanja->product ? $belanja->product->title : 'Produk telah dihapus'; @endphp
                <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="truncate text-sm font-semibold">{{ $namaProduk }}</p>
                            <span class="chip {{ $statusClass[$belanja->status] ?? $fallbackClass }}">{{ $statusLabel[$belanja->status] ?? $belanja->status }}</span>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">{{ $belanja->created_at->format('d M Y') }}</p>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <button type="button" class="btn btn-secondary btn-sm btn-detail-belanja"
                                    data-kode="SRKLR-{{ $belanja->id }}"
                                    data-nama="{{ $namaProduk }}"
                                    data-tanggal="{{ $belanja->created_at->format('d M Y, H:i') }}"
                                    data-qty="{{ $belanja->quantity }}"
                                    data-total="{{ number_format($belanja->total_price, 0, ',', '.') }}"
                                    data-status="{{ $statusLabel[$belanja->status] ?? $belanja->status }}"
                                    data-metode="{{ $belanja->payment_method }}"
                                    data-penerima="{{ $belanja->recipient_name }}"
                                    data-alamat="{{ preg_replace('/\r|\n/', ' ', $belanja->address) }}">
                                Detail
                            </button>

                            @if($belanja->status === 'pending' && $belanja->payment_method === 'midtrans')
                                <a href="/order/{{ $belanja->id }}/bayar" class="btn btn-primary btn-sm">Bayar sekarang</a>
                            @endif

                            @if(in_array($belanja->status, ['pending', 'cod']))
                                <form action="/order/{{ $belanja->id }}/cancel" method="POST">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Yakin mau membatalkan pesanan ini? Stok akan dikembalikan.')" class="btn btn-danger btn-sm">Batalkan</button>
                                </form>
                            @endif

                            @if(in_array($belanja->status, ['completed', 'cancelled']))
                                <form action="/order/{{ $belanja->id }}/hapus" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus riwayat belanja ini?')" class="btn btn-secondary btn-sm text-gray-500 hover:text-red-600">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="shrink-0 sm:text-right">
                        @if($belanja->status == 'cod' || $belanja->payment_method == 'cod')
                            <p class="text-base font-bold">Rp {{ number_format($belanja->total_price, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500">Bayar tunai di tempat</p>
                        @elseif($belanja->payment_method == 'midtrans')
                            <p class="text-base font-bold">Rp {{ number_format($belanja->total_price, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500">Bayar online</p>
                        @else
                            <p class="text-base font-bold text-red-600">&minus; Rp {{ number_format($belanja->total_price, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500">Dipotong dari saldo</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-6 py-16 text-center">
                    <x-ico name="bag" class="mx-auto h-10 w-10 text-gray-300" />
                    <h3 class="mt-4 font-semibold">Belum ada belanja</h3>
                    <p class="mt-1 text-sm text-gray-500">Gunakan saldo sampahmu untuk belanja produk daur ulang lokal.</p>
                    <a href="/marketplace" class="btn btn-primary mt-5">Ke marketplace</a>
                </div>
            @endforelse
        </div>
    </div>

    {{-- ===== TAB REWARD ===== --}}
    <div id="tab-reward" class="tab-panel mt-6 hidden">
        <div class="card divide-y divide-gray-100 overflow-hidden">
            @forelse ($riwayatReward as $tukar)
                <div class="flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="truncate text-sm font-semibold">{{ $tukar->reward_name }}</p>
                            <span class="chip {{ $tukar->status === 'claimed' ? 'bg-green-50 text-green-700 ring-green-600/20' : 'bg-amber-50 text-amber-700 ring-amber-600/20' }}">
                                {{ $tukar->status === 'claimed' ? 'Sudah diambil' : 'Menunggu diambil' }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">
                            Kode <span class="font-semibold text-ink">{{ $tukar->code }}</span> &middot; {{ $tukar->created_at->format('d M Y') }}
                        </p>
                    </div>
                    <p class="shrink-0 text-base font-bold text-red-600 sm:text-right">&minus; Rp {{ number_format($tukar->amount, 0, ',', '.') }}</p>
                </div>
            @empty
                <div class="px-6 py-16 text-center">
                    <x-ico name="gift" class="mx-auto h-10 w-10 text-gray-300" />
                    <h3 class="mt-4 font-semibold">Belum ada penukaran</h3>
                    <p class="mt-1 text-sm text-gray-500">Tukar saldomu dengan sembako atau token listrik.</p>
                    <a href="/reward" class="btn btn-primary mt-5">Lihat reward</a>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- ==================== MODAL ==================== --}}
<div id="modal-setor" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/50 px-4" role="dialog" aria-modal="true" aria-labelledby="modal-setor-title">
    <div class="w-full max-w-sm rounded-xl bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3">
            <h3 id="modal-setor-title" class="font-bold">Detail setoran</h3>
            <button type="button" onclick="tutupModal('setor')" class="rounded-md p-1 text-gray-400 hover:text-ink" aria-label="Tutup"><x-ico name="x" class="h-5 w-5" /></button>
        </div>
        <dl class="mt-4 space-y-3 text-sm">
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Kode transaksi</dt><dd class="font-semibold" id="ds-kode"></dd></div>
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Waktu</dt><dd class="font-semibold" id="ds-tanggal"></dd></div>
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Total berat</dt><dd class="font-semibold" id="ds-berat"></dd></div>
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Status</dt><dd class="font-semibold" id="ds-status"></dd></div>
            <div class="flex items-baseline justify-between gap-4 border-t border-dashed border-gray-200 pt-3">
                <dt class="font-semibold">Saldo diterima</dt><dd class="text-lg font-extrabold text-green-700" id="ds-nilai"></dd>
            </div>
        </dl>
        <button type="button" onclick="tutupModal('setor')" class="btn btn-secondary mt-6 w-full">Tutup</button>
    </div>
</div>

<div id="modal-belanja" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/50 px-4" role="dialog" aria-modal="true" aria-labelledby="modal-belanja-title">
    <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3">
            <h3 id="modal-belanja-title" class="font-bold">Struk pembelian</h3>
            <button type="button" onclick="tutupModal('belanja')" class="rounded-md p-1 text-gray-400 hover:text-ink" aria-label="Tutup"><x-ico name="x" class="h-5 w-5" /></button>
        </div>
        <dl class="mt-4 space-y-3 text-sm">
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Order ID</dt><dd class="font-semibold" id="db-kode"></dd></div>
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Waktu</dt><dd class="font-semibold" id="db-tanggal"></dd></div>
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Produk</dt><dd class="text-right font-semibold" id="db-nama"></dd></div>
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Jumlah</dt><dd class="font-semibold" id="db-qty"></dd></div>
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Metode bayar</dt><dd class="font-semibold uppercase" id="db-metode"></dd></div>
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Status</dt><dd class="font-semibold" id="db-status"></dd></div>

            <div class="rounded-lg bg-gray-50 p-3">
                <p class="text-xs font-medium text-gray-500">Dikirim ke</p>
                <p class="mt-1 font-semibold" id="db-penerima"></p>
                <p class="mt-0.5 text-xs text-gray-600" id="db-alamat"></p>
            </div>

            <div class="flex items-baseline justify-between gap-4 border-t border-dashed border-gray-200 pt-3">
                <dt><span class="font-semibold">Total tagihan</span><span class="block text-xs text-gray-500">Termasuk donasi jika ada</span></dt>
                <dd class="text-xl font-extrabold text-green-700" id="db-total"></dd>
            </div>
        </dl>
        <button type="button" onclick="tutupModal('belanja')" class="btn btn-secondary mt-6 w-full">Tutup</button>
    </div>
</div>

<script>
    const $ = id => document.getElementById(id);

    function switchTab(name, btn) {
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
        document.querySelectorAll('.tab-btn').forEach(b => {
            b.classList.remove('border-green-700', 'text-green-800', 'font-semibold');
            b.classList.add('border-transparent', 'text-gray-500', 'font-medium');
        });
        $('tab-' + name).classList.remove('hidden');
        btn.classList.remove('border-transparent', 'text-gray-500', 'font-medium');
        btn.classList.add('border-green-700', 'text-green-800', 'font-semibold');
    }

    function bukaModal(jenis) {
        const m = $('modal-' + jenis);
        m.classList.remove('hidden');
        m.classList.add('flex');
    }

    function tutupModal(jenis) {
        const m = $('modal-' + jenis);
        m.classList.add('hidden');
        m.classList.remove('flex');
    }

    document.querySelectorAll('.btn-detail-setor').forEach(btn => {
        btn.addEventListener('click', () => {
            const d = btn.dataset;
            $('ds-kode').textContent = d.kode;
            $('ds-tanggal').textContent = d.tanggal;
            $('ds-berat').textContent = d.berat + ' kg';
            $('ds-nilai').textContent = '+ Rp ' + d.nilai;
            $('ds-status').textContent = d.status;
            bukaModal('setor');
        });
    });

    document.querySelectorAll('.btn-detail-belanja').forEach(btn => {
        btn.addEventListener('click', () => {
            const d = btn.dataset;
            $('db-kode').textContent = d.kode;
            $('db-nama').textContent = d.nama;
            $('db-tanggal').textContent = d.tanggal;
            $('db-qty').textContent = d.qty;
            $('db-total').textContent = 'Rp ' + d.total;
            $('db-status').textContent = d.status;
            $('db-metode').textContent = d.metode;
            $('db-penerima').textContent = d.penerima;
            $('db-alamat').textContent = d.alamat;
            bukaModal('belanja');
        });
    });

    ['setor', 'belanja'].forEach(j => $('modal-' + j).addEventListener('click', e => { if (e.target.id === 'modal-' + j) tutupModal(j); }));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') { tutupModal('setor'); tutupModal('belanja'); } });
</script>
@endsection
