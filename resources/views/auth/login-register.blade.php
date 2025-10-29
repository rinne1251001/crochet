@extends('layouts.app')

@section('title', 'ログイン・会員登録')

@section('content')


<div class="login-container">
    @include('commons.errors')
  <div class="welcome">
    <div class="pinkbox">
      <!-- 登録フォーム -->
      <div class="signup nodisplay">
        <h1>register</h1>
        <form action="{{ route('register') }}" method="post">
            @csrf
            <input type="text" name="name" placeholder="username" value="{{ old('name') }}">
            <input type="email" name="email" placeholder="email" value="{{ old('email') }}">
            <input type="password" name="password" placeholder="password">
            <input type="password" name="password_confirmation" placeholder="confirm password">
            <button type="submit" class="button submit">create account</button>
        </form>
      </div>

      <!-- ログインフォーム -->
      <div class="signin">
        <h1>sign in</h1>
        <form action="{{ route('login') }}" method="post">
            @csrf
            <input type="email" name="email" placeholder="email" value="{{ old('email') }}">
            <input type="password" name="password" placeholder="password">
            <div class="checkbox">
                <input type="checkbox" id="remember" name="remember" />
                <label for="remember">remember me</label>
            </div>
            <button type="submit" class="button submit">login</button>
        </form>
      </div>
    </div>

    <!-- 左側：ログインボタン表示 -->
    <div class="leftbox">
      <h2 class="title">crocheting</h2>
      <p class="desc">make your perfect <span>patterns</span></p>
      <img class="yarn-img" src="images/pink.png" alt="">
      <p class="account">have an account?</p>
      <button class="button" id="signin">login</button>
    </div>

    <!-- 右側：サインアップボタン表示 -->
    <div class="rightbox">
      <h2 class="title">crocheting</h2>
      <p class="desc">make your perfect <span>patterns</span></p>
      <img class="yarn-img" src="images/purple.png" alt="">
      <p class="account">don't have an account?</p>
      <button class="button" id="signup">sign up</button>
    </div>
  </div>
</div>



<script>
	document.addEventListener('DOMContentLoaded', function() {

		const signupBtn = document.getElementById('signup');
		const signinBtn = document.getElementById('signin');
		const pinkbox = document.querySelector('.pinkbox');
		const signinForm = document.querySelector('.signin');
		const signupForm = document.querySelector('.signup');

		// 「Sign up」ボタンをクリックしたとき
		signupBtn.addEventListener('click', function() {
		  pinkbox.style.transform = 'translateX(80%)';
		  signinForm.classList.add('nodisplay');
		  signupForm.classList.remove('nodisplay');
		});

		// 「Sign in」ボタンをクリックしたとき
		signinBtn.addEventListener('click', function() {
		  pinkbox.style.transform = 'translateX(0%)';
		  signupForm.classList.add('nodisplay');
		  signinForm.classList.remove('nodisplay');
		});
	});
</script>

@endsection