@extends('layouts.dashboard.app')
@section('title')
@lang('site.add') @lang('site.Photos')
@endsection
@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <h1>@lang('site.Photos')</h1>

        <ol class="breadcrumb">
            <li><a href="{{ route('dashboard.welcome') }}"><i class="fa fa-dashboard"></i> @lang('site.dashboard')</a>
            </li>
            <li><a href="{{ route('dashboard.Photos.index') }}"> @lang('site.Photos')</a></li>
            <li class="active">@lang('site.add')</li>
        </ol>
    </section>

    <section class="content">

        <div class="box box-primary">

            <div class="box-header">
                <h3 class="box-title">@lang('site.add')</h3>
            </div>
            <div class="box-body">

                @include('partials._errors')

                <form action="{{ route('dashboard.Photos.store') }}" method="post" enctype="multipart/form-data">

                    {{ csrf_field() }}
                    {{ method_field('post') }}

                    <div class="form-group">
                        <label>@lang('site.title')</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}">
                    </div>

                    <div class="form-group">
                        <label>@lang('site.description')</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>@lang('site.position')</label>
                        <input type="number" name="position" min="0" step="1" class="form-control"
                            value="{{ old('position', $nextPosition) }}">
                    </div>

                    <div class="form-group">
                        <label>@lang('site.image')</label>
                        <input type="file" name="image" class="form-control image" accept="image/*">
                    </div>

                    <div class="form-group">
                        <img src="{{ asset('uploads/Photos/default.png') }}" style="width: 160px"
                            class="img-thumbnail image-preview" alt="">
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i>
                            @lang('site.add')</button>
                    </div>

                </form>

            </div>

        </div>

    </section>

</div>

@endsection
