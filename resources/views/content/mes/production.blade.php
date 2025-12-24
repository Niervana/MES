@extends('layouts/contentNavbarLayout')

@section('title', 'MES - Production')

@section('content')
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title mb-0">Production Dashboard</h4>
          <small class="text-muted">Manufacturing Process Control</small>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 mb-4">
              <div class="card h-100">
                <div class="card-body text-center">
                  <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-primary"><i
                        class="icon-base bx bx-scissors icon-2x"></i></span>
                  </div>
                  <h5 class="card-title">Cutting</h5>
                  <p class="card-text text-muted">Fabric cutting and preparation</p>
                  <span class="badge bg-primary">Coming Soon</span>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-4">
              <div class="card h-100">
                <div class="card-body text-center">
                  <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-success"><i
                        class="icon-base bx bx-needle icon-2x"></i></span>
                  </div>
                  <h5 class="card-title">Sewing</h5>
                  <p class="card-text text-muted">Garment assembly and stitching</p>
                  <span class="badge bg-success">Coming Soon</span>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-4">
              <div class="card h-100">
                <div class="card-body text-center">
                  <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-info"><i
                        class="icon-base bx bx-check-double icon-2x"></i></span>
                  </div>
                  <h5 class="card-title">Finishing</h5>
                  <p class="card-text text-muted">Final inspection and packaging</p>
                  <span class="badge bg-info">Coming Soon</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
