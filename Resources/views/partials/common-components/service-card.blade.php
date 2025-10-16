<div class="card card-stretch corporate-card {{$bgClass}}" >
    <div class="card-body">
        <div class="d-flex align-items-center mb-5">
            <!-- Icon -->
            <div class="mr-5">
                {!! $icon !!}
            </div>
            <!-- Text -->
            <div>
                <h4 class="font-weight-bolder mb-0 text-primary">{{ $title }}</h4>
            </div>
        </div>
        <div class="@if($bgClass == 'bg-dark') text-white @else text-dark  @endif " >
            {!! $description !!}
        </div>
    </div>
</div>
