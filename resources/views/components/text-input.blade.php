@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 rounded-xl shadow-sm text-ink focus:border-royal focus:ring-royal transition duration-200 ease-out']) }}>
