@extends('layouts.app')

@section('title', $pattern->title . '編集中')

@section('content')

<form action="{{ route('patterns.update', $pattern) }}" method="post">
    @method('patch')
    <form action="{{ route('patterns.editMaking', $pattern) }}" method="GET">
        <input type="hidden" name="data" value="{{ $pattern->data }}">
        <button type="submit">編み図編集</button>
    </form>
    @include('patterns.form')
    <button type="submit">更新する</button>
    <button><a href="{{ route('patterns.show', $pattern) }}">キャンセル</a></button>
</form>

@endsection()