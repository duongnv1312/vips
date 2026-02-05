<section class="section_blogs">
    <div class="bg-left">
        <img src="{{ asset('assets/img/shape4.png') }}" alt="images">
    </div>
    <div class="bg-right">
        <img src="{{ asset('assets/img/shape5.png') }}" alt="images">
    </div>
    <div class="container">
        <div class="title-text">
            <div class="title_module_index">
                <h2 class="h2">{{ __('messages.featured_posts') }}</h2>
            </div>
        </div>
        <div class="list-blogs-link">
            <div class="row">
            	@php
                $posts = App\Models\Post::inRandomOrder()->limit(3)->get();
                @endphp
                @foreach ($posts as $post)
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 col-12"  data-aos="fade-up" data-aos-delay="{{ ($loop->index) * 300 }}" data-aos-duration="{{ 800 - ($loop->index) * 100 }}" >
                        <div class="item_wrap_blog">
                            <div class="item-blg blog-large">
                                <div class="blog-inner">
                                    <a class="banner" href="{{ url($post->slug) }}" title="{{ $post->title }}">
                                        @if (strpos($post->image, 'vietnamcopyright.vn') !== false)
                                            <img src="{{ $post->image }}" alt="{{ $post->title }}">
                                        @else
                                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                                        @endif
                                    
                                        <span class="time_post f">
                                            <i class="fa fa-calendar"></i> {{ $post->created_at->format('d/m/Y') }}
                                        </span>
                                    </a>
                                    <div class="content__">
                                        <h3>
                                            <a class="text2line" title="{{ $post->title }}" href="{{ url($post->slug) }}">{{ $post->title }}</a>
                                        </h3>
                                        <div class="blog_excerpt">{{ html_entity_decode(strip_tags($post->excerpt ?: $post->content)) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="box_link_blog">
                <a href="{{ url('/bai-viet') }}" class="rgb-btn">{{ __('messages.read_more') }} <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</section>