@extends('layouts.app')

@section('title', '編み図作成中')

@section('content')
@include('commons.errors')

@php
    $decodedData = json_decode($data, true);
@endphp

<form action="{{ route('patterns.store') }}" method="post">
    @csrf
    @if(isset($decodedData) && is_array($decodedData) && count($decodedData) > 0)
        <div id="makingbox" style="margin:auto; background-color:#FFF;"></div>

        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const data = @json($decodedData);

            //位置とサイズを考慮した描画範囲を算出
            const xs = data.map(el => el.x);
            const ys = data.map(el => el.y);
            const widths = data.map(el => el.width);
            const heights = data.map(el => el.height);

            const minX = Math.min(...xs);
            const minY = Math.min(...ys);
            const maxX = Math.max(...xs.map((x, i) => x + widths[i]));
            const maxY = Math.max(...ys.map((y, i) => y + heights[i]));

            //元の全体サイズ
            const width = maxX - minX;
            const height = maxY - minY;

            //（少し余白を確保して中央に配置）
            const targetSize = 480;
            const scale = targetSize / Math.max(width, height);

            const makingbox = document.getElementById('makingbox');
            makingbox.style.width = '500px';
            makingbox.style.height = '500px';
            makingbox.style.position = 'relative';
            makingbox.style.marginTop = '20px';
            makingbox.style.overflow = 'hidden';

            //オフセット（中央寄せ）
            const contentWidth = width * scale;
            const contentHeight = height * scale;
            const offsetX = (500 - contentWidth) / 2;
            const offsetY = (500 - contentHeight) / 2;

            //記号を配置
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

    @include('patterns.form')
    <button type="submit">投稿する</button>
    <button><a href="{{ route('patterns.index') }}">キャンセル</a></button>
</form>

@endsection