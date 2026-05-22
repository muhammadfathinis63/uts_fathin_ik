<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" class="form-control" value="{{ old('nama', optional($pelabuhan ?? null)->nama) }}" required>
    @error('nama')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Kota</label>
    <input type="text" name="kota" class="form-control" value="{{ old('kota', optional($pelabuhan ?? null)->kota) }}">
    @error('kota')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Kapasitas</label>
    <input type="number" name="kapasitas" class="form-control" value="{{ old('kapasitas', optional($pelabuhan ?? null)->kapasitas) }}">
    @error('kapasitas')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Alamat</label>
    <textarea name="alamat" class="form-control">{{ old('alamat', optional($pelabuhan ?? null)->alamat) }}</textarea>
    @error('alamat')<div class="text-danger">{{ $message }}</div>@enderror
</div>
