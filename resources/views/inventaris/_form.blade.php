<div class="mb-3">
    <label for="nama_barang" class="form-label">Nama Barang</label>
    <input type="text" name="nama_barang" id="nama_barang" class="form-control"
        value="{{ old('nama_barang', $inventaris->nama_barang ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="jumlah" class="form-label">Jumlah</label>
    <input type="number" name="jumlah" id="jumlah" class="form-control"
        value="{{ old('jumlah', $inventaris->jumlah ?? 1) }}" required>
</div>

<div class="mb-3">
    <label for="kondisi" class="form-label">Kondisi</label>
    <input type="text" name="kondisi" id="kondisi" class="form-control"
        value="{{ old('kondisi', $inventaris->kondisi ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="lokasi" class="form-label">Lokasi</label>
    <input type="text" name="lokasi" id="lokasi" class="form-control"
        value="{{ old('lokasi', $inventaris->lokasi ?? '') }}" required>
</div>

<button type="submit" class="btn btn-primary">{{ $submit }}</button>
<a href="{{ route('inventaris.index') }}" class="btn btn-secondary">Batal</a>
