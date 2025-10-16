<div class="col-md-6 gutter-b">
    <div class="card corporate-card card-stretch">
        <div class="card-body">
            <h4>{{ $helpTopicCategory->sorting_order ? $helpTopicCategory->sorting_order . ' - ' . $helpTopicCategory->name : $helpTopicCategory->name }}</h4>
            @foreach($helpTopicCategory->helpTopicContents as $content)

                <a class="d-block p-2" href="javascript:void(0)" data-detail-url="{{ route('corporate.help-center.help-topics.show', $content->id) }}" onclick="showHelpTopicDetail(this)">
                    <svg class="font-size-sm" width="12" height="12" viewBox="0 0 33 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.8209 24.8864L24.2075 14.5L13.8209 4.11359L17.9343 0L32.4345 14.5L17.9343 29L13.8209 24.8864Z" fill="#464E5F"/>
                        <path d="M4.45338 0L18.9534 14.5L4.45338 29L0.339935 24.8864L10.7264 14.5L0.339935 4.11359L4.45338 0Z" fill="#464E5F"/>
                    </svg>
                    <span class="d-inline ml-2">{{ $content->title }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>
