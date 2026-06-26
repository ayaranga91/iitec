@props(['items' => []])

@if (! empty($items))
    <nav aria-label="Breadcrumb" class="container-shell pt-6">
        <ol class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
            @foreach ($items as $item)
                <li class="flex items-center gap-2">
                    @if (! $loop->first)
                        <span>/</span>
                    @endif

                    @if ($loop->last)
                        <span class="font-medium text-slate-900">{{ $item['label'] }}</span>
                    @else
                        <a href="{{ $item['url'] }}" class="hover:text-orange-600">{{ $item['label'] }}</a>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
