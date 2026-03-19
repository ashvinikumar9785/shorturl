<button {{ $attributes->merge(['type' => 'submit', 'style' => 'background-color: #0ea5e9; color: #ffffff !important;', 'class' => 'inline-flex items-center px-4 py-2 bg-sky-500 border border-transparent rounded-md font-bold text-sm text-white uppercase tracking-widest hover:bg-sky-600 focus:bg-sky-700 active:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
