@extends('layouts.app')

@section('title', 'Liên hệ | ' . (!empty($settings) ? $settings->name : ''))
@section('meta_title', 'Liên hệ | ' . (!empty($settings) ? $settings->meta_title : ''))
@section('meta_description', 'Liên hệ ' . (!empty($settings) ? $settings->meta_description : ''))
@section('meta_keywords', $settings->meta_keyword ?? '')
@section('content')

@php
    $phones = explode(',', $settings['phone'] ?? '');
	$emails = explode(',', $settings['email'] ?? '');
@endphp
<section id="hero" class="hero section dark-background">
      <div class="overlay_bg"></div>
      <div class="container text-center">
        <div class="row justify-content-center">
            <h1>{{ __('messages.contact') }}</h1>
          </div>
      </div>
</section>
<main class="page-content">
    <div class="contact-modern pb--120 pb_md--80 pb_sm--80 bg_image--43 page_contact">
        <div class="container">
            <div class="row align-items-end">
            	<div class="col-lg-6 col-md-6 col-sm-6 col-12 pl--50">
                    <div class="contact-form">
                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <input type="text" name="name" value="{{ old('name') }}"  placeholder="{{ __('messages.full_name') }}" class="form-control" required >
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('messages.email') }}" required >
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="{{ __('messages.phone') }}" required >
                            <textarea name="content" placeholder="{{ __('messages.content') }}" class="form-control" required >{{ old('content') }}</textarea>
                            <button type="submit" class="rgb-btn " >{{ __('messages.submit') }}</button>
                        </form>
                    </div>
                    @if(session('success'))
                   	 <p style="color: green">{{ session('success') }}</p>
                    @endif
                
                    @if($errors->any())
                        <ul style="color: red">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <div class="col-lg-6 col-md-6 col-12 col-sm-6 pr--50 ptb-md--80 ptb-sm--80">
                	<div class="contact-info" style="float: left; width: 100%">
    					<div class="page-title">
    						<h2>{{ __('messages.company') }}</h2>
    					</div>
    					<ul class="links">
    						<li><i class="fa fa-map-marker" aria-hidden="true"></i>{!! app()->getLocale() == 'vi' 
                                ? ($settings['address'] ?? '') 
                                : ($settings['address_en'] ?? '') 
                            !!}</li>
    						<li><i class="fa fa-phone" aria-hidden="true"></i>
    							@foreach($phones as $phone)
            						<a href="tel:{{ preg_replace('/\s+/', '', trim($phone)) }}">{{ trim($phone) }}</a></br>
                                @endforeach
    						</li>
    						<li><i class="fa fa-envelope-o" aria-hidden="true"></i>
    							@foreach($emails as $email)
            						<a href="mailto:{{ trim($email) }}">{{ trim($email) }}</a></br>
                                @endforeach
							</li>
    					</ul>
    				</div>
                </div>
				
            </div>
        </div>
    </div>
    <div class="box_map">
    	<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.238084258133!2d105.7887645!3d21.023157599999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ab89999d2f53%3A0xa27a752c625304db!2zVklQUyAtIEPDlE5HIFRZIEPhu5QgUEjhuqZOIEThu4pDSCBW4bukIELhuqJOIFFVWeG7gE4gVknhu4ZUIE5BTQ!5e0!3m2!1svi!2s!4v1737601279848!5m2!1svi!2s" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
	</div>
</main>
@endsection