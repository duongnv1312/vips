@foreach($authors as $author)
<div class="col-xs-6 col-sm-4 col-md-55">
    <div class="author-card animated fadeInUp">
        <div class="author-avatar">
        	<a href="{{ route('authors.show', $author->slug) }}">
                <img 
                    src="{{ $author->avatar 
                            ? asset('storage/musicans/'.$author->avatar) 
                            : asset('assets/images/user-default.jpg') }}"
                    alt="{{ $author->name }}"
                    onerror="this.onerror=null;this.src='{{ asset('assets/images/user-default.jpg') }}';"
                >
            </a>
        </div>
        <div class="author-info">
        	<h3 class="author-name">
                <a href="{{ route('authors.show', $author->slug) }}">{{ $author->name }}</a>
            </h3>
            <small class="text-muted">
                @foreach($author->musicCategories as $cate)
                    <span class="badge bg-secondary">{{ $cate->name }}</span>
                @endforeach
            </small>
			<!--
            <p>{{ number_format($author->view) }} <i class="fa fa-eye"></i></p>
			-->
        </div>
    </div>
</div>
@endforeach