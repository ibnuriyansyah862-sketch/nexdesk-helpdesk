<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-[#F8FAFC]">
        
        <div class="w-full sm:max-w-md px-6 text-center">
            
            <div class="mb-8">
                <h1 class="text-4xl font-extrabold tracking-widest text-[#5A738E] font-syne uppercase">
                    HELPDESK
                </h1>
                <h2 class="text-2xl font-bold text-[#0F172A] mt-1 tracking-wide uppercase font-sans">
                    REGISTER USER
                </h2>
            </div>

            <x-auth-session-status class="mb-4 text-left" :status="session('status')" />

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>

                    <input id="name"
                           type="name"
                           name="name"
                           value="{{ old('name')}}"
                           placeholder="Name"
                           required
                           autofocus
                           autocomplete="username"
                           class="w-full px-5 py-3.5 bg-[#C0C0C0] text-white placeholder-white font-medium rounded-2xl border-none focus:bg-[#A9A9A9] focus:ring-0 transition duration-200 text-center"/>
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-left" />
                </div>

                <div>
                    <input id="email" 
                           type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           placeholder="Email"
                           required 
                           autofocus 
                           autocomplete="username"
                           class="w-full px-5 py-3.5 bg-[#C0C0C0] text-white placeholder-white font-medium rounded-2xl border-none focus:bg-[#A9A9A9] focus:ring-0 transition duration-200 text-center" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-left" />
                </div>

                <div>
                    <input id="password" 
                           type="password" 
                           name="password" 
                           placeholder="Password"
                           required 
                           autocomplete="current-password"
                           class="w-full px-5 py-3.5 bg-[#C0C0C0] text-white placeholder-white font-medium rounded-2xl border-none focus:bg-[#A9A9A9] focus:ring-0 transition duration-200 text-center" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-left" />
                </div>

               <div>
                    <input id="password_confirmation" 
                           type="password" 
                           name="password_confirmation" 
                           placeholder="Confirm Password"
                           required 
                           autocomplete="new-password"
                           class="w-full px-5 py-3.5 bg-[#C0C0C0] text-white placeholder-white font-medium rounded-2xl border-none focus:bg-[#A9A9A9] focus:ring-0 transition duration-200 text-center" />
                    
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-left" />
                </div>

                <div class="text-center pt-2">
                    <span class="text-sm font-semibold text-black">Already have an account? </span>
                    <a href="{{ route('login') }}" class="text-sm font-bold text-black hover:underline">
                        Login here
                    </a>
                </div>

                <div class="flex justify-center pt-4">
                    <button type="submit" 
                            class="px-10 py-2 bg-[#C0C0C0] text-white font-bold rounded-xl hover:bg-[#A9A9A9] focus:outline-none transition duration-150 shadow-sm">
                        Submit
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-guest-layout>