@extends('layouts.app')

@section('title', '編み図一覧')

@section('content')
    <h1 class="page-heading">みんなの編み図</h1>

    <div class="mypage-wrapper">
        <ul class="tabs">
            <li class="active">popularity</li>
            <li>newest</li>
        </ul>

        <div class="mypage_container active">
            @include('patterns.patterns', ['patterns' => $popular_patterns])
        </div>

        <div class="mypage_container">
            @include('patterns.patterns', ['patterns' => $newest_patterns])
        </div>
    </div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('.tabs li');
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