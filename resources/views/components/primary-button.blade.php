<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-md border border-transparent bg-[#0d6efd] px-3 py-1.5 text-base font-normal leading-6 text-white transition-colors hover:bg-[#0b5ed7] active:bg-[#0a58ca] focus:outline-none focus:ring-4 focus:ring-[#0d6efd]/50 disabled:pointer-events-none disabled:opacity-65']) }}>
    {{ $slot }}
</button>
