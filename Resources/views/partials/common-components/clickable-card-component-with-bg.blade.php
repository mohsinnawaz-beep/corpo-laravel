<div class="card border-0 shadow-sm text-white gutter-b bgi-no-repeat"
    style="background-color: {{ $backgroundColor }}; border-radius: 10px 10px 45px 10px;
        background-position: left 1.25rem top 0rem;
        background-size: 70% auto; background-image: url({{getStorageUrl('images/corporate-images/Vector.png')}})" >

    <div class="d-flex align-items-start pt-6 px-0 justify-content-end">

        <div class="box-shadow-1 w-75"  style="background:rgba(0, 0, 0, 0.3);border-radius: 10px 0 0 30px;">
            <h4 class="px-4 py-2 font-weight-bolder mb-0">{{ $title }}</h4>
            <p class="bg-txb-green mb-0 px-4 py-2" style="border-radius: 0 0 0 30px;">
                {{ $description }}
            </p>
        </div>

    </div>

    <!-- Button -->
    <a @if(isset($buttonFunction) && $buttonFunction)  onclick="{{ $buttonFunction }}" @else href="{{ $buttonLink }}" target="_blank" @endif
        class="text-white font-weight-bolder px-10 py-2 text-right text-uppercase font-size-h4"
        style="background: {{ $backgroundColor }};
                background: {{ $buttonGradient }};
                border-radius: 10px 0px 50px 10px; ">
        {{ $buttonText }}
    </a>
</div>


