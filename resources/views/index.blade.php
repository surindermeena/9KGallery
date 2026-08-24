<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Glossy YouTube Video Gallery</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>

<body>

    {{-- <h1>Glossy YouTube Video Gallery</h1> --}}

    @if ($results->hasPages())
        <div class="pagination-wrapper">
            {{ $results->links('pagination::bootstrap-5') }}
        </div>
    @endif

    <div class="video-flex">
        @foreach ($results as $video)
            <div class="video-container" data-id="{{ $video->video_id }}"></div>
        @endforeach
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const videoIds = @json($results->pluck('video_id'));
            const containers = document.querySelectorAll('.video-container');

            containers.forEach((container, index) => {
                const videoId = videoIds[index];
                const thumbnail = `https://img.youtube.com/vi/${videoId}/hqdefault.jpg`;

                container.innerHTML = `
          <img src="${thumbnail}" alt="Video thumbnail" />
          <div class="play-button"></div>
        `;

                container.addEventListener('click', () => {
                    const iframe = document.createElement('iframe');
                    iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
                    iframe.allow = "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture";
                    iframe.allowFullscreen = true;
                    container.innerHTML = '';
                    container.appendChild(iframe);
                });
            });
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>