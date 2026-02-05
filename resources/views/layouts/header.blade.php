@if (Request::is('/'))
    
@endif

@php
    $phones = explode(',', $settings['phone'] ?? '');
	$emails = explode(',', $settings['email'] ?? '');
@endphp

<div id="wrapper" class="wrapper">
    <!-- Header -->
    <header class="header {{ Request::is('/') ? 'header_home' : '' }}" id="header" >
		<div class="over-nav ">
			<div class="container">
				<div class="row">
					<div class="header-wrapper" data-aos="zoom-in"  data-aos-duration="1000">
        				<div class="header-left-content" >
        					@foreach($phones as $phone)
        						<div class="consulting">
            						<span><a href="tel:{{ preg_replace('/\s+/', '', trim($phone)) }}"><i class="fa fa-phone" aria-hidden="true"></i>{{ trim($phone) }}</a></span>
            					</div>
                            @endforeach
                            
                            @foreach($emails as $email)
        						<div class="consulting">
            						<span><a href="mailto:{{ trim($email) }}"><i class="fa fa-envelope-o" aria-hidden="true"></i>{{ trim($email) }}</a></span>
            					</div>
                            @endforeach
        				</div>
        				<div class="header-right-content">
        					<a href="{{ url('/') }}" class="img" ><img src="{{ asset('assets/img/flag-vietnam.png') }}" alt="Tiếng Việt" /></a>
            						<a href="{{ url('/en') }}" class="img" ><img src="{{ asset('assets/img/flag-english.jpg') }}" alt="English" /></a>
        				</div>
    				</div>
				</div>
			</div>
		</div>
		<div class="box_menu">
    		<div class="container nopadding">
        		<nav class="navbar navbar-expand-lg">
        			<div class="navbar-header navbar-left">
                        <a class="navbar-brand" href="{{ url('/') }}">
                            <img src="{{ asset('storage/' . ($settings['logo'] ?? '')) }}" alt="{!! $settings['name'] ?? '' !!}" >
                        </a>
                    </div>
    				<div class="collapse navbar-collapse">
    					<ul class="navbar-nav menu-right navbar-right animated fadeInRight">
                            @foreach ($menus as $menu)
                                <li class="dropdown {{ Request::is($menu->slug.'*') ? 'active' : '' }}">
                                	<a href="{{ url($menu->slug) }}"  >
                                        {{ $menu->title }}
                                        @if ($menu->children->count())
                                            <span class="caret"></span>
                                        @endif
                                    </a>
                            
                                    @if ($menu->children->count())
                                        <ul class="dropdown-menu">
                                            @foreach ($menu->children as $child)
                                                <li class="{{ Request::is($child->slug) ? 'active' : '' }}">
                                                    <a href="{{ url($child->slug) }}">
                                                        {{ $child->title }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>

        			</div>
        			<div class="layout_menu_mobile">
        				<a href="#" class="menu-icon-toggle"><span></span></a>
                          <i class="menu-background top"></i>
                          <i class="menu-background middle"></i>
                          <i class="menu-background bottom"></i>
                        <div class="box_menu_mobile">
                        	<a href="{{ url('/') }}" class="a_img_logo" >
                                <img src="{{ asset('storage/' . ($settings['logo'] ?? '')) }}" alt="{!! $settings['name'] ?? '' !!}" >
                            </a>
                        	<ul class="menu_mobile">
                                @foreach ($menus as $menu)
                                    <li class="nav-item {{ Request::is($menu->slug) ? 'active' : '' }}">
                                        <a href="{{ url($menu->slug) }}" class="nav-link">
                                            {{ $menu->title }}
                                        </a>
                                
                                        {{-- MENU CON – HIỆN LUÔN --}}
                                        @if ($menu->children->isNotEmpty())
                                            <ul class="menu_mobile_sub">
                                                @foreach ($menu->children as $child)
                                                    <li class="{{ Request::is($child->slug) ? 'active' : '' }}">
                                                        <a href="{{ url($child->slug) }}">
                                                            {{ $child->title }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                                </ul>

                            <div class="address">
                            	<p class="ltr "><i class="fa fa-map-marker" aria-hidden="true"></i></b><span>{!! app()->getLocale() == 'vi' ? ($settings['address'] ?? '') : ($settings['address_en'] ?? '') !!}</p>
                            	@foreach($phones as $phone)
            						<div class="consulting">
            							<p class="ltr"><a href="tel:{{ preg_replace('/\s+/', '', trim($phone)) }}"><i class="fa fa-phone" aria-hidden="true"></i>{{ trim($phone) }}</a></p>
                					</div>
                                @endforeach
                            	@foreach($emails as $email)
            						<p class="ltr "><a href="mailto:{{ trim($email) }}"><i class="fa fa-envelope" aria-hidden="true"></i>{{ trim($email) }}</a></p>
                                @endforeach
                                <div class="language-mobile">
                                    <a href="{{ url('/') }}" class="img" ><img src="{{ asset('assets/img/flag-vietnam.png') }}" alt="Tiếng Việt" /></a>
            						<a href="{{ url('/en') }}" class="img" ><img src="{{ asset('assets/img/flag-english.jpg') }}" alt="English" /></a>
        						</div>
            				</div>
                        </div>
                    </div>
        		</nav>
    		</div>
		</div>
	</header>
</div>
<script>
    $('.menu-icon-toggle').on('click', function(e) {
      $('body').toggleClass('open_menu');
    
      e.preventDefault();
    });
</script>


