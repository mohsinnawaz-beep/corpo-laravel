<div class="banner-block-wrapper pt-10 pb-20 mb-8 d-flex flex-column justify-content-center" style="
    background-image:url('{{ getStorageUrl('images/corporate-images/corporat-banner-img.png') }}');
    border-radius: 0px 0px 50px 150px;">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="mt-48">
                    <h1 class="text-white display-4">{{$heading1}}</h1>
                    @if(!empty($heading2))<h1 class="text-white font-weight-boldest display-4">
                        {{$heading2}}</h1>
                    @endif

                    @if(!empty($homePageSection))
                        <div class="mt-10 py-5 px-10 mb-10 d-inline-block" style="background: rgba(0, 0, 0, 0.1);border-radius: 10px 10px 10px 40px;">
                            <h1 class="text-white font-weight-bold">{{$homePageSection}}</h1>
                            <p class="text-white font-size-lg">TextBehind® offers the Most Practical and Effective Process to Eliminate Contraband from <br> Inmate Mail, and to Reduce Mailroom Operational Costs through Intelligent Automation <br> and Process Efficiencies.</p>
                        </div>
                        <div>
                            <a href="{{ route('corporate.help-center.contact-us.index')}}" class="btn bg-white text-txb-orange px-10 font-size-h5" style="border-radius: 10px 10px 10px 30px;">
                                Learn More & Schedule a Demo
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container">
    @include('system-banner', ['key' => 'system_banner'])
    @include('corporate::partials.cms-banner', ['key' => 'corporate_portal_banner'])
</div>
