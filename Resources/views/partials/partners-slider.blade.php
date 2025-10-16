<style>
    .static-display {
       display: flex;
       justify-content: center;
       gap: 60px;
   }

   .static-display img {
       max-width: 260px; /* Adjust the size */
       height: auto;
       width: 100%;
       border-radius: 9px;
   }
   .owl-carousel.partner-logos{
       position: relative;
       padding: 15px 35px 0;
       display: flex;
       align-items: center;
   }
   .owl-carousel.partner-logos .owl-stage {
       display: flex;
       align-items: center;
   }

   .owl-carousel.partner-logos .owl-item {
       background: #fff;
       padding: 0 20px;

   }
   .owl-carousel.partner-logos .owl-item img {
       border-radius: 9px;
       max-width: 260px;
       width: 100%;
   }
   .partner-logos .owl-nav button {
       position: absolute;
       top: 0;
       bottom: 0;
       width: 30px;
       height: 30px;
       background: #fff !important;
       border-radius: 50%;
       margin: auto 0;
       box-shadow: 0px 0px 5px #00000069;
   }
   .partner-logos .owl-nav button.owl-next{
       right: 0;
   }
   .partner-logos .owl-nav button.owl-prev{
       left: 0;
   }
</style>

<div class="card corporate-card">
    <div class="card-body">
        <div class="row">
            <!-- Section Heading -->
            <div class="col-md-12 d-flex justify-content-between align-items-center">
                <h2 class="font-weight-boldest text-txb-orange">As Seen On</h2>
            </div>

            <!-- Carousel Section -->
            <div class="col-md-12 position-relative mt-5">
                @if(count($mediaLogos) > 2)
                    <div class="col-md-12">
                        <!-- Simple logo carousel slider -->
                        <div class="logo-slider-1">
                            <div class="owl-carousel partner-logos">
                                @foreach($mediaLogos as $logo)
                                    <div>
                                        <img src="{{isset($logo['logo_url']) ? $logo['logo_url'] : null }}" alt=" " class="w-100 h-100">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <!-- End Simple logo carousel slider -->
                    </div>
                @else
                    <div class="col-md-12">
                        <div class="static-display">
                            @foreach($mediaLogos as $logo)
                                <img src="{{ $logo['logo_url'] ?? '' }}" alt="Logo">
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    let mediaLogsCount =  {{ count($mediaLogos) }};
   function initPartnerSlider() {
       if(mediaLogsCount > 3) {
           mediaLogsCount = 4;
       } else if ( mediaLogsCount == 3 ) {
           mediaLogsCount = mediaLogsCount;
       }
       $('.owl-carousel.partner-logos').owlCarousel({
           loop:true,
           margin:15,
           responsiveClass:true,
           autoplay:true,
           autoplayTimeout:3000,
           autoplayHoverPause:true,
           animateOut: 'backOutLeft',
           responsive:{
               0:{
                   items:2,
                   nav:false
               },
               600:{
                   items:3,
                   nav:false
               },
               1000:{
                   items: mediaLogsCount,
                   nav:false
               }
           }
       });
   }
</script>
