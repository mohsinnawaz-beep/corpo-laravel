<div class="bg-white py-25">
    <div class="container">
        <div class="row bgi-no-repeat banner-bottom-wrapper" style="background-image: url({{getStorageUrl('images/svg/corporate_banner-bottom.svg')}});background-position: right top -17px;">
            <div class="col-md-7 gutter-b">
                <div>
                    <h1 class="text-txb-orange gutter-b display-4">Partnership and Collaborative Opportunities</h1>
                    <p>TextBehind® is a progressive and forward-thinking team of highly motivated, and talented individuals.
                        We believe in team-work on all levels of progress and innovation.</p>
                    <p>You’re encouraged to contact TextBehind today to start the conversation, if you are:</p>
                    <ul class="list-unstyled mb-12">
                        <li class="d-flex align-items-center mb-2"><i class="fa fa-genderless text-txb-orange icon-lg mr-3"></i><span>Service Provider in the Corrections Industry (Telecom, JMS, Commissory)</span></li>
                        <li class="d-flex align-items-center mb-2"><i class="fa fa-genderless text-txb-orange icon-lg mr-3"></i><span>Hardware Manufacturer (Tablets, Kiosks, Video Visitation Units)</span></li>
                        <li class="d-flex align-items-center mb-2"><i class="fa fa-genderless text-txb-orange icon-lg mr-3"></i><span>Innovator (Software Engineer, Entrepreneur)</span></li>
                        <li class="d-flex align-items-center mb-2"><i class="fa fa-genderless text-txb-orange icon-lg mr-3"></i><span>Non-Profit (Ministry, Church or Charity)</span></li>
                        <li class="d-flex align-items-center mb-2"><i class="fa fa-genderless text-txb-orange icon-lg mr-3"></i><span>Educational Institution (School, College, University, Publisher)</span></li>
                        <li class="d-flex align-items-center mb-2"><i class="fa fa-genderless text-txb-orange icon-lg mr-3"></i><span>Social Worker (Rehab, Health, Hospital, Social Justice Activist)</span></li>
                        <li class="d-flex align-items-center"><i class="fa fa-genderless text-txb-orange icon-lg mr-3"></i><span>Media (News Media, Blogger, Filmmaker, YouTuber, Social Media Influencer)</span></li>
                    </ul>
                    <div>
                        <a href="{{ route('corporate.help-center.contact-us.index')}}" class="btn bg-txb-green text-white shadow pl-9" style="border-radius: 10px 10px 10px 30px">Contact TextBehind Today</a>
                    </div>
                </div>
            </div>
        </div>
        @if(isset($mediaLogos) && $mediaLogos)
            <div class="row gutter-t">
                @include('corporate::partials.partners-slider',['mediaLogos' => $mediaLogos])
            </div>
        @endif
    </div>
</div>
