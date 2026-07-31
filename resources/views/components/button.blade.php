@props(['type' => 'button', 'class' => 'rounded-md', 'title' => '', 'customClass' => '', 'leftIcon' => '', 'rightIcon' => ''])

{{--
    This is a reusable button component.
    Use it like this:
    <x-button type="submit" class="additional-classes" title="Click Me" />
--}}

<button type="{{ $type }}" @if($customClass) class="{{ $customClass }}" @else class="w-full py-3 px-4 text-sm tracking-wide font-semibold text-white bg-main-600 hover:bg-main-700 active:bg-main-800 rounded-lg shadow-sm shadow-main-600/20 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-main-300 {{ $class }}" @endif >
    {{ $leftIcon }}
    {{ $title }}
    {{ $rightIcon }}
</button>