@extends('layouts.app')

@section('title', 'Tìm kiếm | ' . $query)
@section('meta_title', 'Tìm kiếm | ' . $query)
@section('meta_description', 'Tìm kiếm ' . (!empty($settings) ? $settings->meta_description : ''))
@section('meta_keywords', $settings->meta_keyword ?? '')

@section('content')
<main class="page-content">
    <section id="list-post" class="section_blogs">
        <div class="container">
        	<div class="row">
            	<div class="col-xs-12 col-sm-9 col-md-9">
                    <h2>Kết quả tìm kiếm cho: "{{ request('q') }}"</h2>
                
                    @if($posts->count())
                        @foreach($posts as $post)
                        <div class="col-md-12 col-sm-12 col-xs-12 nopadding list-post">
                            <div class="">
                                <figure class="col-md-4 col-sm-4 col-xs-12 nopadding">
                                   <a href="{{ url($post->slug) }}">
                                       @if (!empty($post->image))
                                            <img src="{{ $post->image }}" alt="{{ $post->title }}" class="attachment-category-size size-category-size wp-post-image">
                                        @endif
                                    </a>
                                </figure>
                                <div class="col-md-8 col-sm-8 col-xs-12 product-text-sec-box">
                                    <div class="product-lilte-headings">
                                        <a href="{{ url($post->slug) }}">
                                            {{ $post->title }}
                                        </a>
                                    </div>
                                    <div class="single-para">
                                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                                        {{ $post->created_at->format('d/m/Y') }}
                                    </div>
                                    <div class="excerpt-post">
                                       <p>{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt && trim($post->excerpt) != '' ? $post->excerpt : $post->content), 300) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                
                        {{-- Pagination --}}
                        <div class="text-center mt-4">
                            {{ $posts->appends(['q' => request('q')])->links() }}
                        </div>
                    @else
                        <p>Không tìm thấy bài viết phù hợp.</p>
                    @endif
                </div>
            <!-- sidebar -->
            <div class="col-xs-12 col-sm-3 col-md-3 hidden-xs sidebar-right" >
            	@include('partials.sidebar')
            </div>
        </div>
        </div>
    </section>
</main>
@endsection