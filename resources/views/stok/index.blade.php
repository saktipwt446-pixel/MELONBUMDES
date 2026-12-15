@extends('layouts.admin')

@section('title', 'Stok & Barang Masuk')

@section('content')
    @php($failedMutationId = old('mutation_id'))

    <header class="mb-8">
        <h1 class="font-display text-[32px] font-bold leading-10 tracking-[-0.25px] text-[#111827]">Stok &amp; Barang Masuk</h1>
        <p class="mt-1 text-sm leading-5 text-[#6B7280]">Catat penambahan hasil panen greenhouse dan pantau seluruh mutasi stok keluar-masuk.</p>
    </header>

    @if (session('success'))
        <div class="mb-5 rounded-xl border border-[#CFE4D2] bg-[#E8F4E9] px-4 py-3 text-sm font-medium text-[#1E7E48]" role="status">
            {{ session('success') }}
        </div>
    @endif

    <section class="mb-6 rounded-2xl border border-[#E5E7EB] bg-white p-5 sm:p-6" aria-labelledby="stock-form-title">
        <div class="mb-5 border-b border-[#E5E7EB] pb-4">
            <h2 class="text-lg font-bold text-[#172318]" id="stock-form-title">Catat Stok Masuk Hasil Panen</h2>
            <p class="mt-1 text-sm text-[#6B7280]">Tambahkan hasil panen terbaru ke inventaris siap jual per varietas.</p>
        </div>

        <form action="{{ route('admin.stok.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#29332B]" for="jenis_melon">Pilih Jenis Melon</label>
                    <div class="relative">
                        <select class="w-full appearance-none rounded-xl border border-[#E2E6E0] bg-white py-2.5 pl-3.5 pr-10 text-sm text-[#1F2937] focus:border-[#315C35] focus:outline-none focus:ring-2 focus:ring-[#315C35]/15" id="jenis_melon" name="jenis_melon" required>
                            @foreach ($melonVarieties as $melon)
                                <option value="{{ $melon->id }}" @selected((string) ($failedMutationId ? $melonVarieties->first()?->id : old('jenis_melon', $melonVarieties->first()?->id)) === (string) $melon->id)>{{ $melon->nama }}</option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#667067]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </div>
                    @error('jenis_melon')
                        @unless ($failedMutationId)
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @endunless
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#29332B]" for="asal_greenhouse">Asal Greenhouse</label>
                    <div class="relative">
                        <select class="w-full appearance-none rounded-xl border border-[#E2E6E0] bg-white py-2.5 pl-3.5 pr-10 text-sm text-[#1F2937] focus:border-[#315C35] focus:outline-none focus:ring-2 focus:ring-[#315C35]/15" id="asal_greenhouse" name="asal_greenhouse" required>
                            @foreach ($greenhouses as $greenhouse)
                                <option value="{{ $greenhouse }}" @selected(old('asal_greenhouse', 'Greenhouse 01') === $greenhouse)>{{ $greenhouse }}</option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#667067]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </div>
                    @error('asal_greenhouse')
                        @unless ($failedMutationId)
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @endunless
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#29332B]" for="jumlah_stok">Jumlah Stok (kg)</label>
                    <input class="w-full rounded-xl border border-[#E2E6E0] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-[#315C35] focus:outline-none focus:ring-2 focus:ring-[#315C35]/15" id="jumlah_stok" name="jumlah_stok" type="number" min="1" step="1" value="{{ $failedMutationId ? 45 : old('jumlah_stok', 45) }}" required>
                    @error('jumlah_stok')
                        @unless ($failedMutationId)
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @endunless
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#29332B]" for="tanggal_panen">Tanggal Panen</label>
                    <input class="w-full rounded-xl border border-[#E2E6E0] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-[#315C35] focus:outline-none focus:ring-2 focus:ring-[#315C35]/15" id="tanggal_panen" name="tanggal_panen" type="date" value="{{ $failedMutationId ? '2026-07-12' : old('tanggal_panen', '2026-07-12') }}" required>
                    @error('tanggal_panen')
                        @unless ($failedMutationId)
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @endunless
                    @enderror
                </div>
            </div>

            <div class="mt-4 flex flex-col items-stretch gap-4 sm:flex-row sm:items-end">
                <div class="min-w-0 flex-1">
                    <label class="mb-2 block text-sm font-semibold text-[#29332B]" for="catatan_panen">Catatan</label>
                    <input class="w-full rounded-xl border border-[#E2E6E0] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] placeholder:text-[#89918A] focus:border-[#315C35] focus:outline-none focus:ring-2 focus:ring-[#315C35]/15" id="catatan_panen" name="catatan_panen" type="text" maxlength="1000" value="{{ $failedMutationId ? '' : old('catatan_panen') }}" placeholder="Contoh: Panen pagi...">
                    @error('catatan_panen')
                        @unless ($failedMutationId)
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @endunless
                    @enderror
                </div>
                <button class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#1B3B1A] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#244A23] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1B3B1A] disabled:cursor-not-allowed disabled:opacity-50" type="submit" @disabled($melonVarieties->isEmpty())>
                    Simpan Stok Masuk
                </button>
            </div>
        </form>
    </section>

    <section class="overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white" aria-labelledby="stock-history-title">
        <div class="flex flex-col gap-1 border-b border-[#E5E7EB] px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <h2 class="text-lg font-bold text-[#172318]" id="stock-history-title">Riwayat Mutasi Stok</h2>
            <p class="text-sm text-[#6B7280]">Menampilkan pergerakan stok terbaru</p>
        </div>

        <div class="overflow-x-auto lg:overflow-x-hidden">
            <table class="w-full min-w-[900px] table-fixed border-collapse text-left text-xs lg:min-w-0">
                <colgroup>
                    <col class="w-[12%]">
                    <col class="w-[17%]">
                    <col class="w-[10%]">
                    <col class="w-[10%]">
                    <col class="w-[18%]">
                    <col class="w-[9%]">
                    <col class="w-[11%]">
                    <col class="w-[13%]">
                </colgroup>
                <thead class="bg-[#F9FAFB] text-xs font-semibold leading-4 text-[#555C54]">
                    <tr>
                        <th class="px-2 py-3">Tanggal</th>
                        <th class="px-2 py-3">Jenis Melon</th>
                        <th class="px-2 py-3">Tipe</th>
                        <th class="px-2 py-3 text-right">Jumlah (kg)</th>
                        <th class="px-2 py-3">Keterangan / Greenhouse</th>
                        <th class="px-2 py-3 text-right">Sisa Stok</th>
                        <th class="px-2 py-3 text-center">Ubah</th>
                        <th class="px-2 py-3 text-center">Hapus</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB] text-[#374138]">
                    @forelse ($mutations as $mutation)
                        <tr class="hover:bg-[#F9FAFB]">
                            <td class="whitespace-nowrap px-2 py-3">{{ $mutation->tanggal_panen->locale('id')->translatedFormat('d M Y') }}</td>
                            <td class="break-words px-2 py-3 font-semibold leading-4 text-[#1F2937]">{{ $mutation->melon->nama }}</td>
                            <td class="px-2 py-3">
                                @if ($mutation->tipe === 'MASUK')
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-[#D7EFE0] px-1.5 py-1 text-[10px] font-bold tracking-wide text-[#1E7E48]">MASUK</span>
                                @else
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-[#F5E7C4] px-1.5 py-1 text-[10px] font-bold tracking-wide text-[#B86B19]">KELUAR</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-2 py-3 text-right font-semibold {{ $mutation->tipe === 'MASUK' ? 'text-[#1E7E48]' : 'text-[#C4452B]' }}">
                                {{ $mutation->tipe === 'MASUK' ? '+' : '-' }}{{ number_format($mutation->jumlah_stok, 0, ',', '.') }} kg
                            </td>
                            <td class="break-words px-2 py-3 leading-4">
                                {{ $mutation->catatan }}
                                @if ($mutation->tipe === 'MASUK')
                                    <span class="text-[#6B7280]">· {{ $mutation->greenhouse }}</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-2 py-3 text-right font-bold text-[#111827]">{{ number_format($mutation->sisa_stok, 0, ',', '.') }} kg</td>
                            <td class="px-2 py-3 text-center">
                                <button class="inline-flex items-center justify-center gap-1 whitespace-nowrap rounded-lg border border-[#E2E6E0] bg-white px-2.5 py-1.5 text-[11px] font-semibold text-[#1F2937] transition hover:bg-[#F7F8F3] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#315C35]" type="button"
                                    data-edit-mutation
                                    data-update-url="{{ route('admin.stok.update', $mutation) }}"
                                    data-mutation-id="{{ $mutation->id }}"
                                    data-melon-id="{{ $mutation->melon_id }}"
                                    data-tipe="{{ $mutation->tipe }}"
                                    data-quantity="{{ $mutation->jumlah_stok }}"
                                    data-date="{{ $mutation->tanggal_panen->toDateString() }}"
                                    data-notes="{{ $mutation->catatan }}">
                                    <svg class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 20h9"/>
                                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                    </svg>
                                    Ubah
                                </button>
                            </td>
                            <td class="px-2 py-3 text-center">
                                <form action="{{ route('admin.stok.destroy', $mutation) }}" method="POST" onsubmit="return confirm('Hapus mutasi stok ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="inline-flex items-center justify-center gap-1 whitespace-nowrap rounded-lg border border-[#F3C2C2] bg-white px-2.5 py-1.5 text-[11px] font-semibold text-[#DC2626] transition hover:bg-[#FFF7F7]" type="submit">
                                        <svg class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 6h18"/>
                                            <path d="M8 6V4h8v2"/>
                                            <path d="m19 6-1 14H6L5 6"/>
                                            <path d="M10 11v5M14 11v5"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-2 py-8 text-center text-sm text-[#6B7280]" colspan="8">Belum ada mutasi stok yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @php($failedMutation = $failedMutationId ? $mutations->firstWhere('id', (int) $failedMutationId) : null)
    @php($modalOpenOnLoad = $errors->any() && $failedMutation)

    <div
        id="stockMutationEditModal"
        class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-black/50 p-4"
        data-open-on-load="{{ $modalOpenOnLoad ? 'true' : 'false' }}"
        aria-hidden="true"
    >
        <section class="my-auto w-full max-w-xl rounded-2xl bg-white p-5 shadow-2xl sm:p-6" role="dialog" aria-modal="true" aria-labelledby="edit-mutation-title">
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-[#111827]" id="edit-mutation-title">Ubah Mutasi Stok</h2>
                    <p class="mt-1 text-sm text-[#6B7280]">Perbarui detail pergerakan stok.</p>
                </div>
                <button class="rounded-lg p-2 text-[#6B7280] hover:bg-[#F3F4F6] hover:text-[#111827] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#315C35]" type="button" aria-label="Tutup modal" data-close-mutation-modal>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <path d="m18 6-12 12M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form
                id="stockMutationEditForm"
                action="{{ $failedMutation ? route('admin.stok.update', $failedMutation) : route('admin.stok.index') }}"
                method="POST"
            >
                @csrf
                @method('PUT')
                <input id="edit-mutation-id" type="hidden" name="mutation_id" value="{{ old('mutation_id', $failedMutation?->id) }}">

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#29332B]" for="edit-jenis-melon">Jenis Melon</label>
                        <select class="w-full rounded-lg border border-[#E2E6E0] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-[#315C35] focus:outline-none focus:ring-2 focus:ring-[#315C35]/15" id="edit-jenis-melon" name="jenis_melon" required>
                            @foreach ($melonVarieties as $melon)
                                <option value="{{ $melon->id }}" @selected((string) old('jenis_melon', $failedMutation?->melon_id ?? $melonVarieties->first()?->id) === (string) $melon->id)>{{ $melon->nama }}</option>
                            @endforeach
                        </select>
                        @error('jenis_melon')
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#29332B]" for="edit-tipe">Tipe Mutasi</label>
                        <select class="w-full rounded-lg border border-[#E2E6E0] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-[#315C35] focus:outline-none focus:ring-2 focus:ring-[#315C35]/15" id="edit-tipe" name="tipe" required>
                            <option value="MASUK" @selected(old('tipe', $failedMutation?->tipe) === 'MASUK')>Masuk</option>
                            <option value="KELUAR" @selected(old('tipe', $failedMutation?->tipe) === 'KELUAR')>Keluar</option>
                        </select>
                        @error('tipe')
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#29332B]" for="edit-jumlah-stok">Jumlah (kg)</label>
                        <input class="w-full rounded-lg border border-[#E2E6E0] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-[#315C35] focus:outline-none focus:ring-2 focus:ring-[#315C35]/15" id="edit-jumlah-stok" name="jumlah_stok" type="number" min="1" step="1" value="{{ old('jumlah_stok', $failedMutation?->jumlah_stok) }}" required>
                        @error('jumlah_stok')
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#29332B]" for="edit-tanggal-panen">Tanggal</label>
                        <input class="w-full rounded-lg border border-[#E2E6E0] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-[#315C35] focus:outline-none focus:ring-2 focus:ring-[#315C35]/15" id="edit-tanggal-panen" name="tanggal_panen" type="date" value="{{ old('tanggal_panen', $failedMutation?->tanggal_panen?->toDateString()) }}" required>
                        @error('tanggal_panen')
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-[#29332B]" for="edit-catatan-panen">Keterangan</label>
                        <input class="w-full rounded-lg border border-[#E2E6E0] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-[#315C35] focus:outline-none focus:ring-2 focus:ring-[#315C35]/15" id="edit-catatan-panen" name="catatan_panen" type="text" maxlength="1000" value="{{ old('catatan_panen', $failedMutation?->catatan) }}" required>
                        @error('catatan_panen')
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button class="inline-flex justify-center rounded-lg border border-[#E2E6E0] bg-white px-5 py-2.5 text-sm font-semibold text-[#1F2937] transition hover:bg-[#F7F8F3] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#315C35]" type="button" data-close-mutation-modal>Batal</button>
                    <button class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#1B3B1A] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#244A23] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1B3B1A]" type="submit">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m5 12 4 4L19 6"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('stockMutationEditModal');
            const form = document.getElementById('stockMutationEditForm');
            const closeButtons = modal.querySelectorAll('[data-close-mutation-modal]');
            const closeButton = closeButtons[0];
            let lastTrigger = null;

            function openModal(trigger) {
                if (trigger) {
                    lastTrigger = trigger;
                    form.action = trigger.dataset.updateUrl;
                    document.getElementById('edit-mutation-id').value = trigger.dataset.mutationId;
                    document.getElementById('edit-jenis-melon').value = trigger.dataset.melonId;
                    document.getElementById('edit-tipe').value = trigger.dataset.tipe;
                    document.getElementById('edit-jumlah-stok').value = trigger.dataset.quantity;
                    document.getElementById('edit-tanggal-panen').value = trigger.dataset.date;
                    document.getElementById('edit-catatan-panen').value = trigger.dataset.notes;
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
                closeButton.focus();
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
                if (lastTrigger) {
                    lastTrigger.focus();
                }
            }

            document.querySelectorAll('[data-edit-mutation]').forEach(function (trigger) {
                trigger.addEventListener('click', function () {
                    openModal(trigger);
                });
            });

            closeButtons.forEach(function (button) {
                button.addEventListener('click', closeModal);
            });

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });

            if (modal.dataset.openOnLoad === 'true') {
                openModal(null);
            }
        });
    </script>
@endsection
