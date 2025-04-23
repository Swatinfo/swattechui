@extends('swattech-ui::builder.layouts.app')

@section('title', 'SwatTechUI Builder')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <!-- Component Palette -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Components</h4>
                    </div>
                    <div class="card-body">
                        <div class="component-list">
                            @foreach ($components as $component)
                                <div class="component-item" data-type="{{ $component }}" draggable="true">
                                    @switch($component)
                                        @case('row')
                                            <i class="fas fa-grip-horizontal me-1"></i> Row
                                        @break

                                        @case('card')
                                            <i class="fas fa-square me-1"></i> Card
                                        @break

                                        @case('form')
                                            <i class="fas fa-clipboard-list me-1"></i> Form
                                        @break

                                        @case('input')
                                            <i class="fas fa-keyboard me-1"></i> Input Field
                                        @break

                                        @case('select')
                                            <i class="fas fa-caret-square-down me-1"></i> Select Field
                                        @break

                                        @case('textarea')
                                            <i class="fas fa-paragraph me-1"></i> Textarea
                                        @break

                                        @case('button')
                                            <i class="fas fa-mouse-pointer me-1"></i> Button
                                        @break

                                        @case('table')
                                            <i class="fas fa-table me-1"></i> Table
                                        @break

                                        @case('chart')
                                            <i class="fas fa-chart-bar me-1"></i> Chart
                                        @break

                                        @case('alert')
                                            <i class="fas fa-exclamation-triangle me-1"></i> Alert
                                        @break

                                        @case('modal')
                                            <i class="fas fa-window-maximize me-1"></i> Modal
                                        @break

                                        @default
                                            <i class="fas fa-puzzle-piece me-1"></i> {{ ucfirst($component) }}
                                    @endswitch
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Canvas Area -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Design Canvas</h4>
                        <div>
                            <button type="button" id="clear-canvas" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash-alt"></i> Clear
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="builder-canvas" class="builder-canvas">
                            <div class="canvas-placeholder">Drag components here to build your UI</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Properties Panel -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Properties</h4>
                    </div>
                    <div class="card-body">
                        <div id="properties-panel" class="properties-panel">
                            <div class="properties-placeholder">Select a component to edit its properties</div>
                        </div>
                    </div>
                </div>

                <!-- Generation Form -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h4 class="card-title">Generate Files</h4>
                    </div>
                    <div class="card-body">
                        <form id="generate-form">
                            <div class="mb-1">
                                <label class="form-label" for="view-name">View Name</label>
                                <input type="text" class="form-control" id="view-name" name="view-name"
                                    placeholder="e.g., dashboard" required>
                            </div>
                            <div class="mb-1">
                                <label class="form-label" for="view-path">View Path</label>
                                <input type="text" class="form-control" id="view-path" name="view-path"
                                    placeholder="resources/views" value="{{ $defaultPath }}">
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" id="generate-controller"
                                    name="generate-controller">
                                <label class="form-check-label" for="generate-controller">Generate Controller</label>
                            </div>
                            <div class="mt-2">
                                <button type="button" id="generate-btn" class="btn btn-primary">
                                    <i class="fas fa-code me-1"></i> Generate
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Result Modal -->
    <div class="modal fade" id="result-modal" tabindex="-1" aria-labelledby="resultModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resultModalLabel">Generated Files</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="result-message" class="alert alert-success mb-3">
                        Files have been generated successfully!
                    </div>
                    <h6>Generated Files:</h6>
                    <ul id="file-list" class="list-group mb-3">
                        <!-- File list will be populated dynamically -->
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // CSRF Token for AJAX requests
        const csrfToken = "{{ csrf_token() }}";
    </script>
    <script src="{{ asset('vendor/swattech-ui/js/builder.js') }}"></script>
@endpush
