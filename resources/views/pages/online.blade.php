@extends('layouts.app')


@section('title', 'Tác giả')
@section('meta_title', 'Tác giả')
@section('meta_description', (!empty($settings) ? $settings->meta_description : ''))
@section('meta_keywords', $settings->meta_keyword ?? '')

@section('content')
	<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    
    <div class="section_achievement">
    	<div class="container">
    		<div class="row">
    			<div class="section-title-online">
                    <h1 class="title_online">Cấp phép online</h1>
                </div>
    			
    			<div class="col-lg-12 col-12">
    				<h4 class="achievement_title_2" >Lợi ích khi hợp tác cùng chúng tôi</h4>
    			</div>
    			<div class="col-lg-4 col-12 col-right">
    				<div class="relative">
    					<img  src="{{ asset('assets/images/becoming-step1.png') }}"  >
    				</div>
    			</div>
    			<div class="col-lg-8 col-12 col-left achievement-left">
    				
    				<div class="block-content row">
    					<div class="row becoming-body">
                          <div class="col-md-6 col-sm-12 becoming-explanation-bloc">
                            <div class="explanation-icon">
                            	<i class="fa fa-music"></i>
                            </div>
                            <div class="explanation-text">
                              <div class="becoming-explanation-bottom">Ưu thế vượt trội của VIPS giúp tác giả thu phí và tối ưu doanh thu bản quyền tác giả ở cả lãnh thổ Việt Nam và quốc tế</div>
                            </div>
                          </div>
                          <div class="col-md-6 col-sm-12 becoming-explanation-bloc">
                            <div class="explanation-icon">
                            	<i class="	fa fa-group"></i>
                            </div>
                            <div class="explanation-text">
                              <div class="becoming-explanation-bottom">Hệ thống công cụ quản lý và bảo vệ bản quyền hiện đại, chuyên nghiệp và minh bạch trên đa nền tảng</div>
                            </div>
                          </div>
                          <div class="col-md-6 col-sm-12 becoming-explanation-bloc">
                            <div class="explanation-icon">
                            	<i class="fa fa-headphones"></i>
                            </div>
                            <div class="explanation-text">
                              <div class="becoming-explanation-bottom">Đội ngũ nhân sự giàu kinh nghiệm pháp lý và am hiểu thị trường, sẵn sàng hỗ trợ nhanh chóng 24/7</div>
                            </div>
                          </div>
                          <div class="col-md-6 col-sm-12 becoming-explanation-bloc">
                            <div class="explanation-icon">
                            	<i class="fa fa-legal"></i>
                            </div>
                            <div class="explanation-text">
                              <div class="becoming-explanation-bottom">Mạng lưới truyền thông lớn, giúp phổ biến và quảng bá hiệu quả cho các tác phẩm</div>
                            </div>
                          </div>
                        </div>
    				</div>
    			</div>
    		</div>
		</div>
		<section class="service-online" >
    		<div class="container">
                  <div class="section-title-online">
                        <h2 class="title_online" >CÁC HÌNH THỨC SỬ DỤNG</h2>
                    </div>
                    <div class="row">
                        @foreach ($service as $item)
                            <div class="col-md-4 col-sm-4 col-xs-6">
                                <div class="effect-4">
                                    <div class="effect-img">
                                        <img src="{{ asset($item['image']) }}" alt="Image">
                                    </div>
                                    <div class="effect-text">
                                        <div class="effect-text-inner">
                                            <h2>{{ $item['title'] }}</h2>
                                            <p></p>
                                            <div class="effect-btn">
                                                <a class="btn " href="{{ $item['link'] }}" >
                                                    Xin cấp phép online
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
            </div>
        </section>
		<section id="box_email" class="hero section dark-background">
			<div class="overlay_bg1"></div>
			<div class="box-contact-form">
				<div class="contact-form">
                  	<div class="title-contact-form" >
                  		<h4>ĐĂNG KÝ TƯ VẤN NGAY!</h4>
                  		<p>Xin vui lòng để lại thông tin bên dưới, chúng tôi sẽ phản hồi lại ngay!</p>
              		</div>
                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <input type="text" name="name" value="{{ old('name') }}"  placeholder="Họ và tên" class="form-control" required >
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required >
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="Số điện thoại" required >
                        <textarea name="content" placeholder="Nội dung" class="form-control" required >{{ old('content') }}</textarea>
                        <button type="submit">Gửi liên hệ</button>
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
    	
            <section id="faq" class="template_faq section-padding">
              <div class="container">
                <div class="row">
                  <div class="col-md-12">
                    <div class="section-title-online">
                        <h2 class="title_online" >Các Câu Hỏi Thường Gặp</h2>
                        <p>Câu hỏi thường gặp của chúng tôi ở đây.</p>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                      @for ($i = 1; $i < 6; $i++)
                        <div class="panel panel-default">
                          <div class="panel-heading" role="tab" id="heading-{{ $i }}">
                            <h4 class="panel-title">
                              <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-{{ $i }}" aria-expanded="false" aria-controls="collapse-{{ $i }}"> Hỏi và đáp {{ $i }}</a>
                            </h4>
                          </div>
                          <div id="collapse-{{ $i }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{ $i }}">
                            <div class="panel-body">
                              <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. 
                                                            Lorem Ipsum has been the industry's standard dummy text ever since the 1500s,
                                                             when an unknown printer took a galley of type and scrambled it to make a type specimen book.
                                                              It has survived not only five centuries, but also the leap into electronic typesetting, 
                                                              remaining essentially unchanged. It was popularised in the 1960s with the release of 
                                                              Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing 
                                                              software like Aldus PageMaker including versions of Lorem Ipsum....</p>
                            </div>
                          </div>
                        </div>
                      @endfor
                    </div>
                  </div>
                </div>
                <!--- END ROW -->
              </div>
              <!--- END CONTAINER -->
            </section>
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
@endsection