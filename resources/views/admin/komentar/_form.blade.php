<form class="komentar-form" method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @include('admin.komentar._errors')

    <label for="author_name">Nama pelanggan
        <input id="author_name" name="author_name" type="text" value="{{ old('author_name', $komentar?->author_name) }}" required>
    </label>

    <label for="commented_at">Tanggal
        <input id="commented_at" name="commented_at" type="date" value="{{ old('commented_at', $komentar?->commented_at?->format('Y-m-d')) }}" required>
    </label>

    <label for="melon_id">Produk
        <select id="melon_id" name="melon_id" required>
            <option value="">Pilih jenis melon</option>
            @foreach ($melons as $melon)
                <option value="{{ $melon->id }}" @selected((string) old('melon_id', $komentar?->melon_id) === (string) $melon->id)>{{ $melon->nama }}</option>
            @endforeach
        </select>
    </label>

    <label for="body">Isi komentar
        <textarea id="body" name="body" rows="5" required>{{ old('body', $komentar?->body) }}</textarea>
    </label>

    <label for="status">Status
        <select id="status" name="status" required>
            @foreach (['tampil' => 'Tampil', 'disembunyikan' => 'Disembunyikan', 'tinjauan' => 'Perlu Tinjauan'] as $statusValue => $statusLabel)
                <option value="{{ $statusValue }}" @selected(old('status', $komentar?->status ?? 'tampil') === $statusValue)>{{ $statusLabel }}</option>
            @endforeach
        </select>
    </label>

    <div class="komentar-form-actions">
        <a class="form-cancel" href="{{ route('admin.komentar') }}">Batal</a>
        <button class="form-submit" type="submit">{{ $submitLabel }}</button>
    </div>
</form>
