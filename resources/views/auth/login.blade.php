@extends('layouts.app')

@section('content')
<div class="login-container">
    <div class="login-box">
        <h2>Login</h2>
        
        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    id="email"
                    name="email" 
                    placeholder="Masukkan email" 
                    required
                    value="{{ old('email') }}"
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password"
                    name="password" 
                    placeholder="Masukkan password" 
                    required
                >
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>
</div>
@endsection