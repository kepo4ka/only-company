<div>
    <h2 class="mb-4">Dashboard</h2>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card card-stat">
                <div class="card-body">
                    <h6 class="text-muted small mb-2">Всего автомобилей</h6>
                    <p class="h3 mb-0">{{ $stats['total_cars'] }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card card-stat">
                <div class="card-body">
                    <h6 class="text-muted small mb-2">Доступные автомобили</h6>
                    <p class="h3 mb-0 text-success">{{ $stats['available_cars'] }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card card-stat">
                <div class="card-body">
                    <h6 class="text-muted small mb-2">Активные поездки</h6>
                    <p class="h3 mb-0 text-primary">{{ $stats['active_trips'] }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card card-stat">
                <div class="card-body">
                    <h6 class="text-muted small mb-2">Сотрудников</h6>
                    <p class="h3 mb-0">{{ $stats['total_users'] }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

