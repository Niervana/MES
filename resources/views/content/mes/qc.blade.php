@extends('layouts/contentNavbarLayout')

@section('title', 'MES - QC (Quality Control)')

@section('content')
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title mb-0">QC Dashboard</h4>
          <small class="text-muted">Quality Control & Assurance</small>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 mb-4">
              <div class="card h-100">
                <div class="card-body text-center">
                  <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-primary"><i
                        class="icon-base bx bx-search icon-2x"></i></span>
                  </div>
                  <h5 class="card-title">Incoming Inspection</h5>
                  <p class="card-text text-muted">Check raw materials quality</p>
                  <span class="badge bg-primary">Coming Soon</span>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-4">
              <div class="card h-100">
                <div class="card-body text-center">
                  <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-success"><i
                        class="icon-base bx bx-check-circle icon-2x"></i></span>
                  </div>
                  <h5 class="card-title">In-Process QC</h5>
                  <p class="card-text text-muted">Monitor production quality</p>
                  <span class="badge bg-success">Coming Soon</span>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-4">
              <div class="card h-100">
                <div class="card-body text-center">
                  <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-info"><i
                        class="icon-base bx bx-package icon-2x"></i></span>
                  </div>
                  <h5 class="card-title">Final Inspection</h5>
                  <p class="card-text text-muted">Outgoing product quality check</p>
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
