<div {{ $attributes->merge(['class' => 'card mb-3']) }}>
  @if(isset($title))
    <div class="card-header">{{ $title }}</div>
  @endif
  <div class="card-body">{{ $slot }}</div>
</div>
