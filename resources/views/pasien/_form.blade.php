<div class="mb-3">
    <label for="nama" class="form-label">Nama Pasien</label>
    <input type="text" name="nama" id="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $pasien->nama ?? '') }}">
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="nik" class="form-label">NIK (16 digit)</label>
    <input type="text" name="nik" id="nik" maxlength="16"
           class="form-control @error('nik') is-invalid @enderror"
           value="{{ old('nik', $pasien->nik ?? '') }}">
    @error('nik')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
           class="form-control @error('tanggal_lahir') is-invalid @enderror"
           value="{{ old('tanggal_lahir', $pasien->tanggal_lahir ?? '') }}">
    @error('tanggal_lahir')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
    <select name="jenis_kelamin" id="jenis_kelamin"
            class="form-select @error('jenis_kelamin') is-invalid @enderror">
        <option value="">-- Pilih --</option>
        @foreach (['Laki-laki', 'Perempuan'] as $jk)
            <option value="{{ $jk }}"
                @selected(old('jenis_kelamin', $pasien->jenis_kelamin ?? '') == $jk)>
                {{ $jk }}
            </option>
        @endforeach
    </select>
    @error('jenis_kelamin')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="no_hp" class="form-label">No. HP</label>
    <input type="text" name="no_hp" id="no_hp"
           class="form-control @error('no_hp') is-invalid @enderror"
           value="{{ old('no_hp', $pasien->no_hp ?? '') }}">
    @error('no_hp')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="alamat" class="form-label">Alamat</label>
    <textarea name="alamat" id="alamat" rows="3"
              class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $pasien->alamat ?? '') }}</textarea>
    @error('alamat')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('pasien.index') }}" class="btn btn-secondary">Batal</a>