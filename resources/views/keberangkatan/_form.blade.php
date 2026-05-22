<div class="mb-3">
    <label class="form-label">Kapal</label>
    <select name="kapal_id" class="form-control" required>
        <option value="">Pilih Kapal</option>
        @foreach($kapals as $kapal)
            <option value="{{ $kapal->id }}" {{ old('kapal_id', optional($keberangkatan ?? null)->kapal_id) == $kapal->id ? 'selected' : '' }}>{{ $kapal->nama }} ({{ $kapal->tipe }})</option>
        @endforeach
    </select>
    @error('kapal_id')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Pelabuhan</label>
    <select name="pelabuhan_id" class="form-control" required>
        <option value="">Pilih Pelabuhan</option>
        @foreach($pelabuhans as $pelabuhan)
            <option value="{{ $pelabuhan->id }}" {{ old('pelabuhan_id', optional($keberangkatan ?? null)->pelabuhan_id) == $pelabuhan->id ? 'selected' : '' }}>{{ $pelabuhan->nama }} ({{ $pelabuhan->kota }})</option>
        @endforeach
    </select>
    @error('pelabuhan_id')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Tujuan</label>
    <input type="text" name="tujuan" class="form-control" value="{{ old('tujuan', optional($keberangkatan ?? null)->tujuan) }}" required>
    @error('tujuan')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Waktu Berangkat</label>
    <input type="datetime-local" name="waktu_berangkat" class="form-control" value="{{ old('waktu_berangkat', optional(optional($keberangkatan ?? null)->waktu_berangkat)->format('Y-m-d\\TH:i')) }}">
    @error('waktu_berangkat')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Waktu Tiba</label>
    <input type="datetime-local" name="waktu_tiba" class="form-control" value="{{ old('waktu_tiba', optional(optional($keberangkatan ?? null)->waktu_tiba)->format('Y-m-d\\TH:i')) }}">
    @error('waktu_tiba')<div class="text-danger">{{ $message }}</div>@enderror
</div>
