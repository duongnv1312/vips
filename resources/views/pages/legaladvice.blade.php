<!-- Tu van phap ly -->
@extends('layouts.app')

@section('title', 'Giới thiệu')

@section('content')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<main>
  <section id="tu_van_phap_ly">
    <div class="overlay_bg"></div>
    <div class="container">
      <div class="tu_van_phap_ly_content">
       <h1 class=" text-white">Tư vấn pháp lý</h1>
        <span class="loader pull-right"><span class="loader-inner"></span></span>
        <hr><br>

        <div class="row">
          <div class="board">
            <div class="board-inner">
              <ul class="nav nav-tabs" id="myTab">
                <div class="liner"></div>
                <li class="active">
                  <a href="#home" data-toggle="tab" title="Questions & Answers">
                    <span class="round-tabs one">
                      <i class="fa fa-question"></i>
                    </span>
                    <p>Hỏi và đáp</p>
                  </a>
                </li>
                <li>
                  <a href="#profile" data-toggle="tab" title="Consultation Request">
                    <span class="round-tabs two">
                      <i class="fa fa-commenting"></i>
                    </span>
                    <p>Yêu cầu tư vấn</p>
                  </a>
                </li>
              </ul>
            </div>

            <div class="tab-content content_faq">
              <!-- Tab 1: Q&A -->
              <div class="tab-pane fade in active" id="home">
                <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                  @for ($i = 1; $i < 5; $i++)
                    <div class="panel panel-default">
                      <div class="panel-heading" role="tab" id="heading1{{ $i }}">
                        <h4 class="panel-title">
                          <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne1{{ $i }}" aria-expanded="true" aria-controls="collapse1{{ $i }}">
                            Hỏi và đáp {{ $i }} <span></span>
                          </a>
                        </h4>
                      </div>
                      <div id="collapseOne1{{ $i }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading1{{ $i }}">
                        <div class="panel-body">
                          <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. 
                                                Lorem Ipsum has been the industry's standard dummy text ever since the 1500s,
                                                 when an unknown printer took a galley of type and scrambled it to make a type specimen book.
                                                  It has survived not only five centuries, but also the leap into electronic typesetting, 
                                                  remaining essentially unchanged. It was popularised in the 1960s with the release of 
                                                  Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing 
                                                  software like Aldus PageMaker including versions of Lorem Ipsum.... {{ $i }}</p>
                        </div>
                      </div>
                    </div>
                  @endfor
                </div>
              </div>

              <!-- Tab 2: Consultation -->
              <div class="tab-pane fade" id="profile">
                <div class="panel-group" id="accordion1" role="tablist" aria-multiselectable="true">
                  @for ($i = 1; $i < 5; $i++)
                    <div class="panel panel-default">
                      <div class="panel-heading" role="tab" id="heading{{ $i }}">
                        <h4 class="panel-title">
                          <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion1" href="#collapseOne{{ $i }}" aria-expanded="true" aria-controls="collapse{{ $i }}">
                            Tư vấn {{ $i }} <span></span>
                          </a>
                        </h4>
                      </div>
                      <div id="collapseOne{{ $i }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{ $i }}">
                        <div class="panel-body">
                          <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. 
                                                Lorem Ipsum has been the industry's standard dummy text ever since the 1500s,
                                                 when an unknown printer took a galley of type and scrambled it to make a type specimen book.
                                                  It has survived not only five centuries, but also the leap into electronic typesetting, 
                                                  remaining essentially unchanged. It was popularised in the 1960s with the release of 
                                                  Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing 
                                                  software like Aldus PageMaker including versions of Lorem Ipsum.... {{ $i }}</p>
                        </div>
                      </div>
                    </div>
                  @endfor
                </div>
              </div>

              <div class="clearfix"></div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</main>

@endsection