<style>
    @media (min-width: 380px) {
        .dropdown-menu.dropdown-menu-lg {
            width: 500px;
        }
    }
</style>
<div class="row row-paddingless">
    {{-- Item --}}
    <div class="col-4">
        <a href="{{ route('customer.login') }}" class="d-block p-5 text-center bg-hover-light border-right">
            <span>
                <img class="max-w-100" src="{{getStorageUrl('images/logos/corporate-logo.svg')}}" alt="customer logo" style="min-height:66px;"/>
            </span>
            <span class="d-block text-dark-75 font-weight-bold mt-3 mb-1">Family & Friends Portal</span>
        </a>
    </div>

    {{-- Item --}}
    <div class="col-4">
        <a href="{{ route('customer.login') }}" class="d-block p-5 text-center bg-hover-light border-right">
            <span>
                <img class="max-w-100" src="{{getStorageUrl('images/svg/docs_logo_full.svg')}}" alt="customer logo" style="min-height:66px;"/>
            </span>
            <span class="d-block text-dark-75 font-weight-bold mt-3 mb-1">TextBehind® DOCS Portal</span>
        </a>
    </div>

    {{-- Item --}}
    <div class="col-4">
        <a href="{{ route('cammp.login') }}" class="d-block p-5 text-center bg-hover-light">
            <span>
                <img class="max-w-100" src="{{getStorageUrl('images/svg/cammp-logo.svg')}}" alt="customer logo" style="min-height:66px;"/>
            </span>
            <span class="d-block text-dark-75 font-weight-bold mt-3 mb-1">Correctional Facility Portal</span>
        </a>
    </div>

</div>
