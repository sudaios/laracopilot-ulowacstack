@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl border border-white/20 p-8">
            <div class="text-center mb-8">
                <i class="fas fa-envelope-open text-6xl text-purple-400 mb-4"></i>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
                    Verify Your Email
                </h1>
                <p class="text-gray-300 mt-2">We've sent a verification link to your email</p>
            </div>

            @if (session('status') == 'verification-link-sent')
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-lg mb-6">
                A new verification link has been sent to your email address.
            </div>
            @endif

            <div class="text-center space-y-4">
                <p class="text-gray-300">
                    Please check your email and click the verification link to continue.
                </p>

                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" 
                            class="bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                        Resend Verification Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-purple-400 hover:text-purple-300 font-medium transition-colors">
                        Sign out
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection