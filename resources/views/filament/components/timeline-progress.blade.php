@php
    $steps = $getState() ?? [];
@endphp

<div class="space-y-0">
    @foreach ($steps as $index => $step)
        @php
            $status = $step['status'] ?? 'pending';
            $isLast = $loop->last;

            $nodeClasses = match ($status) {
                'done' => 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 ring-1 ring-emerald-500/40',
                'warning' => 'bg-amber-500/15 text-amber-600 dark:text-amber-400 ring-1 ring-amber-500/40',
                'danger' => 'bg-rose-500/15 text-rose-600 dark:text-rose-400 ring-1 ring-rose-500/40',
                default => 'bg-gray-100 dark:bg-gray-800 text-gray-400 dark:text-gray-500 ring-1 ring-gray-300 dark:ring-gray-700',
            };

            $badgeClasses = match ($status) {
                'done' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 ring-1 ring-emerald-600/20 dark:ring-emerald-400/20',
                'warning' => 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400 ring-1 ring-amber-600/20 dark:ring-amber-400/20',
                'danger' => 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-400 ring-1 ring-rose-600/20 dark:ring-rose-400/20',
                default => 'bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-400 ring-1 ring-gray-500/20 dark:ring-gray-700',
            };

            $lineClasses = $status === 'done'
                ? 'bg-emerald-500/35 dark:bg-emerald-500/30'
                : 'bg-gray-200 dark:bg-gray-700/80';
        @endphp

        <div class="relative flex gap-4 {{ $isLast ? '' : 'pb-6' }}">
            {{-- Vertical connector line --}}
            @if (! $isLast)
                <div class="absolute left-3.5 top-8 bottom-0 w-px {{ $lineClasses }}" aria-hidden="true"></div>
            @endif

            {{-- Step status node --}}
            <div class="relative z-10 flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $nodeClasses }}">
                @if ($status === 'done')
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                    </svg>
                @elseif ($status === 'danger')
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                    </svg>
                @elseif ($status === 'warning')
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                    </svg>
                @else
                    <span class="h-2 w-2 rounded-full bg-current"></span>
                @endif
            </div>

            {{-- Step content --}}
            <div class="min-w-0 flex-1 pt-0.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                        {{ $step['title'] }}
                    </h4>

                    <div class="flex items-center gap-2">
                        @if (! empty($step['date']))
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $step['date'] }}
                            </span>
                        @endif
                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium {{ $badgeClasses }}">
                            {{ $step['statusLabel'] }}
                        </span>
                    </div>
                </div>

                @if (! empty($step['note']))
                    <div class="mt-2 rounded-lg border border-gray-200/80 bg-gray-50/70 px-3 py-2 text-xs text-gray-700 dark:border-gray-700/80 dark:bg-gray-800/60 dark:text-gray-300">
                        <span class="font-medium text-gray-500 dark:text-gray-400">{{ $step['noteLabel'] ?? 'Catatan' }}:</span>
                        {{ $step['note'] }}
                    </div>
                @endif

                @if (! empty($step['details']))
                    <div class="mt-2 grid grid-cols-2 gap-x-4 gap-y-2 rounded-lg border border-gray-200/80 bg-gray-50/50 px-3 py-2.5 sm:grid-cols-4 dark:border-gray-700/80 dark:bg-gray-800/40">
                        @foreach ($step['details'] as $detail)
                            <div class="{{ ! empty($detail['full']) ? 'col-span-2 sm:col-span-4' : '' }}">
                                <div class="text-[11px] font-medium text-gray-500 dark:text-gray-400">{{ $detail['label'] }}</div>
                                <div class="mt-0.5 text-xs font-semibold text-gray-900 dark:text-gray-100">{{ $detail['value'] }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if (! empty($step['file']))
                    <div class="mt-2">
                        <a
                            href="{{ $step['file']['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-700 transition hover:bg-emerald-500/20 dark:text-emerald-400"
                        >
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M15.621 4.379a3 3 0 0 0-4.242 0l-7 7a3 3 0 0 0 4.241 4.243h.001l.497-.5a.75.75 0 0 1 1.064 1.057l-.498.501-.002.002a4.5 4.5 0 0 1-6.364-6.364l7-7a4.5 4.5 0 0 1 6.368 6.36l-3.455 3.553A2.625 2.625 0 1 1 9.52 9.52l3.45-3.451a.75.75 0 1 1 1.061 1.06l-3.45 3.451a1.125 1.125 0 0 0 1.587 1.595l3.454-3.553a3 3 0 0 0 0-4.242Z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ $step['file']['label'] }}</span>
                        </a>
                    </div>
                @endif

                @if (! empty($step['extraHtml']))
                    <div class="mt-2">
                        {!! $step['extraHtml'] !!}
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</div>
