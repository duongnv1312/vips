@extends('layouts.app')


@section('title', $page->meta_title ?? $page->title)
@section('meta_description', $page->meta_description ?? '')
@section('meta_keywords', $page->meta_keyword ?? '')
@section('content')

@php
    $vipItems = $sections['vip']->data['items'] ?? [];
    $usageItems = $sections['usage']->data['items'] ?? [];
@endphp
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <div class="section_about" style="padding-bottom: 0;">
    	<div class="container">
    		<div class="row">
    			<div class="section-title-online">
                    <h1 class="title_online">{{ __('messages.vips_help_you') }}</h1>
                </div>
    			<div class="container">
                      <div class="about-types row animate__animated animate__fadeInUp animate__delay-1s">
                      	 @foreach($vipItems as $item)
                        <div class="col-md-4 col-sm-4">
                          <div class="wt-icon-box-wraper animate_line center" data-aos="flip-up" data-aos-delay="{{ ($loop->index) * 300 }}" data-aos-duration="{{ 800 - ($loop->index) * 100 }}" >
                            <div class="bg-white">
                              <div class="icon-lg text-primary m-b20">
                                <span class="icon-cell post-img">
                                  <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" >
                                </span>
                              </div>
                              <div class="icon-content">
                                <h2 class="wt-tilte text-uppercase">{{ $item['title'] }}</h2>
                                <p>{{ $item['content'] }}</p>
                              </div>
                            </div>
                          </div>
                        </div>
                         @endforeach
                        
                  </div>
                </div>
    		</div>
		</div>
		
		<section class="service-online" >
    		<div class="container">
                  <div class="section-title-online">
                        <h2 class="title_online" >{{ __('messages.usage_types') }}</h2>
                    </div>
                    <div class="row">
                         @foreach($usageItems as $item)
                            <div class="col-md-4 col-sm-4 col-xs-6"  data-aos="zoom-in" data-aos-duration="1000">
                                <div class="effect-4  ">
                                    <div class="effect-img">
                                        <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}">
                                    </div>
                                    <div class="effect-text">
                                        <div class="effect-text-inner">
                                            <h3>{{ $item['title'] }}</h3>
                                            <p></p>
                                            <div class="effect-btn">
                                                <a class="btn animated-button1 " href="{{ $item['link'] ?? '/dang-ky-cap-phep-online' }}" >{{ __('messages.online_license_application') }}<span></span><span></span><span></span><span></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
            </div>
        </section>
       
        <!--  FAQ -->
        @include('partials.faq')
	</div>

@endsection