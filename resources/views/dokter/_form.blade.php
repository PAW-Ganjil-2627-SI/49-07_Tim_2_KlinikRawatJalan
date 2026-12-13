<div class="form-group">
    <label for="nama">Nama Dokter</label>
    <input id="nama" type="text" name="nama" maxlength="100" required value="{{ old('nama', $dokter->nama ?? '') }}">
    @error('nama')<small class="error-text">{{ $message }}</small>@enderror
</div>
<div class="form-group">
    <label for="spesialisasi">Spesialisasi</label>
    <input id="spesialisasi" type="text" name="spesialisasi" maxlength="50" required value="{{ old('spesialisasi', $dokter->spesialisasi ?? '') }}">
    @error('spesialisasi')<small class="error-text">{{ $message }}</small>@enderror
</div>
<div class="form-group">
    <label for="no_sip">Nomor SIP</label>
    <input id="no_sip" type="text" name="no_sip" maxlength="50" required value="{{ old('no_sip', $dokter->no_sip ?? '') }}">
    @error('no_sip')<small class="error-text">{{ $message }}</small>@enderror
</div>
<div class="form-aksi">
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('dokter.index') }}" class="btn btn-secondary">Batal</a>
</div>
