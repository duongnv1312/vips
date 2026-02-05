@extends('layouts.app')

@section('title', $page->meta_title ?? $page->title)
@section('meta_description', $page->meta_description ?? '')
@section('meta_keywords', $page->meta_keyword ?? '')

@section('content')
    <div class="container">
    	<div class="layout_page" >
            <h1>{{ $page->title }}</h1>
            <div class="news-detail" id="more-info" >
                {!! $page->content !!}
            </div>
        </div>
    </div>
@endsection