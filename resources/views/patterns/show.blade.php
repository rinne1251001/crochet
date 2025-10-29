@extends('layouts.app')

@section('title', $pattern->title)

@section('content')

<div class="show-card">

    <h1 class="show-title">{{ $pattern->title }}</h1>

    @php
        $decodedData = json_decode($data, true);
    @endphp

    @if(isset($decodedData) && is_array($decodedData) && count($decodedData) > 0)
        <div id="makingbox" style="margin:auto; background-color:#f6f6f6;"></div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const data = @json($decodedData);

                // --- 位置とサイズを考慮した描画範囲を算出 ---
                const xs = data.map(el => el.x);
                const ys = data.map(el => el.y);
                const widths = data.map(el => el.width);
                const heights = data.map(el => el.height);

                const minX = Math.min(...xs);
                const minY = Math.min(...ys);
                const maxX = Math.max(...xs.map((x, i) => x + widths[i]));
                const maxY = Math.max(...ys.map((y, i) => y + heights[i]));

                // --- 元の全体サイズ ---
                const width = maxX - minX;
                const height = maxY - minY;

                // --- スケーリング（少し余白を確保して中央に配置）---
                const targetSize = 480; // 内側に少し余白（20px分）を確保
                const scale = targetSize / Math.max(width, height);

                const makingbox = document.getElementById('makingbox');
                makingbox.style.width = '500px';
                makingbox.style.height = '500px';
                makingbox.style.position = 'relative';
                makingbox.style.marginTop = '20px';
                makingbox.style.overflow = 'hidden';

                // --- オフセット（中央寄せ）---
                const contentWidth = width * scale;
                const contentHeight = height * scale;
                const offsetX = (500 - contentWidth) / 2;
                const offsetY = (500 - contentHeight) / 2;

                // 記号を配置
                data.forEach(el => {
                    const img = document.createElement('img');
                    img.src = el.src;
                    img.width = el.width * scale;
                    img.height = el.height * scale;
                    img.style.position = 'absolute';
                    img.style.left = ((el.x - minX) * scale + offsetX) + 'px';
                    img.style.top = ((el.y - minY) * scale + offsetY) + 'px';
                    if (el.filter) img.style.filter = el.filter;
                    img.classList.add('symbol');
                    makingbox.appendChild(img);
                });
            });
        </script>
    @endif

    @if (!Auth::user()->is_bookmark($pattern->id))
        <form action="{{ route('bookmark.store', $pattern) }}" method="post">
            @csrf
            <button class="favoritestar" title="favoriteに入れる">☆</button>
        </form>
        @else
        <form action="{{ route('bookmark.destroy', $pattern) }}" method="post">
            @csrf
            @method('delete')
            <button class="favoritestar" title="favorite登録中">★</button>
        </form>
    @endif

    <p class="show-body">{!! nl2br(e($pattern->body)) !!}</p>

    <p class="show-date">{{ $pattern->created_at }}</p>

    @can('update', $pattern)
    <div class="save-container">
        <button class="button"><a href="{{ route('patterns.edit', $pattern) }}">編集</a></button>
        <form onsubmit="return confirm('本当に削除しますか？')" action="{{ route('patterns.destroy', $pattern) }}" method="post">
            @csrf 
            @method('delete')
            <button class="button" type="submit">削除</button>
        </form>
    </div>
    @endcan
</div>

@endsection