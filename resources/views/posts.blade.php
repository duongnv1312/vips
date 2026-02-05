@extends('layouts.app')

@php
	if (strpos($post->image, 'vietnamcopyright.vn') !== false) {
		$image_post = $post->image;
	} else {
		$image_post = asset('storage/' . $post->image);
	}
@endphp
		
@section('title', $post->meta_title)
@section('meta_title', $post->meta_title)
@section('meta_keyword', $post->meta_keyword)
@section('meta_description', $post->meta_description)
@section('meta_image', $image_post)

@php
    $title = ucfirst(mb_strtolower(trim(preg_replace('/[^\p{L}\p{N}\s]/u', '', $post->title))));
@endphp

@section('content')
   <main>
	<div class="container">
		
   		<section id="hero" class="detail_post" style="background-image:url({{ $image_post }}?v=1);    background-attachment: inherit;">
          <div class="container">
            <div class="row justify-content-center">
                <p class="title_hero" ></p>
              </div>
          </div>
    </section>
	</div>
        <section id="detail-post">
            <div class="container">
                <div class="box-post">
                    <ul id="crumbs" itemscope itemtype="https://schema.org/BreadcrumbList">
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <a itemprop="item" href="{{ url('/') }}"><span itemprop="name">{{ __('messages.home') }}</span></a>
                            <meta itemprop="position" content="1" />
                        </li>
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <a itemprop="item" href="{{ url($post->category->slug) }}">
                                <span itemprop="name">{{ $post->category->name }}</span>
                            </a>
                            <meta itemprop="position" content="2" />
                        </li>
                        <li class="last-item " >{{ $title }}</li>
                    </ul>
    
                    <div class="row">
                        <div class="col-xs-12 col-sm-9 col-md-9">
                            <div class="news-detail-box">
                            	<h1>{{ $post->title }}</h1>
                                <ul class="share-social" >
                                	<li class="fb-buttom-like">
                                    	<a href="https://www.facebook.com/sharer/sharer.php?u={{ url($post->slug) }}" title="Chia sẻ bài viết lên Facebook" class="btn-click btn-social facebook" target="_blank" >
                                            <i class="fa fa-facebook-f"></i>
                                        </a>
                                    </li>
                                    <li class="share-twitter">
                                       <a href="https://twitter.com/share"  data-text="{{ $post->title }}" target="_blank"><i class="fa fa-twitter"></i></a>
                                    </li>
                                    <li class="share-linkedin">
                                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ url($post->slug) }}" title="{{ $post->title }}" class="btn-click btn-social linkedin">
                                           <i class="fa fa-linkedin"></i>
                                        </a>
                                    </li>
                                    <li class="share-email">
                                        <a href="mailto:?subject={{ $post->title }}&amp;body={{ url($post->slug) }}" title="Gửi mail bài viết" class="btn-click  email">
                                            <i class="fa fa-envelope"></i>
                                        </a>
                                    </li>
                                </ul>
                                 <div class="single-para">
                                        <i class="fa fa-user"></i>  @if($post->user)
                                                                        {{ $post->user->name }}
                                                                    @else
                                                                        admin
                                                                    @endif
                                        <i class="fa fa-clock-o"></i> {{ $post->created_at->format('d/m/Y') }}
                                    </div>
    
                                <div class="news-detail">
                                   
                                    <div id="more-info">
                                        <div class="post-content">
                                            {!! $content !!}
                                        </div>
                                    </div>
                                </div>
    
                               
    							@if($post->user)
                                <div class="col-md-12 list-post" style="border-top: 1px solid #ccc; float: left;">
                                    <div class="row">
                                        <figure class="col-md-2">
											 @if (strpos($post->image, 'vietnamcopyright.vn') !== false)
												<img src="{{ $post->image }}" alt="{{ $post->title }}">
											@else
												<img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
											@endif
                                        	<img src="{{ asset('storage/' . $post->avatar) }}" alt="{{ $post->user->name }}">
                                        </figure>
                                        <div class="col-md-10">
                                            <h4>{{ $post->user->name }}</h4>
                                            <div class="excerpt-post">{{ $post->user->bio }}</div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
    
                            <div class="related-news-box">
                                <div class="box-title"><span>{{ __('messages.related_posts') }}</span></div>
                                <div class="box-content">
                                    <ul class="vertical-list related-list">
                                        @foreach($relatedPosts as $related)
                                            <li>
                                                <a href="{{ url($related->slug) }}" title="{{ $related->title }}">{{ $related->title }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
    
                            <div id="box_comment">
                                @include('partials.comments', ['post' => $post])
                            </div>
                        </div>
                        <!-- sidebar -->
                        <div class="col-xs-12 col-sm-3 col-md-3 hidden-xs sidebar-right" >
                        	@include('partials.sidebar')
                        </div>
    					 

                        
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection