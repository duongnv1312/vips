<aside class="sidebar" data-aos="zoom-in-left" >
	<div class="serch-box">
        <form action="{{ route('search') }}" method="GET">
              <div class="form-group">
              		<input type="text"   class="form-control" name="q" value="{{ old('q') }}" placeholder="{{ __('messages.search') }}..." required>
              	 	<button type="submit" class="btn"><i class='fa fa-search'></i></button>
              </div>
            </form>
      </div>
    <div class="form-sidebar">
    	<form action="{{ route('contact.subscription') }}" method="POST" id="form_sidebar">
            @csrf
            <div class="form-title text-center">{{ __('messages.register_consultation') }}!</div>
            
            <div class="form-row">
                <input type="text" name="name" placeholder="{{ __('messages.full_name') }} *" class="form-control" value="{{ old('name') }}" required >
            </div>
        
            <div class="form-row">
                <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('messages.email') }} *" class="form-control" required >
            </div>
        
            <div class="form-row">
                <input type="text" name="phone" placeholder="{{ __('messages.phone') }} *" class="form-control" value="{{ old('phone') }}" required >
            </div>
        
            <div class="form-row">
                <input type="text" name="title" placeholder="{{ __('messages.subject') }} *" class="form-control" required >
            </div>
        
            <div class="form-row">
                <textarea name="content" rows="3" class="form-control" placeholder="{{ __('messages.content') }}" required >{{ old('content') }}</textarea>
            </div>
        
            <button type="submit" class="rgb-btn" style="margin-bottom: 10px;">{{ __('messages.receive_consultation') }}</button>
        
            @if(session('success'))
                <p style="color: green;">{{ session('success') }}</p>
            @endif
        
            @if($errors->any())
                <ul style="color: red">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </form>
    </div>
    <div class="recent_entries">
    	<span class="widget-title">{{ __('messages.new_post') }}</span>
    	<ul>
            @foreach($latestPosts as $post)
                <li>
                    <a href="{{ url($post->slug) }}" class="col-xs-4 col-sm-4 col-md-4 nopadding padding-right5">
                       @if (strpos($post->image, 'vietnamcopyright.vn') !== false)
							<img src="{{ $post->image }}" alt="{{ $post->title }}">
						@else
							<img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
						@endif
                    </a>
                    <a href="{{ url($post->slug) }}" class="col-xs-8 col-sm-8 col-md-8 nopadding line-clamp-2">
                        {{ $post->title }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</aside>