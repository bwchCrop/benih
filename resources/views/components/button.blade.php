@props(['route' => '#', 'rounded' => true])

<a class="{{ $rounded ? 'rounded-full' : '' }} bg-woodGoldHigh inline-block px-4 py-2 font-lato capitalize text-white"
    href="{{ $route }}">{{ $slot }} </a>
