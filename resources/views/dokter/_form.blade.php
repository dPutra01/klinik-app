<div class="mb-3">
    <label for="nama" class="form-label">Nama Dokter</label>
    <input type="text" name="nama" id="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $dokter->nama ?? '') }}">
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="spesialis" class="form-label">Spesialis</label>
    <input type="text" name="spesialis" id="spesialis"
           class="form-control @error('spesialis') is-invalid @enderror"
           value="{{ old('spesialis', $dokter->spesialis ?? '') }}">
    @error('spesialis')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="no_hp" class="form-label">No. HP</label>
    <input type="text" name="no_hp" id="no_hp"
           class="form-control @error('no_hp') is-invalid @enderror"
           value="{{ old('no_hp', $dokter->no_hp ?? '') }}">
    @error('no_hp')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="poliklinik_id" class="form-label">Poliklinik</label>
    <select name="poliklinik_id" id="poliklinik_id"
            class="form-select @error('poliklinik_id') is-invalid @enderror">
        <option value="">-- Pilih Poliklinik --</option>
        @foreach ($polikliniks as $p)
            <option value="{{ $p->id }}"
                @selected(old('poliklinik_id', $dokter->poliklinik_id ?? '') == $p->id)>
                {{ $p->nama }}
            </option>
        @endforeach
    </select>
    @error('poliklinik_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('dokter.index') }}" class="btn btn-secondary">Batal</a>