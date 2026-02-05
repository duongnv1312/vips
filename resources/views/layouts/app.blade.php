<!DOCTYPE html>
<html lang="vi">
    <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            
            <title>@yield('meta_title', $settings->meta_title ?? 'Trang Chủ')</title>
            <meta name="description" content="@yield('meta_description', $settings->meta_description ?? '')">
            <meta name="keywords" content="@yield('meta_keywords', $settings->meta_keyword ?? '')">
            <meta name="author" content="{{ $settings->name ?? '' }}">
            
            <meta name="geo.region" content="VN-HN" />
            <meta name="geo.placename" content="Hà Nội" />
            <meta name="geo.position" content="21.029502;105.791421" />
            <meta name="ICBM" content="21.029502, 105.791421" />
            
            @if (app()->environment('local'))
                <meta name="robots" content="noindex, nofollow">
            @else
                <meta name="robots" content="index, follow">
            @endif
			@php
				$currentUrl = url()->current();
				$URLnew = str_replace('/public', '', $currentUrl);

				if (strpos($currentUrl, '/public') !== false) {
					echo '<meta name="robots" content="noindex, nofollow">';
					echo '<meta http-equiv="refresh" content="0; url=' . $URLnew . '">';
				}
			@endphp
			<link rel="canonical" href="{{ url()->current() }}" />
        	<meta name="google-site-verification" content="zIkxuFgcEZSk2qJx-M831i0o5dzNvq_rak6P3yF1E5g" />
            <!-- Open Graph (Facebook) -->
            <meta property="og:title" content="@yield('meta_title', $settings->meta_title ?? '')">
            <meta property="og:description" content="@yield('meta_description', $settings->meta_description ?? '')">
            <meta property="og:image" content="@yield('meta_image',  asset('storage/' . $settings->logo))'))">
            <meta property="og:url" content="{{ url()->current() }}">
            <meta property="og:type" content="website">
        
            <!-- Twitter Card -->
            <meta name="twitter:card" content="summary_large_image">
            <meta name="twitter:title" content="@yield('meta_title', $settings->meta_title ?? 'Trang Chủ')">
            <meta name="twitter:description" content="@yield('meta_description', $settings->meta_description ?? '')">
            <meta name="twitter:image" content="@yield('meta_image',  asset('storage/' . $settings->logo))'))">
        
            <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
            <link href="{{ asset('assets/img/favicon.png') }}" rel="apple-touch-icon">
    		
    		<link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    		<link rel="stylesheet" href="{{ asset('assets/css/reset.css') }}">
    		<link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" media="all">
        	<link href="{{ asset('assets/css/aos.css') }}" rel="stylesheet">
        	<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    		<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css" rel="stylesheet" media="all">
    		
    		<!-- Style Css -->
    		<link rel="stylesheet" href="{{ asset('assets/style.css?v=1234') }}">
    		<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
        
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
            
            <meta name="google-site-verification" content="36mqjTeaOXFVa_S9zJL7gnDB-2lc3_AL_xYWJlJn6wc" />

		
		<script type="application/ld+json">
			{
			"@context": "https://schema.org",
			"@type": "LocalBusiness",
            "image": [
                "http://vietnamcopyright.vn/wp-content/uploads/2023/03/logo.png"
            ],
			"name": "CÔNG TY CỔ PHẦN DỊCH VỤ BẢN QUYỀN VIỆT NAM",
			"url": "https://vietnamcopyright.vn/",
			"logo": "http://vietnamcopyright.vn/wp-content/uploads/2023/03/logo.png",
			"address": {
			"@type": "PostalAddress",
			"streetAddress": "Nhà số 8, Ngõ 4, Phố Dương Đình Nghệ, Phường Yên Hòa, Quận Cầu Giấy",
			"addressLocality": "Hà Nội",
			"addressRegion": "Hà Nội",
			"postalCode": "100000",
			"addressCountry": "VN"
			},
			"telephone": "024.6294.0984",
			"email": "banquyentacgia@vietnamcopyright.vn",
			"openingHours": "Mo,Tu,We,Th,Fr 08:00-18:00 Sa 08:00-12:00",
			"areaServed": "Việt Nam",
            "priceRange": "VNĐ",
			"sameAs": [
				"https://www.facebook.com/vietnamcopyright.vips"
				]
			}
			"review": {
				"@type": "Review",
				"reviewRating": {
				  "@type": "Rating",
				  "ratingValue": 5,
				  "bestRating": 5
				},
				"author": {
				  "@type": "Person",
				  "name": "Bhmedia"
				}
			  },
			  "geo": {
				"@type": "GeoCoordinates",
				"latitude": 21.016332712074952,
				"longitude": 105.79590286507383
			  },
			  "openingHoursSpecification": [
				{
				  "@type": "OpeningHoursSpecification",
				  "dayOfWeek": [
					"Monday",
					"Tuesday",
					"Wednesday",
					"Thursday",
					"Friday",
					"Saturday"
				  ],
				  "opens": "08:00",
				  "closes": "18:00"
				}
			  ]
		 </script>

        	 {!! $settings->code_header ?? '' !!} <!-- Code Header -->
        </head>
    <body>
    	@include('layouts.header')
       
        @yield('content')
    
        @include('layouts.footer')
    
        {!! $settings->code_footer ?? '' !!} <!-- Code Footer -->
    	<!-- 
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
         -->
         @include('layouts.chatbot')
        <script>
        	$(document).ready(function(){
        		$(window).scroll(function(){
        			if($(this).scrollTop() > 450){
        				$('#header').addClass('header_fixed');
        			} else{
        				$('#header').removeClass('header_fixed');
        			}
        		})
        	})
        </script>
    </body>
</html>