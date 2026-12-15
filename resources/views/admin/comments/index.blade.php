@extends('layouts.admin')

@section('title', 'Kelola Komentar')

@section('content')
    <div class="mx-auto max-w-7xl font-sans">
        <header class="mb-7">
            <h1 class="text-[30px] font-bold tracking-[-0.02em] text-[#111827] sm:text-[32px]">Kelola Komentar</h1>
            <p class="mt-1 text-sm text-[#5C6B5A]">Lihat komentar pelanggan pada produk melon BUMDes Berseri.</p>
        </header>

        <section class="overflow-hidden rounded-xl border border-[#DCE5D5] bg-[#EDF2E9]" aria-label="Daftar komentar pelanggan">
            <div class="divide-y divide-[#DCE5D5]">
                @forelse ($comments as $comment)
                    <article class="px-5 py-4 sm:px-6">
                        <div class="flex flex-col justify-between gap-1 sm:flex-row sm:items-center">
                            <h2 class="font-semibold text-[#111827]">{{ $comment->author_name }}</h2>
                            <time class="text-xs text-[#6B7280]" datetime="{{ $comment->commented_at?->toIso8601String() }}">
                                {{ $comment->commented_at?->locale('id')->translatedFormat('d M Y, H.i') }}
                            </time>
                        </div>
                        <p class="mt-1 text-xs font-medium text-[#2D5A27]">{{ $comment->melon?->nama ?? 'Produk melon' }}</p>
                        <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-[#374151]">{{ $comment->body }}</p>
                    </article>
                @empty
                    <p class="px-5 py-12 text-center text-sm text-[#64705F]">Belum ada komentar pelanggan.</p>
                @endforelse
            </div>
            @if ($comments->hasPages())
                <div class="border-t border-[#DCE5D5] px-4 py-3">
                    {{ $comments->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
