<style>
    #kt_float_video {
        height: 36px;
        position: fixed;
        bottom: 200px;
        right: 5px;
        cursor: pointer;
        z-index: 100;
    }

    #kt_float_video iframe {
        background: #fff;
        border:1px solid #464e5f1a;
    }

    .videoCloseBtn {
        position: absolute;
        top: 9px;
        right: 9px;
        background-color: #000000e6;
        color: white;
        border: none;
        border-radius: 4px;
        padding: 0 5px;
        cursor: pointer;
        font-size: 16px;
    }
    .videoCloseBtn i {
        color: #fff;
    }
    .videoCloseBtn:hover {
        background-color: #00adef;
    }
    .videoCloseBtn:hover i{
        color: #000000e6;
    }
</style>
<!--begin::Scrolltop-->
<div id="kt_scrolltop" class="scrolltop">
    <span class="svg-icon">
        <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Up-2.svg-->
        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                height="24px" viewBox="0 0 24 24" version="1.1">
            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                <polygon points="0 0 24 0 24 24 0 24"/>
                <rect fill="#000000" opacity="0.3" x="11" y="10" width="2" height="10" rx="1"/>
                <path
                    d="M6.70710678,12.7071068 C6.31658249,13.0976311 5.68341751,13.0976311 5.29289322,12.7071068 C4.90236893,12.3165825 4.90236893,11.6834175 5.29289322,11.2928932 L11.2928932,5.29289322 C11.6714722,4.91431428 12.2810586,4.90106866 12.6757246,5.26284586 L18.6757246,10.7628459 C19.0828436,11.1360383 19.1103465,11.7686056 18.7371541,12.1757246 C18.3639617,12.5828436 17.7313944,12.6103465 17.3242754,12.2371541 L12.0300757,7.38413782 L6.70710678,12.7071068 Z"
                    fill="#000000" fill-rule="nonzero"/>
            </g>
        </svg>
        <!--end::Svg Icon-->
    </span>
</div>
<!--end::Scrolltop-->

<div id="kt_float_video" class="border-bottom-left-round">
    <button class="videoCloseBtn" onclick="closeVideo()">
        <i class="fa fa-close"></i>
    </button>

    <iframe
        src="https://player.vimeo.com/video/212802551?color=f04e23&title=0&byline=0&portrait=0&autoplay=1&muted=1"
        frameborder="0"
        allow="autoplay; fullscreen; picture-in-picture"
        allowfullscreen
        class="w-100 border-bottom-left-round">
    </iframe>
</div>

<script>
    function closeVideo() {
        document.getElementById("kt_float_video").remove();
    }
</script>

@include('corporate::partials.video-modal')
