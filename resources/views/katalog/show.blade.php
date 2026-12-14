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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class="d-flex min-vh-100 flex-column bg-detail-page font-sans text-copy">
    @include('components.storefront-header')

    <main class="flex-grow-1 py-4 py-lg-5">
        <div class="container">
            <nav class="mb-4 d-flex flex-wrap align-items-center gap-2 small" aria-label="Breadcrumb">
                <a class="text-secondary text-decoration-none hover-forest" href="{{ route('katalog.index') }}">Katalog Melon</a>
                <img class="flex-shrink-0" src="{{ asset('images/product-detail-icons/chevron-right.svg') }}" width="14" height="14" alt="">
                <span class="fw-medium text-black">{{ $melon->jenis }}</span>
            </nav>

            @if (session('success'))
                <p class="alert alert-success mb-4" role="status">{{ session('success') }}</p>
            @endif

            <article class="detail-panel rounded-4 border border-neutral-soft p-3 p-lg-4 shadow-sm">
                <div class="row g-4">
                    <section class="col-12 col-lg-6 d-flex min-width-0 flex-column gap-3" aria-label="Foto dan spesifikasi produk">
                        <div class="detail-image-frame position-relative overflow-hidden rounded-4 border border-neutral-soft bg-detail-image">
                            <img
                                class="detail-image position-absolute top-0 start-0 h-100 w-100 object-fit-cover"
                                src="{{ $melon->detail_image_url ?? $melon->image_url }}"
                                alt="{{ $melon->nama }} segar hasil panen {{ $melon->greenhouse }}"
                                fetchpriority="high"
                            >
                            <span class="position-absolute top-0 start-0 m-3 rounded-pill bg-detail-badge px-3 py-2 small fw-semibold letter-spacing-wide text-forest-700">
                                {{ $melon->detail_badge_label ?? $melon->status }} • {{ $melon->greenhouse }}
                            </span>
                        </div>

                        <dl class="row g-2 g-sm-3 mb-0">
                            <div class="col-4">
                                <div class="detail-spec h-100 rounded-4 border border-neutral-soft bg-white p-3">
                                    <dt class="small text-forest-700">Tingkat Manis</dt>
                                    <dd class="mt-1 mb-0 fw-semibold text-forest-700">
                                        {{ is_numeric($melon->tingkat_manis) ? number_format((float) $melon->tingkat_manis, 1, ',', '.').'° Brix' : $melon->tingkat_manis }}
                                    </dd>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="detail-spec h-100 rounded-4 border border-neutral-soft bg-white p-3">
                                    <dt class="small text-forest-700">Bobot Rata-rata</dt>
                                    <dd class="mt-1 mb-0 fw-semibold text-forest-700">{{ $melon->estimasi_berat }}</dd>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="detail-spec h-100 rounded-4 border border-neutral-soft bg-white p-3">
                                    <dt class="small text-forest-700">Kualitas</dt>
                                    <dd class="mt-1 mb-0 fw-semibold text-forest-700">{{ $melon->kualitas }}</dd>
                                </div>
                            </div>
                        </dl>
                    </section>

                    <section class="col-12 col-lg-6 d-flex min-width-0 flex-column gap-3" aria-label="Informasi dan pemesanan produk">
                        <div>
                            <span class="d-inline-flex rounded-pill bg-detail-badge px-3 py-2 small fw-semibold letter-spacing-wide text-forest-700 inset-shadow-detail">
                                Jenis {{ $melon->jenis }}
                            </span>
                            <h1 class="mt-2 mb-0 font-display fs-2 fw-bold lh-sm letter-spacing-tight text-black">{{ $melon->nama }}</h1>
                            <p class="mt-2 mb-0 d-flex align-items-baseline gap-2 border-bottom border-neutral-soft pb-3">
                                <span class="font-display fs-2 fw-bold letter-spacing-tight text-forest-700">Rp{{ number_format($melon->harga_per_kg, 0, ',', '.') }}</span>
                                <span class="small text-secondary">/ kg</span>
                            </p>
                            <p class="mt-3 mb-0 text-secondary detail-description">{{ $melon->deskripsi }}</p>
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-3 rounded-4 border border-neutral-soft bg-detail-badge p-3 inset-shadow-detail">
                            <div class="d-flex align-items-center gap-2 small fw-semibold text-forest-700">
                                <img class="flex-shrink-0" src="{{ asset('images/product-detail-icons/stock-box.svg') }}" width="20" height="20" alt="">
                                <span>Stok Panen Tersedia</span>
                            </div>
                            <strong class="flex-shrink-0 fw-semibold text-forest-700">{{ $melon->stok_kg }} kg</strong>
                        </div>

                        <div id="order" class="pt-1">
                            <div class="row g-3 align-items-end">
                                <div class="col-12 col-sm-5">
                                    <p class="mb-1 small fw-semibold letter-spacing-wide text-forest-700">Jumlah Pesanan (kg)</p>
                                    <div class="d-flex align-items-center overflow-hidden rounded-3 border border-neutral-soft bg-white inset-shadow-detail quantity-control">
                                        <a
                                            class="quantity-step d-flex h-100 flex-shrink-0 align-items-center justify-content-center fw-semibold text-forest-700 {{ $quantity <= 1 ? 'pe-none opacity-40' : '' }}"
                                            href="{{ route('produk.show', ['slug' => $slug, 'qty' => max(1, $quantity - 1)]) }}#order"
                                            aria-label="Kurangi jumlah pesanan"
                                            @if ($quantity <= 1) aria-disabled="true" @endif
                                        >−</a>
                                        <span class="flex-grow-1 text-center small fw-semibold text-forest-700" aria-live="polite">{{ $quantity }}</span>
                                        <a
                                            class="quantity-step d-flex h-100 flex-shrink-0 align-items-center justify-content-center fw-semibold text-forest-700 {{ $quantity >= $melon->stok_kg ? 'pe-none opacity-40' : '' }}"
                                            href="{{ route('produk.show', ['slug' => $slug, 'qty' => min(max(1, $melon->stok_kg), $quantity + 1)]) }}#order"
                                            aria-label="Tambah jumlah pesanan"
                                            @if ($quantity >= $melon->stok_kg) aria-disabled="true" @endif
                                        >+</a>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-7">
                                    <div class="d-flex align-items-center justify-content-between gap-2 rounded-3 border border-neutral-soft bg-detail-summary px-3 inset-shadow-detail quantity-summary">
                                        <span class="small text-forest-700">Estimasi Subtotal</span>
                                        <strong class="text-nowrap fw-semibold text-forest-700">Rp{{ number_format($melon->harga_per_kg * $quantity, 0, ',', '.') }}</strong>
                                    </div>
                                </div>
                            </div>

                            @error('quantity')
                                <p class="mt-2 mb-0 small text-danger">{{ $message }}</p>
                            @enderror

                            <form class="mt-3" method="POST" action="{{ route('cart.store') }}">
                                @csrf
                                <input type="hidden" name="melon_id" value="{{ $melon->id }}">
                                <input type="hidden" name="quantity" value="{{ $quantity }}">
                                <button
                                    class="btn detail-cta d-flex w-100 align-items-center justify-content-center gap-2 px-4 py-3 fw-bold text-white"
                                    type="submit"
                                    @disabled($melon->stok_kg < 1)
                                >
                                    <img class="flex-shrink-0" src="{{ asset('images/product-detail-icons/cart-white.svg') }}" width="16" height="16" alt="">
                                    Tambah ke Keranjang
                                </button>
                            </form>
                        </div>
                    </section>
                </div>
            </article>

            <section id="comments" class="mt-4 rounded-4 border border-detail-comments-border bg-detail-panel p-3 p-lg-4" aria-labelledby="comments-heading">
                <header class="border-bottom border-detail-comments-border pb-3">
                    <h2 id="comments-heading" class="mb-0 font-sans fs-5 fw-semibold letter-spacing-tight text-black">Komentar ({{ $comments->count() }})</h2>
                </header>

                <form class="mt-3 d-flex flex-column gap-2" method="POST" action="{{ route('produk.comments.store', $slug) }}">
                    @csrf
                    <label class="small fw-medium text-black" for="comment-body">Tulis Komentar</label>
                    <textarea
                        class="form-control comment-textarea border-detail-comments-border text-black"
                        id="comment-body"
                        name="body"
                        rows="2"
                        maxlength="2000"
                        placeholder="Tulis komentar Anda di sini..."
                        required
                    >{{ old('body') }}</textarea>
                    @error('body')
                        <p class="mb-0 small text-danger">{{ $message }}</p>
                    @enderror
                    <div class="d-flex align-items-center justify-content-end gap-2">
                        <a class="btn btn-sm btn-outline-secondary detail-cancel" href="{{ route('produk.show', $slug) }}#comments">Batal</a>
                        <button class="btn btn-sm detail-cta px-3 fw-bold text-white" type="submit">Kirim Komentar</button>
                    </div>
                </form>

                <ul class="detail-comments-list mt-3 border-top border-detail-comments-border">
                    @forelse ($comments as $comment)
                        <li class="py-3">
                            <div class="d-flex flex-wrap align-items-center gap-2 small">
                                <strong class="fw-semibold letter-spacing-wide text-black">{{ $comment->author_name }}</strong>
                                <span class="text-detail-comment-copy" aria-hidden="true">•</span>
                                <time class="text-detail-comment-copy" datetime="{{ $comment->commented_at->toDateString() }}">{{ $comment->commented_at->locale('id')->translatedFormat('d M Y') }}</time>
                            </div>
                            <p class="mt-1 mb-0 small detail-comment-copy">{{ $comment->body }}</p>
                        </li>
                    @empty
                        <li class="py-3 small detail-comment-copy">Belum ada komentar. Jadilah yang pertama berbagi pengalaman.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </main>

    @include('components.storefront-footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
