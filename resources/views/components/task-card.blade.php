@props(['image', 'title', 'description'])

<article>
    <img src="{{ asset('images/task-'.$image.'.jpg') }}" width="724" height="724" loading="lazy" alt="">
    <h3>{{ $title }}</h3>
    <p>{{ $description }}</p>
    {{ $slot }}
</article>