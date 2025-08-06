<div class="mb-3">
    <label class="form-label">Tanggal Pelayanan</label>
    <input type="date" name="tanggal_pelayanan" class="form-control"
        value="{{ old('tanggal_pelayanan', $evaluasi->tanggal_pelayanan ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Jenis Pelayanan</label>
    <select name="jenis_pelayanan" class="form-select" required>
        <option value="" disabled selected>Pilih Jenis</option>
        @foreach (['MC', 'Pujian', 'Musik', 'Multimedia', 'Doa', 'Pengkotbah'] as $jenis)
            <option value="{{ $jenis }}"
                {{ old('jenis_pelayanan', $evaluasi->jenis_pelayanan ?? '') == $jenis ? 'selected' : '' }}>
                {{ $jenis }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Nama Pelayan</label>
    <input type="text" name="nama_pelayan" class="form-control"
        value="{{ old('nama_pelayan', $evaluasi->nama_pelayan ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Penilai</label>
    <input type="text" name="penilai" class="form-control" value="{{ old('penilai', $evaluasi->penilai ?? '') }}"
        required>
</div>

<div class="mb-3">
    <label class="form-label">Nilai (1–10)</label>
    <input type="number" name="nilai" class="form-control" min="1" max="10"
        value="{{ old('nilai', $evaluasi->nilai ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Komentar</label>
    <textarea name="komentar" class="form-control" rows="3">{{ old('komentar', $evaluasi->komentar ?? '') }}</textarea>
</div>

<button type="submit" class="btn btn-primary">{{ $button }}</button>
<a href="{{ route('evaluasi.index') }}" class="btn btn-secondary">Kembali</a>
