@if(session()->has('message')) 
    <div data-banner role="status"
        class="banner fixed top-20 left-1/2 z-50 w-max max-w-[90vw] -translate-x-1/2 rounded-lg bg-slate-800 px-6 py-3 text-center text-white shadow-lg"
        >
        <p>{{ session('message') }}</p>
    </div>
@endif