<x-slot>
    @php
        $items = $items ?? [];
        $separator = $separator ?? '›';
        $class = $class ?? 'text-sm';
    @endphp

    @if(count($items) > 0)
        <nav class="{{ $class }} text-gray-500 mb-4" aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-2 text-sm font-medium text-gray-600 sm:text-base">
                @foreach($items as $index => $item)
                    <li class="flex items-center gap-1">
                        @if($index > 0)
                            <span class="text-gray-400">{{ $separator }}</span>
                        @endif

                        @if($index < count($items) - 1 && isset($item['url']))
                            <a href="{{ $item['url'] }}" class="hover:text-gray-900 transition-colors">
                                {{ $item['label'] }}
                            </a>
                        @else
                            <span class="text-gray-900 font-medium">{{ $item['label'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </nav>
    @endif
</x-slot>