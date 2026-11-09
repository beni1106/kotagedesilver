@props(['name'])
{{-- Bendera Indonesia (id) dan Inggris (en); beri ukuran lewat class, mis. class="h-3.5 w-5" --}}
@if ($name === 'id')
    <svg {{ $attributes->merge(['class' => 'h-3.5 w-5']) }} viewBox="0 0 30 20" aria-hidden="true">
        <rect width="30" height="10" fill="#E70011"/>
        <rect y="10" width="30" height="10" fill="#FFFFFF"/>
        <rect x=".5" y=".5" width="29" height="19" fill="none" stroke="#16181d" stroke-opacity=".25"/>
    </svg>
@else
    @php $uid = 'uj'.\Illuminate\Support\Str::random(6); @endphp
    <svg {{ $attributes->merge(['class' => 'h-3.5 w-5']) }} viewBox="0 0 60 40" preserveAspectRatio="none" aria-hidden="true">
        <clipPath id="{{ $uid }}a"><rect width="60" height="40"/></clipPath>
        <clipPath id="{{ $uid }}b"><path d="M30 20h30v20zM30 20v20H0zM30 20H0V0zM30 20V0h30z"/></clipPath>
        <g clip-path="url(#{{ $uid }}a)">
            <rect width="60" height="40" fill="#012169"/>
            <path d="M0 0l60 40M60 0L0 40" stroke="#FFFFFF" stroke-width="8"/>
            <path d="M0 0l60 40M60 0L0 40" clip-path="url(#{{ $uid }}b)" stroke="#C8102E" stroke-width="5"/>
            <path d="M30 0v40M0 20h60" stroke="#FFFFFF" stroke-width="13"/>
            <path d="M30 0v40M0 20h60" stroke="#C8102E" stroke-width="8"/>
        </g>
        <rect x=".5" y=".5" width="59" height="39" fill="none" stroke="#16181d" stroke-opacity=".25"/>
    </svg>
@endif