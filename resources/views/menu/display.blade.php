@if($typeId == 2)
<div class="form-group">
    <label class="control-label col-md-4" for="url">@lang('english.URL') :</label>
    <div class="col-md-8">
        {!! Form::text('url', null, ['id'=> 'title', 'class' => 'form-control']) !!}
        <span class="text-danger">{{ $errors->first('url') }}</span>
    </div>
</div>
@elseif($typeId == 5)
<div class="form-group">
    <label class="control-label col-md-4" for="content">@lang('english.CONTENT_CATEGORY') :<span class="text-danger"> *</span></label>
    <div class="col-md-8">
        {!! Form::select('content_cat_id', $contentCatList, null, ['class' => 'form-control js-source-states', 'id' => 'contentCatId']) !!}
    </div>
</div>
{{-- @elseif($typeId == 16)
<div class="form-group">
    <label class="control-label col-md-4" for="pcategoryId">@lang('english.SELECT_PUBLICATION_CATEGORY') :<span class="text-danger"> *</span></label>
    <div class="col-md-8">
        {!! Form::select('pcategory_id', $publicationCatList, null, ['class' => 'form-control js-source-states', 'id' => 'pcategoryId']) !!}
    </div>
</div>
@elseif($typeId == 35)
<div class="form-group">
    <label class="control-label col-md-4" for="programId">@lang('english.PROGRAM') :<span class="text-danger"> *</span></label>
    <div class="col-md-8">
        {!! Form::select('program_id', $programList, null, ['class' => 'form-control js-source-states', 'id' => 'programId']) !!}
    </div>
</div> --}}
@elseif(!empty($catId))
    <div class="form-group">
        <label class="control-label col-md-4" for="content">@lang('english.CONTENT') :<span class="text-danger"> *</span></label>
        <div class="col-md-8">
            {!! Form::select('content_id', $contentList, null, ['class' => 'form-control js-source-states', 'id' => 'contentId']) !!}
        </div>
    </div>


{{-- @elseif($typeId == 36)
<div class="form-group">
    <label class="control-label col-md-4" for="contentCatId">@lang('english.CONTENT_CATEGORY') :<span class="text-danger"> *</span></label>
    <div class="col-md-8">
        {!! Form::select('content_cat_id', $contentCatList, null, ['class' => 'form-control js-source-states', 'id' => 'contentCatId']) !!}
    </div>
</div> --}}


{{-- <div class="form-group">
    <label class="control-label col-md-4" for="layoutTypeId">@lang('english.DEFAULT_LAYOUT') :<span class="text-danger"> *</span></label>
    <div class="col-md-8">
        {!! Form::select('layout_type_id', $layoutList, null, ['class' => 'form-control js-source-states', 'id' => 'layoutTypeId']) !!}
    </div>
</div> --}}
{{-- <div class="form-group">
    <label class="control-label col-md-4 mt-checkbox" for="showCatIntro">@lang('english.SHOW_CATEGORY_INTRO') :</label>
    <div class="col-md-8 checkbox-center md-checkbox has-success" style="margin: 0 15px">
        <input type="hidden" name="show_cat_intro" value="0">
        {!! Form::checkbox('show_cat_intro',1,false, ['id' => 'showCatIntro', 'class'=> 'md-check']) !!}
        <label for="showCatIntro">
            <span class="inc"></span>
            <span class="check mark-caheck"></span>
            <span class="box mark-caheck"></span>
            @lang('english.FOR_SHOWING_CATEGORY_INTRO_DESC')
        </label>
    </div>
</div> --}}
@else
<div></div>
@endif
