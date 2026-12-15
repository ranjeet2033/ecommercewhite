@foreach($galleries as $item)
  <div class="gallery-dark-item" data-cat="{{ strtolower($item->category) }}" data-is-video="{{ $item->is_video ? '1' : '0' }}" @if($item->is_video && $item->video_url) onclick="window.open('{{ $item->video_url }}', '_blank')" style="cursor:pointer;" @endif>
    @if(str_starts_with($item->image_path, 'http') || str_starts_with($item->image_path, '/storage/') || str_starts_with($item->image_path, '/uploads/') || str_starts_with($item->image_path, 'images/'))
      <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}">
    @else
      <img src="{{ asset('/storage/' . $item->image_path) }}" alt="{{ $item->title }}">
    @endif
    <div class="gallery-dark-overlay">
      <span class="gallery-dark-tag">{{ $item->title }}</span>
    </div>
    @if($item->is_video)
      <div class="gallery-play-btn"><i class="fa-solid fa-play"></i></div>
    @endif
  </div>
@endforeach
