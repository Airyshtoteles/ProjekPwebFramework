@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-gear me-2"></i>Pengaturan Situs</h4>
</div>

<form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @foreach ($groups as $group_key => $settings)
    <div class="dashboard-card mb-3">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi {{ $group_info[$group_key]['icon'] ?? 'bi-sliders' }} me-2"></i>
                {{ $group_info[$group_key]['label'] ?? ucfirst($group_key) }}
            </h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach ($settings as $s)
                <div class="col-md-{{ $s->setting_type === 'textarea' ? '12' : '6' }}">
                    <label class="form-label fw-semibold">{{ $s->label }}</label>
                    @if ($s->setting_type === 'textarea')
                        <textarea name="setting_{{ $s->setting_key }}" class="form-control" rows="3">{{ $s->setting_value }}</textarea>
                    @elseif ($s->setting_type === 'boolean')
                        <div class="form-check mt-1">
                            <input type="checkbox" name="setting_{{ $s->setting_key }}" id="setting_{{ $s->setting_key }}" class="form-check-input" value="1" {{ $s->setting_value ? 'checked' : '' }}>
                            <label class="form-check-label" for="setting_{{ $s->setting_key }}">Aktifkan</label>
                        </div>
                    @elseif ($s->setting_type === 'image')
                        @if ($s->setting_value)
                            <div class="mb-1">
                                <img src="{{ get_upload_url($s->setting_value) }}" class="img-thumbnail" style="max-height:80px;">
                            </div>
                        @endif
                        <input type="hidden" name="current_{{ $s->setting_key }}" value="{{ $s->setting_value }}">
                        <input type="file" name="setting_{{ $s->setting_key }}" class="form-control" accept="image/*">
                    @else
                        <input type="text" name="setting_{{ $s->setting_key }}" class="form-control" value="{{ $s->setting_value }}">
                    @endif
                    @if ($s->deskripsi)
                        <small class="text-muted">{{ $s->deskripsi }}</small>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endforeach

    @if (empty($groups))
    <div class="dashboard-card">
        <div class="card-body text-center text-muted py-5">
            <i class="bi bi-gear fs-1 mb-2"></i>
            <p>Belum ada pengaturan yang tersedia.</p>
        </div>
    </div>
    @endif

    <div class="text-end mt-3">
        <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save me-1"></i>Simpan Semua Pengaturan</button>
    </div>
</form>
@endsection
