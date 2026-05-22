<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" class="form-control" value="{{ old('nama', optional($kapal ?? null)->nama) }}" required>
    @error('nama')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Tipe</label>
    <input type="text" name="tipe" class="form-control" value="{{ old('tipe', optional($kapal ?? null)->tipe) }}">
    @error('tipe')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Kapasitas</label>
    <input type="number" name="kapasitas" class="form-control" value="{{ old('kapasitas', optional($kapal ?? null)->kapasitas) }}">
    @error('kapasitas')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Registrasi</label>
    <input type="text" name="registrasi" class="form-control" value="{{ old('registrasi', optional($kapal ?? null)->registrasi) }}">
    @error('registrasi')<div class="text-danger">{{ $message }}</div>@enderror
</div>
