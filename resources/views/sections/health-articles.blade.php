<section id="health-articles" class="section blog gray-bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center">
                <div class="section-title">
                    <h2>Read Our Latest News & Articles</h2>
                    <div class="divider mx-auto my-4"></div>
                    <p>Stay updated with the latest health news, medical insights, and wellness tips from our expert doctors.</p>
                </div>
            </div>
        </div>

        <div class="row">
            @forelse($latestPosts as $post)
                <div class="col-lg-4 col-md-6 mb-4">
                    <article class="blog-item">
                        <div class="blog-item-content position-relative">
                            <a href="{{ route('blog.show', $post) }}">
                                @if($post->featured_image)
                                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="img-fluid w-100">
                                @else
                                    <img src="{{ asset('novena/images/blog/blog-' . (($loop->index % 3) + 1) . '.jpg') }}" alt="{{ $post->title }}" class="img-fluid w-100">
                                @endif
                            </a>
                            @if($post->published_at)
                                <span class="date">{{ $post->published_at->format('d M, Y') }}</span>
                            @endif
                        </div>
                        <div class="blog-item-content-body p-3">
                            <div class="blog-item-meta mb-2">
                                <span class="text-muted text-sm mr-3"><i class="icofont-user mr-1"></i>{{ $post->author ?? 'Admin' }}</span>
                                <span class="text-muted text-sm"><i class="icofont-comment mr-1"></i>No Comment</span>
                            </div>
                            <h3 class="mt-3 mb-3"><a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a></h3>
                            @if($post->short_description)
                                <p class="mb-4">{{ \Illuminate\Support\Str::limit($post->short_description, 120) }}</p>
                            @endif
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Health articles coming soon. Stay tuned!</p>
                </div>
            @endforelse
        </div>

        <div class="row">
            <div class="col-12 text-center">
                <a href="{{ route('blog.index') }}" class="btn btn-main-2 btn-round-full">View all health articles <i class="icofont-simple-right ml-2"></i></a>
            </div>
        </div>
    </div>
</section>

