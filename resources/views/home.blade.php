@extends('layouts.app')
@section('title', 'マイページ')
@section('content')
@include('commons.errors')
<h1>{{ Auth::user()->name }}'s mypage</h1>

<div class="mypage-wrapper">
    <ul class="mypage-tabs">
        <li class="active">my patterns</li>
        <li>favorite</li>
        <li>in the making</li>
        <li>draft</li>
    </ul>

    <div class="mypage_container active">
        @include('patterns.patterns', ['patterns' => $patterns])
    </div>

    <div class="mypage_container">
        @include('patterns.patterns', ['patterns' => $bookmarks])
    </div>

    <div class="mypage_container">
    </div>

    <div class="mypage_container">
    </div>

</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('.mypage-tabs li');
        const containers = document.querySelectorAll('.mypage_container');

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            containers.forEach(c => c.classList.remove('active'));
            containers[index].classList.add('active');
            });
        });
    });
</script>
@endsection