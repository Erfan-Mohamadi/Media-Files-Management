@if (session('success'))
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="alert alert-success" role="alert">
                        <button class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        {{ session('success') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@if (session('error'))
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="alert alert-danger" role="alert">
                    <button class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    {{ session('error') }}
                </div>
            </div>
        </div>
    </div>
@endif
@if (session('warning'))
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="alert alert-warning" role="alert">
                    <button class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    {{ session('warning') }}
                </div>
            </div>
        </div>
    </div>
@endif
@if (session('info'))
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="alert alert-info" role="alert">
                    <button class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    {{ session('info') }}
                </div>
            </div>
        </div>
    </div>
@endif
