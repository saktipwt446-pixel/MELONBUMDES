<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#315c35">
    <meta name="description" content="Detail {{ $melon->nama }} dari BUMDes Berseri, Desa Kebocoran.">
    <title>{{ $melon->nama }} — Melon Golden</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="storefront-detail flex min-h-screen flex-col bg-detail-page font-sans text-copy antialiased">
    @include('components.storefront-header')

    <main class="w-full flex-1 px-4 pb-8 pt-6 sm:px-6 sm:pt-8">
        <div class="mx-auto max-w-site">
            <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs" aria-label="Breadcrumb">
                <a class="text-gray-600 transition hover:text-forest-700" href="{{ route('katalog.index') }}">Katalog Melon</a>
                <img class="shrink-0" src="{{ asset('images/product-detail-icons/chevron-right.svg') }}" width="14" height="14" alt="">
                <span class="font-medium text-black">{{ $melon->jenis }}</span>
            </nav>

            @if (session('success'))
                <p class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">{{ session('success') }}</p>
            @endif

            <article class="product-detail-card rounded-2xl border border-gray-200 bg-detail-panel p-4 shadow-sm sm:p-8">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-8">
                    <section class="flex min-w-0 flex-col gap-4 lg:col-span-6" aria-label="Foto dan spesifikasi produk">
                        <div class="product-image-frame relative aspect-4/3 overflow-hidden rounded-2xl border border-gray-200 bg-detail-image">
                            <img
                                class="h-full w-full object-cover object-center"
                                src="{{ $melon->detail_image_url ?? $melon->image_url }}"
                                alt="{{ $melon->nama }} segar hasil panen {{ $melon->greenhouse }}"
                                fetchpriority="high"
                            >
                            <span class="absolute left-3 top-3 rounded-full bg-detail-badge px-3.5 py-1.5 text-xs font-semibold tracking-wide text-forest-700">
                                {{ $melon->detail_badge_label ?? $melon->status }} • {{ $melon->greenhouse }}
                            </span>
                        </div>

                        <dl class="grid grid-cols-3 gap-2 sm:gap-3">
                            <div class="rounded-2xl border border-gray-200 bg-white p-3 inset-shadow-detail sm:p-4">
                                <dt class="text-xs text-forest-700">Tingkat Manis</dt>
                                <dd class="mt-1 text-sm font-semibold text-forest-700 sm:text-base">
                                    {{ is_numeric($melon->tingkat_manis) ? number_format((float) $melon->tingkat_manis, 1, ',', '.').'° Brix' : $melon->tingkat_manis }}
                                </dd>
                            </div>
                            <div class="rounded-2xl border border-gray-200 bg-white p-3 inset-shadow-detail sm:p-4">
                                <dt class="text-xs text-forest-700">Bobot Rata-rata</dt>
                                <dd class="mt-1 text-sm font-semibold text-forest-700 sm:text-base">{{ $melon->estimasi_berat }}</dd>
                            </div>
                            <div class="rounded-2xl border border-gray-200 bg-white p-3 inset-shadow-detail sm:p-4">
                                <dt class="text-xs text-forest-700">Kualitas</dt>
                                <dd class="mt-1 text-sm font-semibold text-forest-700 sm:text-base">{{ $melon->kualitas }}</dd>
                            </div>
                        </dl>
                    </section>

                    <section class="flex min-w-0 flex-col gap-4 lg:col-span-6" aria-label="Informasi dan pemesanan produk">
                        <div>
                            <span class="inline-flex rounded-full bg-detail-badge px-3 py-1 text-xs font-semibold tracking-wide text-forest-700 inset-shadow-detail">
                                Jenis {{ $melon->jenis }}
                            </span>
                            <h1 class="mt-2 font-display text-3xl font-bold leading-tight tracking-tight text-black sm:text-[32px]">{{ $melon->nama }}</h1>
                            <p class="mt-2 flex items-baseline gap-2 border-b border-gray-200 pb-3">
                                <span class="font-display text-3xl font-bold tracking-tight text-forest-700">Rp{{ number_format($melon->harga, 0, ',', '.') }}</span>
                                <span class="text-sm text-gray-600">/ kg</span>
                            </p>
                            <p class="mt-3 text-sm leading-6 text-gray-600">{{ $melon->deskripsi }}</p>
                        </div>

                        <div class="flex items-center justify-between gap-3 rounded-2xl border border-gray-200 bg-detail-badge p-4 inset-shadow-detail">
                            <div class="flex items-center gap-2.5 text-sm font-semibold text-forest-700">
                                <img class="shrink-0" src="{{ asset('images/product-detail-icons/stock-box.svg') }}" width="20" height="20" alt="">
                                <span>Stok Panen Tersedia</span>
                            </div>
                            <strong class="shrink-0 text-sm font-semibold text-forest-700 sm:text-base">{{ $melon->stok_kg }} kg</strong>
                        </div>

                        <div id="order" class="pt-1">
                            <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-12 sm:gap-4">
                                <div class="sm:col-span-5">
                                    <p class="mb-1.5 text-xs font-semibold tracking-wide text-forest-700">Jumlah Pesanan (kg)</p>
                                    <div class="flex h-11 items-center overflow-hidden rounded-xl border border-gray-200 bg-white inset-shadow-detail">
                                        <a
                                            class="grid h-full w-11 shrink-0 place-items-center text-base font-semibold text-forest-700 transition hover:bg-product-badge {{ $quantity <= 1 ? 'pointer-events-none opacity-40' : '' }}"
                                            href="{{ route('produk.show', ['slug' => $slug, 'qty' => max(1, $quantity - 1)]) }}#order"
                                            aria-label="Kurangi jumlah pesanan"
                                            @if ($quantity <= 1) aria-disabled="true" @endif
                                        >−</a>
                                        <span class="flex-1 text-center text-sm font-semibold text-forest-700" aria-live="polite">{{ $quantity }}</span>
                                        <a
                                            class="grid h-full w-11 shrink-0 place-items-center text-base font-semibold text-forest-700 transition hover:bg-product-badge {{ $quantity >= $melon->stok_kg ? 'pointer-events-none opacity-40' : '' }}"
                                            href="{{ route('produk.show', ['slug' => $slug, 'qty' => min(max(1, $melon->stok_kg), $quantity + 1)]) }}#order"
                                            aria-label="Tambah jumlah pesanan"
                                            @if ($quantity >= $melon->stok_kg) aria-disabled="true" @endif
                                        >+</a>
                                    </div>
                                </div>
                                <div class="flex h-11 items-center justify-between gap-2 rounded-xl border border-gray-200 bg-detail-summary px-3 inset-shadow-detail sm:col-span-7">
                                    <span class="text-xs text-forest-700 sm:text-sm">Estimasi Subtotal</span>
                                    <strong class="whitespace-nowrap text-base font-semibold text-forest-700 sm:text-xl">Rp{{ number_format($melon->harga * $quantity, 0, ',', '.') }}</strong>
                                </div>
                            </div>

                            @error('quantity')
                                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                            @enderror

                            <form class="mt-3" method="POST" action="{{ route('cart.store') }}">
                                @csrf
                                <input type="hidden" name="melon_id" value="{{ $melon->id }}">
                                <input type="hidden" name="quantity" value="{{ $quantity }}">
                                <button
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-detail-cta px-6 py-3.5 text-sm font-extrabold text-white transition hover:bg-detail-cta-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-detail-cta-hover disabled:cursor-not-allowed disabled:opacity-50"
                                    type="submit"
                                    @disabled($melon->stok_kg < 1)
                                >
                                    <img class="shrink-0" src="{{ asset('images/product-detail-icons/cart-white.svg') }}" width="16" height="16" alt="">
                                    Tambah ke Keranjang
                                </button>
                            </form>
                        </div>
                    </section>
                </div>
            </article>

            <section id="comments" class="product-comments mt-6 rounded-2xl border border-detail-comments-border bg-detail-panel p-5 sm:p-8" aria-labelledby="comments-heading">
                <header class="border-b border-detail-comments-border pb-4">
                    <h2 id="comments-heading" class="font-sans text-xl font-semibold tracking-tight text-black sm:text-2xl">Komentar ({{ $comments->count() }})</h2>
                </header>

                <form class="mt-4 space-y-3" method="POST" action="{{ route('produk.comments.store', $slug) }}">
                    @csrf
                    <label class="block text-sm font-medium text-black" for="comment-body">Tulis Komentar</label>
                    <textarea
                        class="block min-h-14 w-full resize-none rounded-xl border border-detail-comments-border bg-white px-3.5 py-2.5 text-sm text-black placeholder:text-detail-comment-copy focus:border-forest-700 focus:outline-none focus:ring-2 focus:ring-forest-700/15"
                        id="comment-body"
                        name="body"
                        rows="2"
                        maxlength="2000"
                        placeholder="Tulis komentar Anda di sini..."
                        required
                    >{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-sm text-red-700">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center justify-end gap-2">
                        <a class="rounded-xl border border-detail-comment-border bg-white px-4 py-2 text-xs font-semibold text-black transition hover:bg-gray-50" href="{{ route('produk.show', $slug) }}#comments">Batal</a>
                        <button class="rounded-xl bg-detail-cta px-5 py-2 text-sm font-bold text-white transition hover:bg-detail-cta-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-detail-cta-hover" type="submit">Kirim Komentar</button>
                    </div>
                </form>

                <ul class="mt-4 divide-y divide-detail-comments-border border-t border-detail-comments-border">
                    @forelse ($comments as $comment)
                        <li class="py-4">
                            <div class="flex flex-wrap items-center gap-x-2 text-sm">
                                <strong class="font-semibold tracking-wide text-black">{{ $comment->author_name }}</strong>
                                <span class="text-detail-comment-copy" aria-hidden="true">•</span>
                                <time class="text-detail-comment-copy" datetime="{{ $comment->commented_at->toDateString() }}">{{ $comment->commented_at->locale('id')->translatedFormat('d M Y') }}</time>
                            </div>
                            <p class="mt-1.5 text-sm leading-6 text-detail-comment-copy">{{ $comment->body }}</p>
                        </li>
                    @empty
                        <li class="py-4 text-sm text-detail-comment-copy">Belum ada komentar. Jadilah yang pertama berbagi pengalaman.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </main>

    @include('components.storefront-footer')
</body>
</html>
