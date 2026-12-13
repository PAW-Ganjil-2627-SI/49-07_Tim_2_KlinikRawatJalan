<div class="form-group">
    <label for="nama_obat">Nama Obat</label>
    <input id="nama_obat" name="nama_obat" type="text" maxlength="100" required value="{{ old('nama_obat', $obat->nama_obat ?? '') }}">
    @error('nama_obat')<small class="error-text">{{ $message }}</small>@enderror
</div>
<div class="form-group">
    <label for="kategori">Kategori</label>
    <input id="kategori" name="kategori" type="text" maxlength="50" required value="{{ old('kategori', $obat->kategori ?? '') }}" placeholder="Contoh: Antibiotik">
    @error('kategori')<small class="error-text">{{ $message }}</small>@enderror
</div>
<div class="form-group">
    <label for="sediaan">Sediaan</label>
    <select id="sediaan" name="sediaan" required>
        @foreach(['Tablet', 'Sirup', 'Kapsul'] as $jenis)
            <option value="{{ $jenis }}" @selected(old('sediaan', $obat->sediaan ?? '') === $jenis)>{{ $jenis }}</option>
        @endforeach
    </select>
    @error('sediaan')<small class="error-text">{{ $message }}</small>@enderror
</div>
<div class="form-group">
    <label for="pabrikan">Pabrikan</label>
    <input id="pabrikan" name="pabrikan" type="text" maxlength="100" required value="{{ old('pabrikan', $obat->pabrikan ?? '') }}">
    @error('pabrikan')<small class="error-text">{{ $message }}</small>@enderror
</div>
<div class="form-group">
    <label for="harga">Harga (Rp)</label>
    <input id="harga" name="harga" type="number" min="0" step="1" required value="{{ old('harga', $obat->harga ?? '') }}">
    @error('harga')<small class="error-text">{{ $message }}</small>@enderror
</div>
<div class="form-group">
    <label for="stok">Stok</label>
    <input id="stok" name="stok" type="number" min="0" step="1" required value="{{ old('stok', $obat->stok ?? '') }}">
    @error('stok')<small class="error-text">{{ $message }}</small>@enderror
</div>
