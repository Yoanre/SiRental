<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-5 py-2.5 bg-royal border border-transparent rounded-xl font-bold text-sm text-white hover:bg-navy focus:outline-none focus:ring-2 focus:ring-royal focus:ring-offset-2 active:bg-navy disabled:opacity-60 disabled:cursor-not-allowed transition duration-200 ease-out']) }}>
    {{ $slot }}
</button>
