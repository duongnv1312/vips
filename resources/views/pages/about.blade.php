@extends('layouts.app')

@section('title', $page->meta_title ?? $page->title)
@section('meta_description', $page->meta_description ?? '')
@section('meta_keywords', $page->meta_keyword ?? '')

@section('content')
@php
    $abouts = $sections['abouts']->data['items'] ?? [];
@endphp
<div class="brook-breadcaump-area bg_image--12 fullscreen breadcaump-title-bar breadcaump-title-white d-flex align-items-center pt_md--70 pt_sm--100 pb_sm--50" data-black-overlay="6">
    <div class="container-fluid plr--180 plr_lg--100 plr_md--50 plr_sm--50">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="breadcaump-inner text-left">
                    <h1 class="heading heading-h1 font-30 text-white">{{ __('messages.company') }}</h1>
                </div>
            </div>
            <div class="col-lg-6 mt_md--30 mt_sm--30">
                <div class="row">
                	 @foreach ($abouts as $item)
                	 	<!-- Strat Single Speach -->
                        <div class="col-lg-12 col-xl-6 col-12 item_about"  data-aos="fade-up" data-aos-delay="{{ ($loop->index) * 300 }}" data-aos-duration="{{ 800 - ($loop->index) * 100 }}">
                            <div class="single-motive-speach wow move-up animate">
                                <div class="icon">
                                     {!! $item['icon'] !!}
                                </div>
                                <div class="content">
                                    <p class="text-white title-abouts">{{ $item['title'] }}</p>
                                    <p class="bk_pra heading-font pr--40 text-white">{{ $item['content'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>


<div class="container">
	<div class="layout_page" >
        <div class="news-detail page-content" id="more-info" style="max-height:250px; overflow:hidden; transition:max-height 0.5s;" >
            {!! $page->content !!}
        </div>
		<button id="toggleButton"  >Xem thêm <i class="fa fa-angle-double-down"></i></button>
    </div>
</div>
<script>
	document.getElementById('toggleButton').addEventListener('click', function() {
		const el = document.getElementById('more-info');

		if (el.style.maxHeight === '250px') {
			el.style.maxHeight = 'inherit';
			el.classList.add('page-content-opened');
			this.textContent = 'Ẩn bớt';
		} else {
			el.style.maxHeight = '250px';
			el.classList.remove('page-content-opened');
			this.textContent = 'Xem thêm';
		}
	});
</script>
 @include('partials.post')
@endsection