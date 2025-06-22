<div class="form-group">
    <label class="control-label col-md-4" for="content">@lang('english.CONTENT') :<span
            class="text-danger"> *</span></label>
    <div class="col-md-8">
        {!! Form::select('content_id', $contentList, null, [
            'class' => 'form-control js-source-states',
            'id' => 'contentId',
        ]) !!}
    </div>
</div>
