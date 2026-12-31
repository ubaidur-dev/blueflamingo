@foreach ($blogs as $blog)
    @include('front.partials.blog-card', ['blog' => $blog])
@endforeach
