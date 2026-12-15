@extends('layouts.admin')

@section('title', 'Kelola Pesanan Pelanggan')

@section('content')
    @php
        $tabs = [
            'all' => 'Semua',
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
    @endphp

    <div class="mx-auto max-w-[1500px] font-sans">
        <header class="mb-7">
            <h1 class="text-[30px] font-bold tracking-[-0.02em] text-[#111827] sm:text-[32px]">Kelola Pesanan Pelanggan</h1>
            <p class="mt-1 text-sm text-[#5C6B5A]">Pantau, konfirmasi status, dan kelola seluruh pesanan melon dari pelanggan.</p>
        </header>

        @if (session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <section class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan pesanan">
            <article class="rounded-xl border border-[#DCE5D5] bg-[#EDF2E9] p-5">
                <p class="text-sm text-[#4B5563]">Total Pesanan</p>
                <p class="mt-2 text-2xl font-bold text-[#111827]">{{ $totalOrders }} Pesanan</p>
            </article>
            <article class="rounded-xl border border-[#DCE5D5] bg-[#EDF2E9] p-5">
                <p class="text-sm text-[#4B5563]">Menunggu Konfirmasi</p>
                <p class="mt-2 text-2xl font-bold text-[#A1551E]">{{ $statusCounts['pending'] ?? 0 }} Pesanan</p>
            </article>
            <article class="rounded-xl border border-[#DCE5D5] bg-[#EDF2E9] p-5">
                <p class="text-sm text-[#4B5563]">Dikonfirmasi / Diproses</p>
                <p class="mt-2 text-2xl font-bold text-[#2D5A27]">{{ $processingOrders }} Pesanan</p>
            </article>
            <article class="rounded-xl border border-[#DCE5D5] bg-[#EDF2E9] p-5">
                <p class="text-sm text-[#4B5563]">Selesai</p>
                <p class="mt-2 text-2xl font-bold text-[#3A7D34]">{{ $statusCounts['completed'] ?? 0 }} Pesanan</p>
            </article>
        </section>

        <section class="mb-5 rounded-xl border border-[#DCE5D5] bg-[#EDF2E9] px-4 pt-3 sm:px-5" aria-label="Filter pesanan">
            <nav class="flex gap-5 overflow-x-auto border-b border-[#DCE5D5] sm:gap-6" aria-label="Filter status">
                @foreach ($tabs as $tabStatus => $tabLabel)
                    @php($tabCount = $tabStatus === 'all' ? $totalOrders : (int) ($statusCounts[$tabStatus] ?? 0))
                    <a
                        href="{{ route('orders.index', array_filter(['status' => $tabStatus, 'search' => $search, 'delivery_method' => $deliveryMethod !== 'all' ? $deliveryMethod : null], fn ($value) => $value !== null)) }}"
                        @class([
                            'inline-flex shrink-0 items-center gap-1.5 border-b-2 px-0.5 py-3 text-xs sm:text-sm',
                            'border-[#244B24] font-semibold text-[#111827]' => $status === $tabStatus,
                            'border-transparent font-medium text-[#5C6B5A] hover:text-[#244B24]' => $status !== $tabStatus,
                        ])
                        @if ($status === $tabStatus) aria-current="page" @endif
                    >
                        {{ $tabLabel }} <span>({{ $tabCount }})</span>
                    </a>
                @endforeach
            </nav>
            <form method="GET" action="{{ route('orders.index') }}" class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                @if ($status !== 'all')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <label class="relative block w-full sm:max-w-[400px]">
                    <span class="sr-only">Cari pesanan</span>
                    <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#71806E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>
                    </svg>
                    <input
                        class="w-full rounded-lg border border-[#DCE5D5] bg-white py-2.5 pl-9 pr-3 text-sm text-[#1F2937] outline-none placeholder:text-[#899487] focus:border-[#52764A] focus:ring-2 focus:ring-[#52764A]/15"
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama pelanggan atau pesanan..."
                    >
                </label>
                <label>
                    <span class="sr-only">Metode pengiriman</span>
                    <select class="w-full rounded-lg border border-[#DCE5D5] bg-white px-3 py-2.5 text-sm text-[#374151] outline-none focus:border-[#52764A] sm:min-w-[220px]" name="delivery_method" onchange="this.form.submit()">
                        <option value="all" @selected($deliveryMethod === 'all')>Semua Metode Pengiriman</option>
                        <option value="delivery" @selected($deliveryMethod === 'delivery')>Kirim ke Alamat</option>
                        <option value="pickup" @selected($deliveryMethod === 'pickup')>Ambil di Greenhouse</option>
                    </select>
                </label>
                <button class="rounded-lg bg-[#244B24] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#1D3D1D] sm:hidden" type="submit">Cari</button>
            </form>
        </section>

        <section class="overflow-hidden rounded-xl border border-[#DCE5D5] bg-[#EDF2E9]" aria-label="Daftar pesanan">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1180px] table-auto text-left text-xs">
                    <caption class="sr-only">Daftar pesanan pelanggan</caption>
                    <thead class="bg-[#E3EBDD] text-[11px] font-bold uppercase tracking-wide text-[#2D4A2B]">
                        <tr>
                            <th class="px-3 py-3.5" scope="col">Tanggal</th>
                            <th class="px-3 py-3.5" scope="col">Pelanggan &amp; No. WA</th>
                            <th class="px-3 py-3.5" scope="col">Pesanan &amp; Berat (kg)</th>
                            <th class="px-3 py-3.5" scope="col">Total Bayar</th>
                            <th class="px-3 py-3.5" scope="col">Pengiriman</th>
                            <th class="px-3 py-3.5" scope="col">Status</th>
                            <th class="px-3 py-3.5 text-center" scope="col">Konfirmasi</th>
                            <th class="px-3 py-3.5 text-center" scope="col">Ubah Status</th>
                            <th class="px-3 py-3.5 text-center" scope="col">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#DCE5D5]">
                        @forelse ($orders as $order)
                            <tr class="align-middle transition hover:bg-[#E7EEE3]">
                                <td class="whitespace-nowrap px-3 py-4 text-[#1F2937]">{{ $order->formatted_date }}</td>
                                <td class="px-3 py-4">
                                    <p class="whitespace-nowrap font-semibold text-[#111827]">{{ $order->customer_name }}</p>
                                    <p class="mt-1 whitespace-nowrap text-[11px] text-[#6B7280]">{{ $order->customer_whatsapp }}</p>
                                </td>
                                <td class="max-w-[260px] px-3 py-4 leading-relaxed text-[#374151]">
                                    {{ $order->order_summary }} <span class="whitespace-nowrap text-[#6B7280]">•</span>
                                    <span class="whitespace-nowrap font-bold text-[#2D5A27]">{{ rtrim(rtrim(number_format((float) $order->total_weight_kg, 2, ',', '.'), '0'), ',') }} kg</span>
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 font-bold text-[#244B24]">{{ $order->formatted_amount }}</td>
                                <td class="max-w-[160px] px-3 py-4 leading-relaxed text-[#374151]">
                                    {{ $order->delivery_label }}
                                    @if ($order->shipping_cost > 0)
                                        <span class="block text-[11px] text-[#6B7280]">(Rp{{ number_format($order->shipping_cost, 0, ',', '.') }})</span>
                                    @endif
                                </td>
                                <td class="px-3 py-4">
                                    <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                                </td>
                                <td class="px-3 py-4 text-center">
                                    @if ($order->status === 'pending')
                                        <form method="POST" action="{{ route('orders.confirm', $order) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="whitespace-nowrap rounded-md bg-[#244B24] px-3 py-1.5 text-[11px] font-medium text-white hover:bg-[#1D3D1D]" type="submit">Konfirmasi</button>
                                        </form>
                                    @endif
                                </td>
                                <td class="px-3 py-4 text-center">
                                    <button
                                        class="whitespace-nowrap rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-[11px] font-medium text-gray-800 shadow-sm hover:bg-gray-50"
                                        type="button"
                                        data-order-id="{{ $order->id }}"
                                        data-order-name="{{ $order->customer_name }}"
                                        data-order-whatsapp="{{ $order->customer_whatsapp }}"
                                        data-order-summary="{{ $order->order_summary }}"
                                        data-order-weight="{{ (float) $order->total_weight_kg }}"
                                        data-order-method="{{ $order->delivery_method }}"
                                        data-order-amount="{{ $order->total_amount }}"
                                        data-order-status="{{ $order->status }}"
                                        data-order-notes="{{ $order->notes }}"
                                        data-order-date="{{ $order->formatted_date }}"
                                        onclick="openOrderDialog(this)"
                                    >Ubah Status</button>
                                </td>
                                <td class="px-3 py-4 text-center">
                                    <form method="POST" action="{{ route('orders.destroy', $order) }}" data-confirm-message="Hapus pesanan {{ $order->customer_name }}? Tindakan ini tidak dapat dibatalkan." onsubmit="return confirm(this.dataset.confirmMessage)">
                                        @csrf
                                        @method('DELETE')
                                        <button class="whitespace-nowrap rounded-md border border-red-200 bg-white px-2.5 py-1.5 text-[11px] font-medium text-red-600 hover:bg-red-50" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-12 text-center text-sm text-[#64705F]" colspan="9">Tidak ada pesanan yang sesuai dengan filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($orders->hasPages())
                <div class="border-t border-[#DCE5D5] px-4 py-3">
                    {{ $orders->links() }}
                </div>
            @endif
        </section>
    </div>

    <dialog id="order-edit-dialog" class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-xl overflow-y-auto rounded-2xl border border-gray-100 bg-white p-0 text-[#111827] shadow-2xl backdrop:bg-black/50">
        <form id="order-edit-form" method="POST" class="p-6 sm:p-7">
            @csrf
            @method('PATCH')
            <header class="flex items-start justify-between gap-4">
                <div>
                    <h2 id="order-edit-title" class="text-xl font-bold text-[#111827]">Ubah Pesanan Pelanggan</h2>
                    <p class="mt-1 text-sm text-[#6B7280]">Perbarui detail pesanan, metode pengiriman, atau status proses.</p>
                </div>
                <button class="-mr-1 -mt-1 rounded-lg p-1 text-2xl leading-none text-[#6B7280] hover:bg-gray-100 hover:text-[#374151]" type="button" aria-label="Tutup modal" onclick="closeOrderDialog()">&times;</button>
            </header>

            <section class="mt-5 flex flex-col justify-between gap-3 rounded-xl border border-[#DCE7D5] bg-[#EDF4E8] px-4 py-3 sm:flex-row sm:items-center" aria-label="Ringkasan pesanan">
                <div class="min-w-0">
                    <p id="order-summary-customer" class="truncate text-sm font-bold text-[#111827]"></p>
                    <p class="mt-1 text-xs text-[#6B7280]">Tanggal Pesan: <span id="order-summary-date"></span></p>
                </div>
                <div class="sm:text-right">
                    <p id="order-summary-amount" class="text-lg font-bold text-[#244B24]"></p>
                    <p class="mt-0.5 text-xs text-[#6B7280]">Total Berat: <span id="order-summary-weight"></span></p>
                </div>
            </section>

            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <label class="block text-sm font-medium text-[#374151]" for="edit-customer-name">
                    Nama Pelanggan
                    <input id="edit-customer-name" name="customer_name" type="text" maxlength="255" required class="mt-1.5 w-full rounded-lg border border-[#D1D5DB] bg-white px-3 py-2.5 text-sm font-normal text-[#111827] outline-none focus:border-[#52764A] focus:ring-2 focus:ring-[#52764A]/15">
                </label>
                <label class="block text-sm font-medium text-[#374151]" for="edit-customer-whatsapp">
                    No. Whatsapp
                    <input id="edit-customer-whatsapp" name="customer_whatsapp" type="tel" maxlength="24" required class="mt-1.5 w-full rounded-lg border border-[#D1D5DB] bg-white px-3 py-2.5 text-sm font-normal text-[#111827] outline-none focus:border-[#52764A] focus:ring-2 focus:ring-[#52764A]/15">
                </label>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <label class="block text-sm font-medium text-[#374151] sm:col-span-2" for="edit-order-summary">
                    Pesanan Varietas Melon
                    <input id="edit-order-summary" name="order_summary" type="text" maxlength="2000" required class="mt-1.5 w-full rounded-lg border border-[#D1D5DB] bg-white px-3 py-2.5 text-sm font-normal text-[#111827] outline-none focus:border-[#52764A] focus:ring-2 focus:ring-[#52764A]/15">
                </label>
                <label class="block text-sm font-medium text-[#374151]" for="edit-total-weight">
                    Berat (kg)
                    <input id="edit-total-weight" name="total_weight_kg" type="number" min="0.01" max="999999.99" step="0.01" required class="mt-1.5 w-full rounded-lg border border-[#D1D5DB] bg-white px-3 py-2.5 text-sm font-normal text-[#111827] outline-none focus:border-[#52764A] focus:ring-2 focus:ring-[#52764A]/15">
                </label>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <label class="block text-sm font-medium text-[#374151]" for="edit-delivery-method">
                    Metode Pengiriman
                    <select id="edit-delivery-method" name="delivery_method" required class="mt-1.5 w-full rounded-lg border border-[#D1D5DB] bg-white px-3 py-2.5 text-sm font-normal text-[#111827] outline-none focus:border-[#52764A] focus:ring-2 focus:ring-[#52764A]/15">
                        <option value="delivery">Kirim ke Alamat (Rp15.000)</option>
                        <option value="pickup">Ambil di Greenhouse</option>
                    </select>
                </label>
                <label class="block text-sm font-medium text-[#374151]" for="edit-total-amount">
                    Total Bayar (Rp)
                    <span class="mt-1.5 flex overflow-hidden rounded-lg border border-[#D1D5DB] bg-white focus-within:border-[#52764A] focus-within:ring-2 focus-within:ring-[#52764A]/15">
                        <span class="border-r border-[#D1D5DB] bg-gray-50 px-3 py-2.5 text-sm font-medium text-[#6B7280]">Rp</span>
                        <input id="edit-total-amount" name="total_amount" type="text" inputmode="numeric" pattern="[0-9]+([.][0-9]{3})*" maxlength="20" required class="min-w-0 flex-1 px-3 py-2.5 text-sm font-normal text-[#111827] outline-none">
                    </span>
                </label>
            </div>

            <fieldset class="mt-4">
                <legend class="text-sm font-medium text-[#374151]">Status Pesanan</legend>
                <input id="edit-order-status" name="status" type="hidden" value="pending">
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach ($statuses as $value => $label)
                        <button
                            type="button"
                            data-status-pill
                            data-status-value="{{ $value }}"
                            aria-pressed="false"
                            onclick="selectOrderStatus(this)"
                            class="inline-flex rounded-full border px-3.5 py-1.5 text-xs font-medium transition"
                        >{{ $label }}</button>
                    @endforeach
                </div>
            </fieldset>

            <label class="mt-4 block text-sm font-medium text-[#374151]" for="edit-order-notes">
                Catatan Pesanan
                <textarea id="edit-order-notes" name="notes" rows="3" maxlength="2000" class="mt-1.5 w-full resize-y rounded-lg border border-[#D1D5DB] bg-white px-3 py-2.5 text-sm font-normal text-[#111827] outline-none focus:border-[#52764A] focus:ring-2 focus:ring-[#52764A]/15"></textarea>
            </label>

            <footer class="mt-6 flex justify-end gap-3">
                <button class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50" type="button" onclick="closeOrderDialog()">Batal</button>
                <button class="rounded-lg bg-[#244B24] px-5 py-2 text-sm font-semibold text-white hover:bg-[#1B3A1B]" type="submit">Simpan Perubahan</button>
            </footer>
        </form>
    </dialog>

    <script>
        const orderEditDialog = document.getElementById('order-edit-dialog');
        const orderEditForm = document.getElementById('order-edit-form');
        const statusPillClasses = {
            selected: 'border-[#2E5A2C] bg-[#EEF6EC] text-[#244B24]',
            cancelled: 'border-red-300 bg-red-50 text-red-600',
            inactive: 'border-[#E5E7EB] bg-[#F9FAFB] text-[#4B5563] hover:border-[#9CA3AF]',
        };

        function formatOrderAmount(amount) {
            return `Rp${new Intl.NumberFormat('id-ID').format(Number(amount) || 0)}`;
        }

        function formatOrderWeight(weight) {
            return `${new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(Number(weight) || 0)} kg`;
        }

        function selectOrderStatus(button) {
            const selectedStatus = button.dataset.statusValue;
            document.getElementById('edit-order-status').value = selectedStatus;

            document.querySelectorAll('[data-status-pill]').forEach((pill) => {
                const active = pill.dataset.statusValue === selectedStatus;
                const activeClass = selectedStatus === 'cancelled' ? statusPillClasses.cancelled : statusPillClasses.selected;

                pill.className = `inline-flex rounded-full border px-3.5 py-1.5 text-xs font-medium transition ${active ? activeClass : statusPillClasses.inactive}`;
                pill.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
        }

        function openOrderDialog(button) {
            const orderId = button.dataset.orderId;

            orderEditForm.action = @json(route('orders.update', ['order' => '__ORDER__'])).replace('__ORDER__', orderId);
            document.getElementById('edit-customer-name').value = button.dataset.orderName;
            document.getElementById('edit-customer-whatsapp').value = button.dataset.orderWhatsapp;
            document.getElementById('edit-order-summary').value = button.dataset.orderSummary;
            document.getElementById('edit-total-weight').value = button.dataset.orderWeight;
            document.getElementById('edit-delivery-method').value = button.dataset.orderMethod;
            document.getElementById('edit-total-amount').value = new Intl.NumberFormat('id-ID').format(Number(button.dataset.orderAmount) || 0);
            document.getElementById('edit-order-notes').value = button.dataset.orderNotes;
            document.getElementById('order-summary-customer').textContent = `${button.dataset.orderName} · ${button.dataset.orderWhatsapp}`;
            document.getElementById('order-summary-date').textContent = button.dataset.orderDate;
            document.getElementById('order-summary-amount').textContent = formatOrderAmount(button.dataset.orderAmount);
            document.getElementById('order-summary-weight').textContent = formatOrderWeight(button.dataset.orderWeight);
            selectOrderStatus(document.querySelector(`[data-status-value="${button.dataset.orderStatus}"]`));
            orderEditDialog.showModal();
        }

        function closeOrderDialog() {
            orderEditDialog.close();
        }

        orderEditDialog.addEventListener('click', (event) => {
            if (event.target === orderEditDialog) {
                closeOrderDialog();
            }
        });
    </script>
@endsection
