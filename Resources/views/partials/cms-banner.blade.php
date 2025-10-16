@if(getCorporateCMSContent($key))
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card card-custom gutter-b common-banner">
                <div class="card-body">
                    {!! getCorporateCMSContent($key) !!}
                </div>
            </div>
        </div>
    </div>
@endif
