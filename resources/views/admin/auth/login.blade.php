@extends('layouts.admin-auth')

@section('title','Admin Login')

@section('content')

<div class="login-card">

    <div class="login-logo">

        <img
            src="{{ asset('images/SaveTikVideoLogo.png') }}"
            alt="SaveTikVideo">

        <h1>

            SaveTikVideo

        </h1>

        <p>

            Administrator Panel

        </p>

    </div>

    @if(session('error'))

        <div class="alert">

            {{ session('error') }}

        </div>

    @endif

    @if($errors->any())

        <div class="alert">

            {{ $errors->first() }}

        </div>

    @endif

    <form
        method="POST"
        action="{{ route('admin.login') }}">

        @csrf

        <div class="form-group">

            <label>

                Email Address

            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus>

        </div>

        <div class="form-group">

            <label>

                Password

            </label>

            <div class="password-wrapper">

                <input
                    type="password"
                    name="password"
                    id="password"
                    required>

                <button
                    type="button"
                    class="toggle-password"
                    id="togglePassword">

                    👁

                </button>

            </div>

        </div>

        <button
            class="login-button"
            type="submit">

            Sign In

        </button>

    </form>

</div>

<script>

const password=document.getElementById('password');

const toggle=document.getElementById('togglePassword');

toggle.addEventListener('click',()=>{

    if(password.type==='password'){

        password.type='text';

        toggle.textContent='🙈';

    }else{

        password.type='password';

        toggle.textContent='👁';

    }

});

</script>

@endsection