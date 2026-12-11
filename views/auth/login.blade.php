@extends('layouts.app')

@section('body_class', 'sign-in-page')

@section('content')
<section class="container sign-in my-5">
  <div class="sign-in-card">
      <div>
        <h1 class="fs-xl mb-4">Sign in</h1>
        <form method="POST" action="{{ route('login') }}" class="d-flex flex-column gap-3">
          @csrf
          <div class="form-wrap d-flex flex-column gap-2">
            <label for="email-signin">Email</label>
            <input type="email" id="email-signin" name="email" class="w-100 px-3 @error('email') is-invalid @enderror" value="{{ old('email') }}" autocomplete="email" required autofocus>
            @error('email')<span class="text-danger fs-sm" role="alert">{{ $message }}</span>@enderror
          </div>
          <div class="form-wrap d-flex flex-column gap-2">
            <label for="password-signin" class="d-flex justify-content-between">Password <button type="button" class="password-toggle border-0 bg-transparent p-0 fs-sm" aria-controls="password-signin" aria-label="Show password"><i class="bi bi-eye-slash-fill" aria-hidden="true"></i> <span>Show</span></button></label>
            <input type="password" id="password-signin" name="password" class="w-100 px-3 @error('password') is-invalid @enderror" autocomplete="current-password" required>
            @error('password')<span class="text-danger fs-sm" role="alert">{{ $message }}</span>@enderror
          </div>
          <label class="d-flex gap-2 align-items-center" for="remember-signin"><input type="checkbox" id="remember-signin" name="remember" value="1" @checked(old('remember'))> Remember me</label>
          <button type="submit" class="submit w-100 bg-purple text-white">Sign in</button>
        </form>
      </div>
      <div class="sign-in-request">
        <h2 class="fs-lg mb-3">Request an account</h2>
        <p>Archive accounts are provided by the Sing Sing Prison Museum team. Contact an administrator to request access.</p>
        <ul class="ps-3">
          <li class="my-2">Tell the museum how you plan to contribute to the archive.</li>
          <li class="my-2">Describe any stories or materials you would like to share.</li>
          <li class="my-2">Include your contact details so the team can respond.</li>
        </ul>
        <a class="request-account-button bg-grey-dark text-white text-decoration-none" href="https://www.singsingprisonmuseum.org/contact.html">Request an account</a>
      </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
  document.querySelector('.password-toggle')?.addEventListener('click', function () {
    const input = document.getElementById('password-signin');
    const visible = input.type === 'password';
    input.type = visible ? 'text' : 'password';
    this.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
    this.querySelector('span').textContent = visible ? 'Hide' : 'Show';
    this.querySelector('i').className = visible ? 'bi bi-eye-fill' : 'bi bi-eye-slash-fill';
  });
</script>
@endpush
