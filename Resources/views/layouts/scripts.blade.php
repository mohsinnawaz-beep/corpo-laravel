<script>var HOST_URL = "https://preview.keenthemes.com/metronic/theme/html/tools/preview";</script>
<!--begin::Global Config(global config for global JS scripts)-->
<script src="{{mix('corporate/js/config.js')}}"></script>
<!--end::Global Config-->
<!--begin::Global Theme Bundle(used by all pages)-->
<script src="{{mix('corporate/plugins/global/plugins.bundle.js')}}"></script>
<script src="{{mix('corporate/plugins/custom/prismjs/prismjs.bundle.js')}}"></script>
<script src="{{mix('corporate/js/scripts.bundle.js')}}"></script>
<!--end::Global Theme Bundle-->
<!--begin::Page Vendors(used by this page)-->
<!--end::Page Vendors-->
<!--begin::Page Scripts(used by this page)-->
<!--end::Page Scripts-->
<!--begin::Custom Scripts-->
<script src="{{mix('corporate/js/ajax-request.js')}}"></script>
<script src="{{mix('corporate/js/common.js')}}"></script>
<!--End::Custom Scripts-->

@stack('scripts')

<script>
    $(document).ready(function () {
        $('.card.common-banner').each(function (index) {
            if (index % 2 === 0) {
                $(this).css('background-color', '#CEFAEC');
            } else {
                $(this).css('background-color', '#bddaf7');
            }
        });
    });
    function truncateTitles(className, textCount) {
        const elements = document.querySelectorAll(`.${className}`);

        elements.forEach(element => {
            const title = element.textContent.trim();

            if (title.length > textCount) {
                element.textContent = title.substring(0, textCount) + '...'; // Add ellipsis if truncated
            }
        });
    }


    let videoModal = $('#video-modal');

    function initVideoModal() {
        videoModal.modal('show');
        videoModal.on('hidden.bs.modal', function () {
            $('#video-player').attr('src', $('#video-player').attr('src'));
        });
    }
</script>

