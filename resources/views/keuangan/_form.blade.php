<div class="mb-3">
    <label for="tanggal" class="form-label">Tanggal</label>
    <input type="date" name="tanggal" id="tanggal" class="form-control" required
        value="{{ old('tanggal', $keuangan->tanggal ?? now()->toDateString()) }}">
</div>

<div class="mb-3">
    <label for="jenis" class="form-label">Jenis</label>
    <select name="jenis" id="jenis" class="form-select" required>
        <option value="pemasukan" {{ old('jenis', $keuangan->jenis ?? '') == 'pemasukan' ? 'selected' : '' }}>Pemasukan
        </option>
        <option value="pengeluaran" {{ old('jenis', $keuangan->jenis ?? '') == 'pengeluaran' ? 'selected' : '' }}>
            Pengeluaran</option>
    </select>
</div>

<div class="mb-3">
    <label for="kategori" class="form-label">Kategori</label>
    <input type="text" name="kategori" id="kategori" class="form-control" required
        value="{{ old('kategori', $keuangan->kategori ?? '') }}">
</div>

<div class="mb-3">
    <label for="jumlah" class="form-label">Jumlah</label>
    <input type="number" name="jumlah" id="jumlah" class="form-control" step="0.01" required
        value="{{ old('jumlah', $keuangan->jumlah ?? '') }}">
</div>

<div class="mb-3">
    <label for="keterangan" class="form-label">Keterangan</label>
    <textarea name="keterangan" id="keterangan" class="form-control">{{ old('keterangan', $keuangan->keterangan ?? '') }}</textarea>
</div>

<button type="submit" class="btn btn-primary">{{ $submit }}</button>
<a href="{{ route('keuangan.index') }}" class="btn btn-secondary">Batal</a>
