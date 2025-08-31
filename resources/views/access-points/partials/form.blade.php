<div class="card shadow-sm border-0">
  <div class="card-header bg-light">
    <h5 class="mb-0 text-dark">{{ $title }}</h5>
  </div>
  <div class="card-body">
    <div class="row g-4">

      <div class="col-md-4">
        <label class="form-label fw-bold">AP Code</label>
        <input type="text" name="ap_code" value="{{ old('ap_code',$ap->ap_code ?? '') }}" class="form-control shadow-sm" placeholder="AP-001">
      </div>

      <div class="col-md-4">
        <label class="form-label fw-bold">Model</label>
        <input type="text" name="model" value="{{ old('model',$ap->model ?? '') }}" class="form-control shadow-sm" placeholder="Ubiquiti, MikroTik...">
      </div>

      <div class="col-md-4">
        <label class="form-label fw-bold">MAC Address</label>
        <input type="text" name="mac_address" value="{{ old('mac_address',$ap->mac_address ?? '') }}" class="form-control shadow-sm" placeholder="00:1A:2B:3C:4D:5E">
      </div>

      <div class="col-md-4">
        <label class="form-label fw-bold">Router</label>
        <select name="router_id" class="form-select shadow-sm">
          <option value="">-- Unassigned --</option>
          @foreach($routers as $id=>$kit)
            <option value="{{ $id }}" @selected(old('router_id',$ap->router_id ?? '')==$id)>{{ $kit }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label fw-bold">Location</label>
        <select name="location_id" class="form-select shadow-sm">
          <option value="">-- Unassigned --</option>
          @foreach($locations as $id=>$loc)
            <option value="{{ $id }}" @selected(old('location_id',$ap->location_id ?? '')==$id)>{{ $loc }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label fw-bold">Installation Date</label>
        <input type="date" name="installation_date" value="{{ old('installation_date',$ap->installation_date ?? '') }}" class="form-control shadow-sm">
      </div>

      <div class="col-md-4">
        <label class="form-label fw-bold">Status</label>
        <select name="status" class="form-select shadow-sm" required>
          @foreach(['active','inactive','unknown'] as $s)
            <option value="{{ $s }}" @selected(old('status',$ap->status ?? '')==$s)>{{ ucfirst($s) }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label fw-bold">GIS Code</label>
        <input type="text" name="gis_code" value="{{ old('gis_code',$ap->gis_code ?? '') }}" class="form-control shadow-sm" placeholder="Geo123">
      </div>

      <div class="col-md-4">
        <label class="form-label fw-bold">Photo URL</label>
        <input type="url" name="photo_url" value="{{ old('photo_url',$ap->photo_url ?? '') }}" class="form-control shadow-sm" placeholder="http://...">
      </div>
    </div>

    <div class="mt-4 d-flex justify-content-end gap-2">
      <a href="{{ route('access-points.index') }}" class="btn btn-outline-secondary">
        <i class="material-icons align-middle">arrow_back</i> Cancel
      </a>
      <button type="submit" class="btn btn-primary shadow">
        <i class="material-icons align-middle">save</i> Save
      </button>
    </div>
  </div>
</div>
