@php
    $isAr = $isAr ?? (request()->is('ar') || request()->is('ar/*'));
    $prefix = $isAr ? '/ar' : '';
    $items = \App\Support\EditorialContent::blogItems($isAr);
@endphp
@extends('layouts.inner')

@section('title', $isAr ? 'المدونة والمقالات | بارتاسجن للمقاولات السعودية' : 'Blog & Insights | PARTASGEN Contracting Saudi Arabia')
@section('body_class', 'in-body')

@section('styles')
<style>
    .awritms .itmfg {
        border-radius: 14px;
        overflow: hidden;
        height: 310px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }
    .awritms .itmfg figure,
    .awritms .itmfg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .awritms h3 a {
        color: #1f242c;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .awritms h3 a:hover {
        color: #9a7b32;
    }
    .awritms .date {
        background: #f8f5ec;
        color: #9a7b32;
        padding: 6px 16px;
        font-weight: 600;
        border: 1px solid rgba(154, 123, 50, 0.25);
    }
    .awritms .more-btn {
        background: #9a7b32;
        color: #ffffff;
    }
    .blog-cat-pill {
        display: inline-block;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #9a7b32;
        margin-bottom: 10px;
    }
</style>
@endsection

@section('content')
<section class="wrapper banner-sc">
    <figure class="imgLiquid">
        <img src="{{ asset('assets/images/services/banner-infrastructure.jpg') }}" alt="{{ $isAr ? 'مدونة بارتاسجن للمقاولات' : 'Partasgen Contracting Blog' }}" width="1920" height="720" fetchpriority="high">
    </figure>
    <div class="container pt-md-21 pb-md-14 pt-16 pb-10">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="mnttls text-white d-flex flex-wrap">
                    <div class="ovrhdn">
                        <h1 class="mnttls text-white d-flex flex-wrap" data-cue="slideInDown" data-group="bnr">{{ $isAr ? 'المدونة والمقالات' : 'Blog & Insights' }}</h1>
                    </div>
                </div>
                <div class="ovrhdn">
                    <p class="mb-3 mb-md-0" data-cue="slideInDown" data-group="bnr">{{ $isAr ? 'رؤى هندسية وعملية حول قطاع المقاولات والبنية التحتية في المملكة' : 'Practical engineering insights across construction, MEP, and infrastructure in Saudi Arabia' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="wrapper">
    <div class="container py-lg-14 py-10">
        <div class="row gy-md-12 gy-10">
            @foreach($items as $item)
            <div class="col-md-12">
                <div class="awritms">
                    <div class="row d-flex align-items-center gx-md-12 gy-4" data-cues="slideInLeft">
                        <div class="col-md-6">
                            <div class="itmfg">
                                <figure class="imgLiquid">
                                    <a href="{{ url($prefix . '/blog/' . $item['slug']) }}">
                                        <img src="{{ asset(ltrim($item['image'], '/')) }}" alt="{{ $item['title'] }}" loading="lazy">
                                    </a>
                                </figure>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <span class="blog-cat-pill">{{ $item['category'] }}</span>
                            <h3>
                                <a href="{{ url($prefix . '/blog/' . $item['slug']) }}">{{ $item['title'] }}</a>
                            </h3>
                            <p class="text-muted mt-3 mb-4">{{ $item['excerpt'] }}</p>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <span class="date rounded-pill fs-16">{{ $item['date'] }}</span>
                                <a href="{{ url($prefix . '/blog/' . $item['slug']) }}" class="align-items-center d-flex" aria-label="{{ $item['title'] }}">
                                    <span class="more-btn"><i class="ti {{ $isAr ? 'ti-arrow-left' : 'ti-arrow-right' }}"></i></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
