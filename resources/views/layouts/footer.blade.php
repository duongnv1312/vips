<link href="{{ asset('assets/css/footer-danh-sach-bai-hat.css') }}" rel="stylesheet">
@php
	$emails = explode(',', $settings['email'] ?? '');
@endphp
<footer class="footer" >
  <div class="mid-footer"  data-aos="fade-zoom-in" data-aos-delay="300"  data-aos-offset="0">
    <div class="container">
      <div class="row">
        <div class="col-12 col-lg-5 col-md-6 ft-info">
          <div class="phone-footer">
          	<img src="{{ asset('storage/' . ($settings['logo_footer'] ?? '')) }}" alt="{!! $settings['name'] ?? '' !!}" style="display: block; max-height: 120px; margin: 0px auto;" >
          </div>
          <div class="group-address">
            <ul>
              <li>
                <b><i class="fa fa-map-marker" aria-hidden="true"></i></b>
                <span>{!! app()->getLocale() == 'vi' 
                        ? ($settings['address'] ?? '') 
                        : ($settings['address_en'] ?? '') 
                    !!}
                </span>
              </li>
              <li>
                <b><i class="fa fa-phone" aria-hidden="true"></i></b>{{ str_replace(',', ' - ', $settings['phone'] ?? '') }}
              </li>
			@foreach($emails as $email)
              <li><b><i class="fa fa-envelope-o" aria-hidden="true"></i></b><a href="mailto:{{ trim($email) }}">{{ trim($email) }}</a></li>
			@endforeach
            </ul>
          </div>
        </div>
        <div class="col-12 col-lg-3 col-md-3 ft-menu"  >
              <p class="title-menu title-menu2"> {{ __('messages.about_us') }} </p>
              <ul class="list-menu hidden-mobile">
              	@foreach ($menus as $menu)
                    <li class="nav-item {{ Request::is($menu->slug) ? 'active' : '' }}">
                        <a href="{{ url($menu->slug) }}" class="nav-link">{{ $menu->title }}</a>
                    </li>
                @endforeach
                
              </ul>
        </div>
        <div class="col-12 col-lg-4 col-md-3"  >
          <p class="title-menu"> {{ __('messages.subscribe_newsletter') }} </p>
          <span class="content-newsletter">{{ __('messages.subscribe_description') }}</span>
          <form id="mc-form" class="newsletter-form" data-toggle="validator" novalidate="true">
            <input aria-label="Địa chỉ Email" type="email" class="form-control" placeholder="{{ __('messages.email') }}" name="EMAIL" required="" autocomplete="off">
            <button class="btn btn-default btn-3 hover-border-3" type="submit" name="subscribe">{{ __('messages.subscribe') }}</button>
          </form>
          <div class="mailchimp-alerts">
            <div class="mailchimp-submitting"></div>
            <div class="mailchimp-success"></div>
            <div class="mailchimp-error"></div>
          </div>
          <p class="title-menu"> {{ __('messages.social_media') }} </p>
          <ul class="social">
            <li><a href="{!! $settings['zalo'] ?? '' !!}" title="Zalo" target="_blank"><img width="32" height="32" src="{{ asset('assets/img/zalo.png') }}" alt="Zalo" ></a></li>
            <li><a href="{!! $settings['facebook'] ?? '' !!}" title="Facebook" target="_blank"><img width="32" height="32" src="{{ asset('assets/img/facebook.png') }}" alt="Facebook"></a></li>
            <li><a href="{!! $settings['youtube'] ?? '' !!}" title="Youtube" target="_blank" ><img width="32" height="32" src="{{ asset('assets/img/youtube.png') }}" alt="Youtube"></a></li>
            <li><a href="{!! $settings['google'] ?? '' !!}" title="Google" target="_blank" ><img width="32" height="32" src="{{ asset('assets/img/google.png') }}" alt="Google"></a></li>
          </ul>
          
        </div>
      </div>
    </div>
  </div>
  <div id="copyright" class="copyright">
    <div class="container">
      <div class="row">
        <div class="col-12 col-lg-6">
          <span class="copy-right">© {{ __('messages.copyright') }} <b>IT VIPS</b></span>
        </div>
        <div class="col-12 col-lg-6">
            <div class="language-mobile">
                <a href="{{ url('/') }}" class="img" ><img src="{{ asset('assets/img/flag-vietnam.png') }}" alt="Tiếng Việt" /></a>
				<a href="{{ url('/en') }}" class="img" ><img src="{{ asset('assets/img/flag-english.jpg') }}" alt="English" /></a>
    		</div>
		</div>
      </div>
    </div>
  </div>
<script>
  AOS.init();
</script>
  {!! $setting->code_footer ?? '' !!}
</footer>
