@extends('layouts.app')



@section('content')
	<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <div class="section_achievement animate__animated animate__slideInUp  ">
    	<div class="container">
    		<div class="row">
    			<div class="section-title-online">
                    <h1 class="title_online">{{ __('messages.for_authors') }}</h1>
                </div>
    			
    			<div class="col-lg-12 col-12">
    				<h2 class="achievement_title_2" >{{ __('messages.benefits_partnership') }}</h2>
    			</div>
    			<div class="col-lg-4 col-md-4 col-12 col-right" data-aos="fade-right"   >
    				<div class="relative">
    					<img  src="{{ asset('assets/images/becoming-step1.png') }}"  >
    				</div>
    			</div>
    			<div class="col-lg-8 col-md-8 col-12 col-left achievement-left">
    				@php $benefits = $sections['benefits']->data['items'] ?? []; @endphp
    				<div class="block-content row">
    					<div class="row becoming-body">
    						@foreach($benefits as $index => $item)
                          <div class="col-md-6 col-sm-6 col-sm-12 becoming-explanation-bloc" data-aos="fade-up" data-aos-delay="{{ ($loop->index) * 300 }}" data-aos-duration="{{ 800 - ($loop->index) * 100 }}" >
                            <div class="explanation-icon">
                                {!! $item['icon'] ?? '' !!}
                            </div>
                            <div class="explanation-text">
                              <div class="becoming-explanation-bottom">{{ $item['content'] ?? '' }}</div>
                            </div>
                          </div>
                           @endforeach
                        
                        </div>
    				</div>
    			</div>
    		</div>
		</div>
    	 <!--  FAQ -->
        @include('partials.faq')
	</div>

@endsection