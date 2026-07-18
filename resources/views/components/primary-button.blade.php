<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#0071C2] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#005999] focus:bg-[#005999] active:bg-[#003580] focus:outline-none focus:ring-2 focus:ring-[#0071C2] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
