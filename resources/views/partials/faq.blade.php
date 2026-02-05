@php
	 use App\Models\Faq;
    $faqs = Faq::where('active', true)
        ->where('language', app()->getLocale()) // hoặc chuỗi cố định 'vi' / 'en'
        ->orderBy('orderby')
        ->get();
@endphp
<section id="box_email" class="hero section dark-background">
	<div class="overlay_bg1"></div>
	<div class="box-contact-form">
		<div class="contact-form">
          	<div class="title-contact-form" >
          		<h2>{{ __('messages.register_consult_now') }}</h2>
          		<p>{{ __('messages.leave_info_prompt') }}</p>
      		</div>
                <form action="{{ route('contact.subscription') }}" method="POST" data-aos="zoom-in" data-aos-duration="2000" >
                    @csrf
                    <input type="text" name="name" value="{{ old('name') }}"  placeholder="{{ __('messages.full_name') }}" class="form-control" required >
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('messages.email') }}" required >
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="{{ __('messages.phone') }}" required >
                    <input type="text" name="title" placeholder="{{ __('messages.subject') }}" class="form-control" required >
                    <textarea name="content" placeholder="{{ __('messages.content') }}" class="form-control" required >{{ old('content') }}</textarea>
                    <button type="submit" class="btn btn-3 hover-border-3" >{{ __('messages.send_contact') }}</button>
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
</section>
<div class="section_question">
  <div class="container">
    <div class="row">
      <div class="section-title-online">
        <h2 class="title_online">{{ __('messages.faq') }}</h2>
      </div>
      <!-- PC -->
      <div class="content_question" data-aos="flip-left" data-aos-duration="2000">
        <div class="row">
          <!-- Tabs bên trái -->
          <div class="col-sm-4 nopadding">
            <ul class="nav nav-tabs tabs-left"> @forelse ($faqs as $index => $faq) <li class="{{ $index === 0 ? 'active' : '' }}">
                <a href="#tab{{ $index }}" data-toggle="tab">{{ $faq->question }}</a>
              </li> @empty <li>
                <em>Không có câu hỏi nào</em>
              </li> @endforelse </ul>
          </div>
          <!-- Nội dung tab bên phải -->
          <div class="col-sm-8 nopadding">
            <div class="tab-content"> @forelse ($faqs as $index => $faq) <div class="tab-pane animate__animated animate__delay-300ms {{ $index === 0 ? 'active animate__fadeIn' : '' }}" id="tab{{ $index }}">
                <h3 class="fw-bold">{{ $faq->question }}</h3>
                <p>{!! $faq->answer !!}</p>
              </div> @empty <div class="tab-pane active">
                <p>Chưa có dữ liệu FAQ nào.</p>
              </div> @endforelse </div>
          </div>
        </div>
      </div>
      
      <!-- Mobile -->
      <div class="content_question_mobile">
          <div class="content_faq">
            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true"> 
              @forelse($faqs as $key => $faq)
                <div class="panel panel-default">
                  <div class="panel-heading" role="tab" id="heading1{{ $key }}">
                    <h3 class="panel-title">
                      <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne1{{ $key }}" aria-expanded="false" aria-controls="collapse1{{ $key }}">
                        {{ $faq->question }}
                        <span></span>
                      </a>
                    </h3>
                  </div>
                  <div id="collapseOne1{{ $key }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading1{{ $key }}" >
                    <div class="panel-body">
                      <p>{!! $faq->answer !!}</p>
                    </div>
                  </div>
                </div>
              @empty
                <p>Không có câu hỏi nào.</p>
              @endforelse
            </div>
          </div>
        </div>
        <!-- End Mobile -->
    </div>
  </div>
</div>
<script>
let li = document.querySelectorAll(".faq-text li");
for (var i = 0; i < li.length; i++) {
  li[i].addEventListener("click", (e)=>{
    let clickedLi;
    if(e.target.classList.contains("question-arrow")){
      clickedLi = e.target.parentElement;
    }else{
      clickedLi = e.target.parentElement.parentElement;
    }
   clickedLi.classList.toggle("showAnswer");
  });
}
</script>
<script>
  $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
    var target = $(e.target).attr("href");
    $(target)
      .removeClass('animate__fadeIn') // reset
      .addClass('animate__fadeIn');
  });
</script>