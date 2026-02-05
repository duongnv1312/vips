<h3>{{ __('messages.comments_reviews') }}</h3>

@foreach($comments as $comment)
    <div class="comment">
        <p><strong>{{ $comment->name }}</strong> (<small>{{ $comment->created_at->diffForHumans() }}</small>)</p>
        <p class="rating">@for ($i = 1; $i <= 5; $i++)
                        @if ($i <= $comment->rating)
                            <span style="color: gold;font-size: 24px;">&#9733;</span> {{-- Sao vàng đầy --}}
                        @else
                            <span style="color: #ccc;font-size: 24px;">&#9733;</span> {{-- Sao xám rỗng --}}
                        @endif
                    @endfor</p>
        <p>{{ $comment->content }}</p>
        
    </div>
@endforeach
<form action="{{ route('posts.storeCommentAndRating', $post->id) }}" method="POST">
    @csrf
    <div class="form-group">
        <input type="text" name="name" class="form-control" required placeholder="{{ __('messages.full_name') }}" >
    </div>

    <div class="form-group">
        <input type="email" name="email" class="form-control" required placeholder="{{ __('email') }}" >
    </div>

    <div class="form-group">
        <textarea name="content" class="form-control" rows="4" required placeholder="{{ __('content') }}" ></textarea>
    </div>

    <div class="form-group">
        <div class="stars">
            <span class="star" data-value="1" >★</span>
            <span class="star" data-value="2" >★</span>
            <span class="star" data-value="3">★</span>
            <span class="star" data-value="4">★</span>
            <span class="star" data-value="5">★</span>
        </div>
        <input type="hidden" name="rating" id="rating" required value="5" >
    </div>

    <button type="submit" class="btn btn-primary">{{ __('messages.review') }}</button>
</form>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('rating');
    
        stars.forEach(star => {
            star.addEventListener('mouseover', function () {
                // Highlight stars on hover
                const value = this.getAttribute('data-value');
                updateStars(value);
            });
    
            star.addEventListener('mouseout', function () {
                // Remove hover highlight
                const value = ratingInput.value;
                updateStars(value);
            });
    
            star.addEventListener('click', function () {
                // Set rating value when clicked
                const value = this.getAttribute('data-value');
                ratingInput.value = value;
                updateStars(value);
            });
        });
    
        // Update star colors based on rating value
        function updateStars(value) {
            stars.forEach(star => {
                const starValue = star.getAttribute('data-value');
                if (starValue <= value) {
                    star.classList.add('selected');
                } else {
                    star.classList.remove('selected');
                }
            });
        }
         updateStars(ratingInput.value);
    });
</script>