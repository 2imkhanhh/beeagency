@php
  use App\Services\SiteContentService;
  $lines = $lines ?? [];
  $accentClass = $accentClass ?? 'hero-headline-accent';
@endphp
@foreach($lines as $line)
  <span class="split-line"><span class="split-line-inner">{!! SiteContentService::formatHighlightMarkup($line, 'span', $accentClass) !!}</span></span>
@endforeach

