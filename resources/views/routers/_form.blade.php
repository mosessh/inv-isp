@csrf
<div class="card shadow-sm border-0">
  <div class="card-body">
    <h5 class="mb-4 text-primary">
      <i class="material-icons align-middle me-1">router</i> Router Details
    </h5>

    <div class="row g-4">

      {{-- Type --}}
      <div class="col-md-4">
        <label class="form-label fw-bold">Type</label>
        <select name="router_type" class="form-select shadow-sm" required>
          <option value="" disabled selected>-- Select router type --</option>
          @foreach(['starlink_kit','gateway','msp_kit','customer_kit'] as $t)
            <option value="{{ $t }}" @selected(old('router_type',$router->router_type ?? '')===$t)>
              {{ ucwords(str_replace('_',' ',$t)) }}
            </option>
          @endforeach
        </select>
      </div>

      {{-- Kit # --}}
      <div class="col-md-4">
        <label class="form-label fw-bold">Kit #</label>
        <input type="text" name="kit_number"
               value="{{ old('kit_number',$router->kit_number ?? '') }}"
               class="form-control shadow-sm"
               placeholder="e.g. KIT-12345">
      </div>

      {{-- Model --}}
      <div class="col-md-4">
        <label class="form-label fw-bold">Model</label>
        <input type="text" name="model"
               value="{{ old('model',$router->model ?? '') }}"
               class="form-control shadow-sm"
               placeholder="e.g. MikroTik RB4011">
      </div>

      {{-- MAC --}}
      <div class="col-md-4">
        <label class="form-label fw-bold">MAC Address</label>
        <input type="text" name="mac_address"
               value="{{ old('mac_address',$router->mac_address ?? '') }}"
               class="form-control shadow-sm"
               placeholder="e.g. AA:BB:CC:DD:EE:FF">
      </div>

      {{-- Activation Date --}}
      <div class="col-md-4">
        <label class="form-label fw-bold">Activation Date</label>
        <input type="date" name="activation_date"
               value="{{ old('activation_date', optional($router->activation_date ?? null)->toDateString()) }}"
               class="form-control shadow-sm">
      </div>

      {{-- Status --}}
      <div class="col-md-4">
        <label class="form-label fw-bold">Status</label>
        <select name="status" class="form-select shadow-sm" required>
          <option value="" disabled selected>-- Select status --</option>
          @foreach(['active','inactive','unknown'] as $s)
            <option value="{{ $s }}" @selected(old('status',$router->status ?? '')===$s)>
              {{ ucfirst($s) }}
            </option>
          @endforeach
        </select>
      </div>

      {{-- Region (Location) --}}
<div class="col-md-6">
  <label class="form-label fw-bold">Region</label>
  <select name="location_id" class="form-select shadow-sm">
    <option value="">-- Unassigned --</option>
    @foreach($locations as $id => $loc)
      <option value="{{ $id }}" 
        @selected(old('location_id', $router->location_id ?? '') == $id)>
        {{ $loc }}
      </option>
    @endforeach
  </select>
</div>


      {{-- Meta --}}
      <div class="col-md-6">
        <label class="form-label fw-bold">Meta (JSON)</label>
        <textarea name="meta" class="form-control shadow-sm" rows="3"
                  placeholder='e.g. {"firmware":"1.2.3","notes":"Installed Aug 2025"}'>{{ old('meta', isset($router)?json_encode($router->meta):'') }}</textarea>
        <small class="text-muted">Optional extra details stored in JSON format.</small>
      </div>
    </div>

    {{-- Actions --}}
    <div class="mt-4 d-flex justify-content-end gap-2">
      <a href="{{ route('routers.index') }}" class="btn btn-outline-secondary">
        <i class="material-icons align-middle">arrow_back</i> Cancel
      </a>
      <button type="submit" class="btn btn-primary shadow">
        <i class="material-icons align-middle">save</i> Save
      </button>
    </div>
  </div>
</div>

{{-- Current Devices --}}
<div class="card shadow-sm border-0 mt-4">
  <div class="card-header bg-light">
    <h6 class="mb-0 text-dark">
      <i class="material-icons me-1 text-primary">storage</i> Current Devices
    </h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-items-center mb-0">
        <thead class="table-light">
          <tr>
            <th>Kit #</th>
            <th>Type</th>
            <th>Model</th>
            <th>MAC</th>
            <th>Status</th>
            <th>Location</th>
            <th>Customer</th>
            <th>Access Points</th>
          </tr>
        </thead>
        <tbody>
          @forelse(\App\Models\Router::with('accessPoints')->latest()->take(5)->get() as $d)
            <tr>
              <td>{{ $d->kit_number }}</td>
              <td>{{ ucfirst(str_replace('_',' ',$d->router_type)) }}</td>
              <td>{{ $d->model }}</td>
              <td>{{ $d->mac_address }}</td>
              <td>
                <span class="badge bg-{{ $d->status==='active'?'success':($d->status==='inactive'?'secondary':'warning') }}">
                  {{ ucfirst($d->status) }}
                </span>
              </td>
              <td>{{ $d->location?->name ?? 'Unassigned' }}</td>
              <td>{{ $d->customer?->name ?? 'Unassigned' }}</td>
              <td>
                @if($d->accessPoints->count())
                  <ul class="list-unstyled mb-0">
                    @foreach($d->accessPoints as $ap)
                      <li><i class="material-icons text-success small">wifi</i> {{ $ap->ssid ?? $ap->model }}</li>
                    @endforeach
                  </ul>
                @else
                  <span class="text-muted">No APs</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center text-muted">No routers found</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
