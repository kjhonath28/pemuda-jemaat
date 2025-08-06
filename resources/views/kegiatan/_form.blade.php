<div class="mb-3">
    <label for="nama_kegiatan" class="form-label">Nama Kegiatan</label>
    <input type="text" name="nama_kegiatan" class="form-control"
        value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan ?? '') }}" required>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $kegiatan->tanggal ?? '') }}"
            required>
    </div>
    <div class="col-md-4 mb-3">
        <label for="waktu" class="form-label">Waktu</label>
        <input type="time" name="waktu" class="form-control" value="{{ old('waktu', $kegiatan->waktu ?? '') }}"
            required>
    </div>
    <div class="col-md-4 mb-3">
        <label for="tempat" class="form-label">Tempat</label>
        <input type="text" name="tempat" class="form-control" value="{{ old('tempat', $kegiatan->tempat ?? '') }}"
            required>
    </div>
</div>

<div class="mb-3">
    <label for="penanggung_jawab" class="form-label">Penanggung Jawab</label>
    <input type="text" name="penanggung_jawab" class="form-control"
        value="{{ old('penanggung_jawab', $kegiatan->penanggung_jawab ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $kegiatan->deskripsi ?? '') }}</textarea>
</div>

<button type="submit" class="btn btn-primary">{{ $button }}</button>
<a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">Kembali</a>
