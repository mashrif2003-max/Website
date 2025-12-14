@props(['messages'])

@if ($messages)
    <div {{ $attributes->merge(['class' => 'text-danger small']) }}>
        @php
            $messages = is_iterable($messages) ? $messages : [$messages];
        @endphp

        @foreach ($messages as $message)
            <div>{{ $message }}</div>
        @endforeach
    </div>
@endif
