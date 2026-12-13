@props(['name'])

@switch($name)
    @case('Facebook')
        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V11H8v3h2v7h3v-7h2.5l.5-3H13V9.5c0-.28.22-.5.5-.5Z"/></svg>
        @break
    @case('Instagram')
        <svg class="w-4 h-4 fill-none stroke-current" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
        @break
    @case('LinkedIn')
        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.94 8.5A1.94 1.94 0 1 1 6.94 4.6a1.94 1.94 0 0 1 0 3.9ZM5.25 10h3.38v10H5.25V10Zm5.5 0h3.24v1.37h.05c.45-.85 1.56-1.75 3.21-1.75 3.43 0 4.06 2.26 4.06 5.19V20h-3.38v-4.61c0-1.1-.02-2.51-1.53-2.51-1.53 0-1.76 1.2-1.76 2.43V20h-3.38V10Z"/></svg>
        @break
    @case('YouTube')
        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.95C17.93 4.75 12 4.75 12 4.75s-5.93 0-7.64.49a2.75 2.75 0 0 0-1.94 1.95C2 8.91 2 12.5 2 12.5s0 3.59.42 5.31a2.75 2.75 0 0 0 1.94 1.95c1.71.49 7.64.49 7.64.49s5.93 0 7.64-.49a2.75 2.75 0 0 0 1.94-1.95c.42-1.72.42-5.31.42-5.31s0-3.59-.42-5.31ZM10 15.5v-6l5.2 3-5.2 3Z"/></svg>
        @break
    @case('X')
        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 3H21l-6.56 7.498L22.156 21h-6.04l-4.73-6.185L5.97 21H3.21l7.016-8.018L2.844 3h6.194l4.276 5.654L18.244 3Zm-1.06 16.2h1.67L8.11 4.71H6.318L17.184 19.2Z"/></svg>
        @break
    @default
        <svg class="w-4 h-4 fill-none stroke-current" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-12.57 7.46L3 20l1.14-4.73A8.5 8.5 0 1 1 21 11.5Z"/></svg>
@endswitch
