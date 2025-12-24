@extends('layouts/contentNavbarLayout')

@section('title', 'MES - Industrial Engineering')

@section('content')
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title mb-0">Industrial Engineering Dashboard</h4>
          <small class="text-muted">Process Optimization & Efficiency</small>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 mb-4">
              <div class="card h-100">
                <div class="card-body text-center">
                  <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-primary"><i
                        class="icon-base bx bx-time icon-2x"></i></span>
                  </div>
                  <h5 class="card-title">Time Studies</h5>
                  <p class="card-text text-muted">Work measurement and standards</p>
                  <span class="badge bg-primary">Coming Soon</span>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-4">
              <div class="card h-100">
                <div class="card-body text-center">
                  <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-success"><i
                        class="icon-base bx bx-line-chart icon-2x"></i></span>
                  </div>
                  <h5 class="card-title">Process Analysis</h5>
                  <p class="card-text text-muted">Efficiency and bottleneck analysis</p>
                  <span class="badge bg-success">Coming Soon</span>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-4">
              <div class="card h-100">
                <div class="card-body text-center">
                  <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-info"><i class="icon-base bx bx-cog icon-2x"></i></span>
                  </div>
                  <h5 class="card-title">Layout Optimization</h5>
                  <p class="card-text text-muted">Facility and workstation design</p>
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
