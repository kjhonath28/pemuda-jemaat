<div class="mb-3">
    <label>Judul</label>
    <input type="text" name="judul" class="form-control" value="{{ old('judul', $rapat->judul) }}" required>
</div>

<div class="mb-3">
    <label>Tanggal</label>
    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $rapat->tanggal) }}" required>
</div>

<div class="mb-3">
    <label>Waktu</label>
    <input type="time" name="waktu" class="form-control" value="{{ old('waktu', $rapat->waktu) }}" required>
</div>

<div class="mb-3">
    <label>Tempat</label>
    <input type="text" name="tempat" class="form-control" value="{{ old('tempat', $rapat->tempat) }}" required>
</div>

<div class="mb-3">
    <label>Peserta</label>
    <textarea name="peserta" class="form-control" required>{{ old('peserta', $rapat->peserta) }}</textarea>
</div>

<div class="mb-3">
    <label>Hasil</label>
    <textarea name="hasil" class="form-control">{{ old('hasil', $rapat->hasil) }}</textarea>
</div>

<div class="mb-3">
    <label>Lampiran</label>
    <input type="file" name="lampiran" class="form-control">
    @if ($rapat->lampiran)
        <p>Lampiran saat ini: <a href="{{ Storage::url($rapat->lampiran) }}" target="_blank">Lihat</a></p>
    @endif
</div>
