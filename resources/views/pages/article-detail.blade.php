@php
    $isAr = $isAr ?? (request()->is('ar') || request()->is('ar/*'));
    $prefix = $isAr ? '/ar' : '';
    $backUrl = $type === 'blog' ? url($prefix . '/blogs') : url($prefix . '/news');
    $backLabel = $type === 'blog'
        ? ($isAr ? 'العودة إلى المدونة' : 'Back to All Articles')
        : ($isAr ? 'العودة إلى الأخبار' : 'Back to All News');
@endphp
@extends('layouts.inner')

@section('title', $article['title'] . ' | PARTASGEN Contracting')
@section('body_class', 'in-body')

@section('styles')
<style>
    .article-featured-img {
        width: 100%;
        max-height: 520px;
        object-fit: cover;
        border-radius: 16px;
        box-shadow: 0 14px 40px rgba(0, 0, 0, 0.1);
    }
    .article-meta-badge {
        display: inline-block;
        background: #f8f5ec;
        color: #9a7b32;
        border: 1px solid rgba(154, 123, 50, 0.3);
        border-radius: 999px;
        padding: 5px 16px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .article-body p {
        font-size: 1.08rem;
        line-height: 1.85;
        color: #363d49;
        margin-bottom: 1.35rem;
    }
</style>
@endsection

@section('content')
<section class="wrapper banner-sc">
    <figure class="imgLiquid">
        <img src="{{ asset(ltrim($article['image'], '/')) }}" alt="{{ $article['title'] }}" width="1920" height="720" fetchpriority="high">
    </figure>
    <div class="container pt-md-21 pb-md-14 pt-16 pb-10">
        <div class="row align-items-center">
            <div class="col-md-10">
                <span class="article-meta-badge mb-3">{{ $article['category'] }}</span>
                <h1 class="mnttls text-white" style="font-size: clamp(1.8rem, 3.2vw, 2.8rem); line-height: 1.25;">{{ $article['title'] }}</h1>
                <p class="mb-0 text-white" style="opacity: 0.9;">{{ $article['date'] }}</p>
            </div>
        </div>
    </div>
</section>

<section class="wrapper">
    <div class="container py-lg-14 py-10">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <img src="{{ asset(ltrim($article['image'], '/')) }}" alt="{{ $article['title'] }}" class="article-featured-img mb-8">
                <div class="article-body">
                    <p class="lead fw-semibold" style="color: #1f242c;">{{ $article['excerpt'] }}</p>
                    <hr class="my-6" style="opacity: 0.15;">
                    @foreach($article['paragraphs'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
                <div class="mt-8 pt-6 border-top d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <a href="{{ $backUrl }}" class="btn rounded-pill text-white" style="background: #9a7b32; padding: 10px 26px; font-weight: 600;">
                        <i class="ti {{ $isAr ? 'ti-arrow-right' : 'ti-arrow-left' }} me-2"></i>{{ $backLabel }}
                    </a>
                    <a href="{{ url($prefix . '/contact') }}" class="btn rounded-pill" style="border: 1.5px solid #9a7b32; color: #9a7b32; padding: 10px 26px; font-weight: 600;">
                        {{ $isAr ? 'تواصل معنا' : 'Contact Partasgen' }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
