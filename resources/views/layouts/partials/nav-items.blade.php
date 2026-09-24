@foreach ($groups as $group)
    <div>
        @if ($group['heading'])
            <p class="px-3 text-xs font-semibold uppercase tracking-wider text-gray-400">{{ $group['heading'] }}</p>
        @endif

        <div class="mt-2 space-y-1">
            @foreach ($group['items'] as $item)
                @php($isActive = request()->routeIs($item['route'].'*'))

                <a href="{{ route($item['route']) }}"
                    @class([
                        'group flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition',
                        'bg-indigo-50 text-indigo-700' => $isActive,
                        'text-gray-600 hover:bg-gray-100 hover:text-gray-900' => ! $isActive,
                    ])>
                    {{ $item['label'] }}

                    @if (! empty($item['badge']))
                        <span class="ms-auto inline-flex items-center rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-semibold text-indigo-700">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
@endforeach