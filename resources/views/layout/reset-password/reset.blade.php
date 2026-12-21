@extends('layout.home')

@section('page_title')
    Reset Password Form
@endsection

@section('content')
<div class="mx-4">
  <div class="bg-gray-50 border border-blue-950 p-10 rounded-sm max-w-xl mx-auto mt-24">
    <header class="text-center">
        <h2 class="text-2xl font-bold uppercase mb-1">
            Reset Password Form
        </h2>
        <p class="mb-4">We will send a link to your email, use that link to reset password.</p>
    </header>

    <form method="POST" action="{{ route('forget-password-post') }}" enctype="multipart/form-data">
      @csrf
      @method('POST')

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
        <label for="reset-password-input" class="block text-gray-700 font-medium">Reset Password</label>
        <input 
          type="email" 
          id="reset-password-input" 
          name="email" 
          placeholder="Insert an email for resetting password" 
          class="w-full px-4 py-2 border rounded-sm focus:ring focus:ring-blue-300 focus:outline-hidden"
          {{-- value="" --}}
        >
        {{-- @error('reset-password')
          <p class="text-red-700">{{ $message}}</p>
        @enderror --}}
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