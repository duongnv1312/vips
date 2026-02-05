@extends('layouts.app')

@section('title', 'Tin tức')
@section('meta_title', 'Tin tức')
@section('meta_description', (!empty($settings) ? $settings->meta_description : ''))
@section('meta_keywords', $settings->meta_keyword ?? '')

@section('content')
<section class="section_page_blog">
    <div class="container">
    	<div class="section-title-online">
            <h1 class="title_online">{{ __('messages.news') }}</h1>
        </div>
        <div id="hot-post" class="row hot-post">
            {{-- Bài viết đầu tiên (trái) --}}
            <div class="col-md-8 col-sm-8 hot-post-left">
                @if($hotPosts->count() > 0)
                    @php $firstPost = $hotPosts->first(); @endphp
                    <div class="post post-thumb">
                        <a class="post-img" href="{{ url($firstPost->slug) }}">
                            @if (strpos($firstPost->image, 'vietnamcopyright.vn') !== false)
								<img src="{{ $firstPost->image }}" alt="{{ $firstPost->title }}">
							@else
								<img src="{{ asset('storage/' . $firstPost->image) }}" alt="{{ $firstPost->title }}"  class="img-responsive">
							@endif
                        </a>
                        <div class="post-body">
                            <div class="post-category">
                                @if($firstPost->category)
                                <a href="{{ url($firstPost->category->slug) }}">{{ $firstPost->category->name }}</a>
                            	@endif
                            </div>
                            <h2 class="post-title title-lg">
                                <a href="{{ url($firstPost->slug) }}">{{ $firstPost->title }}</a>
                            </h2>
                            <ul class="post-meta">
                                <li>{{ $firstPost->created_at->format('d-m-Y') }}</li>
                            </ul>
                        </div>
                    </div>
                @endif
            </div>

            {{-- 2 bài viết tiếp theo (phải) --}}
            <div class="col-md-4  col-sm-4 hot-post-right">
                @foreach($hotPosts->skip(1) as $post)
                    <div class="post post-thumb">
                        <a class="post-img" href="{{ url($post->slug) }}">
                            @if (strpos($post->image, 'vietnamcopyright.vn') !== false)
								<img src="{{ $post->image }}" alt="{{ $post->title }}">
							@else
								<img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"  class="img-responsive">
							@endif
                        </a>
                        <div class="post-body">
                            <div class="post-category">
                                <a href="{{ url($post->category->slug) }}">
                                    {{ $post->category->name }}
                                </a>
                            </div>
                            <h2 class="post-title">
                                <a href="{{ url($post->slug) }}">{{ $post->title }}</a>
                            </h2>
                            <ul class="post-meta">
                                <li>{{ $post->created_at->format('d-m-Y') }}</li>
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<div id="" >
	<div class="container" >
		<div class="row" >
			<div class="col-xs-12 col-sm-9 col-md-9">
				<h2 class="widget-title"><a href="{{ url('/tin-tuc') }}">{{ __('messages.news') }}</a></h2>
				<div class="page_blog_content">
					<div class="row" >
    					@foreach($posts_tintuc as $post)
                        <div class="col-md-6 col-sm-6 page_blog_content_item">
                            <div class="category_article_body">
                                <div class="top_article_img">
                                    <a href="{{ url($post->slug) }}" target="_self" class="post-img" >
										@if (strpos($post->image, 'vietnamcopyright.vn') !== false)
											<img src="{{ $post->image }}" alt="{{ $post->title }}">
										@else
											<img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"  class="img-responsive">
										@endif
                                    </a>
                                </div>
                                <div class="category_article_title">
                                    <h3 class="article_title_h" ><a href="{{ url($post->slug) }}" target="_self">{{ $post->title }}</a></h3>
                                    <div class="excerpt-post">
                                       <p>{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt && trim($post->excerpt) != '' ? $post->excerpt : $post->content), 200) }}</p>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        @endforeach
                    </div>
				</div>
				<h2 class="widget-title"><a href="{{ url('/blog') }}">Blog</a></h2>
				<div class="page_blog_content">
    					@foreach($posts_blog as $post)
                        <div class="post post-row">
    						<a href="{{ url($post->slug) }}" target="_self" class="post-img" >
								@if (strpos($post->image, 'vietnamcopyright.vn') !== false)
									<img src="{{ $post->image }}" alt="{{ $post->title }}">
								@else
									<img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"  class="img-responsive">
								@endif
                            </a>
    						<div class="post-body">
    							<h3 class="post-title"><a href="{{ url($post->slug) }}" target="_self">{{ $post->title }}</a></h3>
    							<div class="single-para">
                                    <i class="fa fa-clock-o" aria-hidden="true"></i>
                                    {{ $post->created_at->format('d/m/Y') }}
                                </div>
    							<div class="excerpt-post">
                                   <p>{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt && trim($post->excerpt) != '' ? $post->excerpt : $post->content), 200) }}</p>
                                </div>
    						</div>
    					</div>
                        @endforeach
				</div>
                
			</div>
			<!-- sidebar -->
            <div class="col-xs-12 col-sm-3 col-md-3 hidden-xs sidebar-right" >
            	@include('partials.sidebar')
            </div>
		</div>
	</div>
</div>

@endsection