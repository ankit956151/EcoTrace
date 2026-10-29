@extends('layouts.base')

@section('title', 'Register Account')

@section('body')
<div class="min-h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-slate-100">
    <div class="sm:mx-auto sm:w-full sm:max-w-lg text-center">
        <span class="inline-flex items-center justify-center p-3 bg-emerald-600 rounded-xl text-white shadow-lg shadow-emerald-700/30">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
        </span>
        <h2 class="mt-4 text-2xl font-extrabold text-slate-900 tracking-tight">Create EcoTrace Account</h2>
        <p class="mt-1 text-sm text-slate-600">Join the safe, accountable e-waste collection network</p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-lg">
        <div class="bg-white py-8 px-4 shadow-xl sm:rounded-2xl sm:px-10 border border-slate-200/80">
            @if($errors->any())
                <div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-xs font-medium text-rose-800">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="space-y-4" action="{{ route('register') }}" method="POST" id="reg-form">
                @csrf

                <!-- Account Role -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Select Role</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="border border-slate-200 rounded-lg p-3 flex items-center cursor-pointer hover:border-emerald-500 transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50">
                            <input type="radio" name="role" value="customer" {{ old('role', 'customer') === 'customer' ? 'checked' : '' }} class="text-emerald-600 focus:ring-emerald-500 mr-2" onchange="toggleSellerFields(false)">
                            <div>
                                <span class="text-sm font-semibold text-slate-800 block">Generator / Customer</span>
                                <span class="text-xs text-slate-500">Request e-waste pickup</span>
                            </div>
                        </label>
                        <label class="border border-slate-200 rounded-lg p-3 flex items-center cursor-pointer hover:border-emerald-500 transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50">
                            <input type="radio" name="role" value="seller" {{ old('role') === 'seller' ? 'checked' : '' }} class="text-emerald-600 focus:ring-emerald-500 mr-2" onchange="toggleSellerFields(true)">
                            <div>
                                <span class="text-sm font-semibold text-slate-800 block">Collection Partner</span>
                                <span class="text-xs text-slate-500">Pick up & manage jobs</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Full Name</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Email Address</label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}"
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                </div>

                <!-- Seller-specific Company fields -->
                <div id="seller-fields" class="{{ old('role') === 'seller' ? '' : 'hidden' }} space-y-4 pt-2 border-t border-slate-100">
                    <div>
                        <label for="company_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Partner / Organization Name</label>
                        <input id="company_name" name="company_name" type="text" value="{{ old('company_name') }}"
                            class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="registration_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Company Registration / License Number</label>
                        <input id="registration_number" name="registration_number" type="text" value="{{ old('registration_number') }}"
                            class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Phone</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                            class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="city" class="block text-xs font-bold uppercase tracking-wider text-slate-700">City</label>
                        <input id="city" name="city" type="text" value="{{ old('city') }}"
                            class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Password</label>
                        <input id="password" name="password" type="password" required
                            class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                            class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-md text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition">
                        Register Account
                    </button>
                </div>
            </form>

            <div class="mt-6 border-t border-slate-200 pt-4 text-center">
                <p class="text-xs text-slate-600">
                    Already registered?
                    <a href="{{ route('login') }}" class="font-semibold text-emerald-600 hover:text-emerald-500">Sign in here</a>
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleSellerFields(isSeller) {
    const el = document.getElementById('seller-fields');
    if (el) {
        if (isSeller) {
            el.classList.remove('hidden');
        } else {
            el.classList.add('hidden');
        }
    }
}
</script>
@endpush
@endsection
