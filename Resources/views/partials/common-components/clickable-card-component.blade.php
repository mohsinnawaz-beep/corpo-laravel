<div class="card border-0 shadow-sm text-white gutter-b"
    style="background-color: {{ $backgroundColor }}; border-radius: 10px 10px 45px 10px;">
    <div class="d-flex align-items-start p-6">
    <!-- Icon -->
        <div class="mr-5">
            {!! $icon !!}
        </div>

        <!-- Text -->
        <div>
            <h4 class="font-weight-bolder mb-1">{{ $title }}</h4>
            <p class="mb-0">
                {{ $description }}
            </p>
        </div>
    </div>

    <!-- Button -->
    <a @if(isset($buttonFunction) && $buttonFunction)  onclick="{{ $buttonFunction }}" @else href="{{ $buttonLink }}" target="_blank" @endif
        class="text-white font-weight-bolder px-10 py-2 text-right text-uppercase font-size-h4"
        style="background: {{ $backgroundColor }};
                background: {{ $buttonGradient }};
                border-radius: 10px 0px 50px 10px; cursor: pointer;" @if($dropDown) data-toggle="dropdown" @endif>
        {{ $buttonText }}
    </a>
    @if($dropDown)
        <div class="dropdown-menu p-0 m-0 dropdown-menu-right dropdown-menu-anim-up dropdown-menu-lg top-bar-dropdown">
            @include('corporate::partials.quick-action')
        </div>
    @endif
</div>
