@props(['name', 'class' => 'h-5 w-5'])

@php
$baseAttributes = $attributes->merge(['class' => $class]);
@endphp

@switch($name)
@case('book-open')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
    <rect x="3.75" y="4.5" width="7.5" height="15" rx="2" ry="2" stroke-linejoin="round" />
    <rect x="12.75" y="4.5" width="7.5" height="15" rx="2" ry="2" stroke-linejoin="round" />
    <path stroke-linecap="round" d="M12 6v12" />
</svg>
@break

@case('bolt')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M13.5 2.25 4.5 12h5.25v9.75l9-11.25H13.5z" />
</svg>
@break

@case('check-circle')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="8.25" />
    <path d="M9 12.75 11.25 15l3.75-4.5" />
</svg>
@break

@case('tag')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M3.75 8.25v4.5l8.25 8.25 8.25-8.25-8.25-8.25h-4.5a3 3 0 0 0-3 3Z" />
    <circle cx="8.25" cy="8.25" r="1.125" />
</svg>
@break

@case('layers')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="m12 4.5 8.25 4.5L12 13.5 3.75 9z" />
    <path d="m4.5 13.5 7.5 4.125 7.5-4.125" />
    <path d="m4.5 17.25 7.5 4.125 7.5-4.125" />
</svg>
@break

@case('lock-closed')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <rect x="4.5" y="10.5" width="15" height="9" rx="2" />
    <path d="M8.25 10.5V8.25a3.75 3.75 0 0 1 7.5 0v2.25" />
    <path d="M12 14.25v2.25" />
</svg>
@break

@case('cog')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="2.25" />
    <path d="M12 5.25V3.75M17.303 6.697l1.061-1.061M18.75 12h1.5M17.303 17.303l1.061 1.061M12 18.75v1.5M6.697 17.303l-1.061 1.061M4.5 12H3M6.697 6.697 5.636 5.636" />
</svg>
@break

@case('globe')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="8.25" />
    <path d="M3.75 12h16.5" />
    <path d="M12 3.75c2.25 2.25 2.25 14.25 0 16.5" />
    <path d="M12 3.75c-2.25 2.25-2.25 14.25 0 16.5" />
</svg>
@break

@case('users')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M15.75 7.5a3 3 0 1 1 5.25 2.043" />
    <path d="M16.5 18.75v-.75a3.75 3.75 0 0 0-6.75-2.25" />
    <circle cx="8.25" cy="8.25" r="3" />
    <path d="M2.25 18.75v-.75a4.5 4.5 0 0 1 9 0v.75" />
</svg>
@break

@case('chart')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M4.5 19.5h15" />
    <rect x="6.75" y="11.25" width="2.25" height="6.75" rx="0.75" />
    <rect x="10.875" y="7.5" width="2.25" height="10.5" rx="0.75" />
    <rect x="15" y="4.5" width="2.25" height="13.5" rx="0.75" />
</svg>
@break

@case('sparkle')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M12 3.75 13.5 9l5.25 1.5L13.5 12 12 17.25 10.5 12 5.25 10.5 10.5 9z" />
    <path d="M6.75 4.5 7.5 6.75 9.75 7.5 7.5 8.25 6.75 10.5 6 8.25 3.75 7.5 6 6.75z" />
</svg>
@break

@case('package')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M3.75 7.5 12 3.75 20.25 7.5v9l-8.25 3.75-8.25-3.75z" />
    <path d="m3.75 7.5 8.25 3.75 8.25-3.75" />
    <path d="M12 11.25v9" />
</svg>
@break

@case('bell')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M7.5 17.25h9l-.75-1.5a5.25 5.25 0 0 1-.525-2.25v-2.25a4.5 4.5 0 1 0-9 0v2.25c0 .77-.18 1.53-.525 2.25z" />
    <path d="M9.75 17.25a2.25 2.25 0 0 0 4.5 0" />
</svg>
@break

@case('pencil')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M4.5 15.75v3.75h3.75L19.5 8.25a1.5 1.5 0 0 0 0-2.121l-2.629-2.629a1.5 1.5 0 0 0-2.121 0z" />
    <path d="M13.5 5.25 18.75 10.5" />
</svg>
@break

@case('target')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="7.5" />
    <circle cx="12" cy="12" r="3.75" />
    <circle cx="12" cy="12" r="1.5" fill="currentColor" stroke="none" />
</svg>
@break

@case('mail')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <rect x="3.75" y="6" width="16.5" height="12" rx="2" />
    <path d="m4.5 7.5 7.5 6 7.5-6" />
</svg>
@break

@case('user')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="8.25" r="3.375" />
    <path d="M6 19.5v-.75a6 6 0 0 1 12 0v.75" />
</svg>
@break

@case('pen')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M5.25 18.75 3.75 21l2.25-1.5 11.4-11.4a1.5 1.5 0 0 0 0-2.121l-1.929-1.929a1.5 1.5 0 0 0-2.121 0z" />
    <path d="M13.5 5.25 18.75 10.5" />
</svg>
@break

@case('calendar')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <rect x="3.75" y="5.25" width="16.5" height="15" rx="2" />
    <path d="M7.5 3.75v3" />
    <path d="M16.5 3.75v3" />
    <path d="M3.75 9.75h16.5" />
</svg>
@break

@case('search')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="10.5" cy="10.5" r="5.25" />
    <path d="M21 21 15.75 15.75" />
</svg>
@break

@case('handshake')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M3.75 13.5 7.5 9.75l3.375 3.375a2.25 2.25 0 0 0 3.181 0l1.194-1.194a1.5 1.5 0 0 1 2.122 0l2.878 2.878" />
    <path d="m10.875 10.5 2.25-2.25" />
    <path d="M2.25 12 6 8.25h3l2.25 2.25" />
    <path d="M21.75 12.75 18 9h-3l-2.25 2.25" />
</svg>
@break

@case('sparkles')
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M12 4.5 13.5 9l4.5 1.5-4.5 1.5L12 16.5l-1.5-4.5L6 10.5 10.5 9z" />
    <path d="M6 4.5 6.75 6.75 9 7.5 6.75 8.25 6 10.5 5.25 8.25 3 7.5 5.25 6.75z" />
</svg>
@break

@default
<svg {{ $baseAttributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="8.25" />
</svg>
@endswitch