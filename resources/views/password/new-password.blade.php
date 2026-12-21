@extends('layout.home')

@section('page_title')
    New Password Form
@endsection

@section('content')
<div class="mx-4">
    <div class="bg-gray-50 border border-blue-950 p-10 rounded-sm max-w-xl mx-auto mt-24">
        <header class="text-center">
            <h2 class="text-2xl font-bold uppercase mb-1">
                New Password Form
            </h2>
            {{-- <p class="mb-4">We will send a link to your email, use that link to reset password.</p> --}}
        </header>

        <form method="POST" action="{{ route('reset-password-post') }}" enctype="multipart/form-data">
            @csrf
            @method('POST')
            <input type="text" hidden name="token" value="{{ $token }}">

            {{-- Test errors --}}
            @if ($errors->any())
              <div class="col-12">
                @foreach ($errors->all() as $error)
                    <div class="alert alert-danger">{{ $error }}</div>
                @endforeach
              </div>
            @endif

            @if (session()->has('error'))
              <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if (session()->has('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Reset Password --}}
            <div class="mb-4">
              <label for="email-input" class="block text-gray-700 font-medium">Reset Password</label>
              <input 
                id="email-input" 
                type="email" 
                name="email" 
                placeholder="Insert an email" 
                class="w-full px-4 py-2 border rounded-sm focus:ring focus:ring-blue-300 focus:outline-hidden"
                {{-- value="" --}}
              >
             {{-- @error('reset-password')
                <p class="text-red-700">{{ $message}}</p>
              @enderror --}}
              <label for="input-password" class="block text-gray-700 font-medium">Insert Password</label>
              <input 
                id="input-password"
                type="password"
                name="password" 
                placeholder="Insert password" 
                class="w-full px-4 py-2 border rounded-sm focus:ring focus:ring-blue-300 focus:outline-hidden"
                {{-- value="" --}}
              >
              <label for="input-password-confirmation" class="block text-gray-700 font-medium">Insert Password Confirmation</label>
              <input 
                id="input-password-confirmation"
                type="password" 
                name="password_confirmation" 
                placeholder="Insert password" 
                class="w-full px-4 py-2 border rounded-sm focus:ring focus:ring-blue-300 focus:outline-hidden"
                {{-- value="" --}}
              >
            </div>
                
            <div class="flex items-center justify-between">
              <button type="submit" name="submit" class="bg-blue-500 text-white px-4 py-2 rounded-sm hover:bg-blue-600 focus:outline-hidden">
                Reset password
              </button>
              <a href="/login" class="text-blue-500 hover:underline">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
