<div class="row">
    <div class="col-md-3 mb-4">
        <button class="btn btn-outline-primary border-bottom-left-round" onclick="showHelpTopicCategorySection()">Go Back</button>
    </div>
    <div class="col-md-12 ">
        <h3 class="mb-4">{{ $helpTopic->category->name }}</h3>
        <h5 class="text-txb-orange mb-4">{{ $helpTopic->title }}</h5>
    </div>
    <div class="col-md-12 mb-4">
        {!! $helpTopic->content !!}
    </div>
    <div class="col-md-12">
        <a href="{{ route('corporate.help-center.contact-us.index', $helpTopic->id) }}" class="btn btn-primary border-bottom-left-round">Have questions? Click here to request clarification</a>
    </div>
</div>
