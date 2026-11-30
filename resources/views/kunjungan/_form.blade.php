<div class="mb-3">
    <label for="pasien_id" class="form-label">Pasien</label>
    <select name="pasien_id" id="pasien_id"
            class="form-select @error('pasien_id') is-invalid @enderror">
        <option value="">-- Pilih Pasien --</option>
        @foreach ($pasiens as $p)
            <option value="{{ $p->id }}"
                @selected(old('pasien_id', $kunjungan->pasien_id ?? '') == $p->id)>
                {{ $p->nama }} ({{ $p->nik }})
            </option>
        @endforeach
    </select>
    @error('pasien_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="dokter_id" class="form-label">Dokter</label>
    <select name="dokter_id" id="dokter_id"
            class="form-select @error('dokter_id') is-invalid @enderror">
        <option value="">-- Pilih Dokter --</option>
        @foreach ($dokters as $d)
            <option value="{{ $d->id }}"
                @selected(old('dokter_id', $kunjungan->dokter_id ?? '') == $d->id)>
                {{ $d->nama }}
            </option>
        @endforeach
    </select>
    @error('dokter_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan</label>
    <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan"
           class="form-control @error('tanggal_kunjungan') is-invalid @enderror"
           value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan ?? date('Y-m-d')) }}">
    @error('tanggal_kunjungan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="keluhan" class="form-label">Keluhan</label>
    <textarea name="keluhan" id="keluhan" rows="3"
              class="form-control @error('keluhan') is-invalid @enderror">{{ old('keluhan', $kunjungan->keluhan ?? '') }}</textarea>
    @error('keluhan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="diagnosa" class="form-label">Diagnosa</label>
    <textarea name="diagnosa" id="diagnosa" rows="3"
              class="form-control @error('diagnosa') is-invalid @enderror">{{ old('diagnosa', $kunjungan->diagnosa ?? '') }}</textarea>
    @error('diagnosa')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select name="status" id="status"
            class="form-select @error('status') is-invalid @enderror">
        @foreach (['Menunggu', 'Selesai', 'Batal'] as $s)
            <option value="{{ $s }}"
                @selected(old('status', $kunjungan->status ?? 'Menunggu') == $s)>
                {{ $s }}
            </option>
        @endforeach
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Batal</a>