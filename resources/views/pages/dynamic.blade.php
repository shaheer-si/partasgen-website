@extends('layouts.inner')

@section('title', ($pageTitle ?? 'Partasgen Contracting') . ' | PARTASGEN Contracting Saudi Arabia')
@section('body_class', $bodyClass ?? 'in-body')

@section('styles')
<style>
/* Golden, White & Deep Charcoal Hexagon Theme (Matches English About Us) */
.hex1, .hex2 { position: relative; }
.hex > * { position: relative; z-index: 1; }
.hex-b, .hex-b-rev {
    background-image: none !important;
    color: #ffffff !important;
}
.hex-b::before, .hex-b-rev::before {
    content: "";
    position: absolute;
    inset: 4px;
    background: linear-gradient(135deg, #b39140 0%, #9a7b32 55%, #826524 100%);
    -webkit-clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
    clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
    z-index: 0;
    pointer-events: none;
}
.hex-g, .hex-g-rev {
    background-image: none !important;
    color: #1f242c !important;
}
.hex-g::before, .hex-g-rev::before {
    content: "";
    position: absolute;
    inset: 4px;
    background: #ffffff;
    -webkit-clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
    clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
    z-index: 0;
    pointer-events: none;
}
.hex-g::after, .hex-g-rev::after {
    content: "";
    position: absolute;
    inset: 2px;
    background: rgba(154, 123, 50, 0.35);
    -webkit-clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
    clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
    z-index: -1;
    pointer-events: none;
}
.hex .lf-tlb {
    font-weight: 700 !important;
    text-align: center !important;
}
.hex-b .lf-tlb, .hex-b-rev .lf-tlb { color: #ffffff !important; }
.hex-g .lf-tlb, .hex-g-rev .lf-tlb { color: #1f242c !important; }
.hex-b img.ic-icon, .hex-b-rev img.ic-icon { filter: brightness(0) invert(1); }
.hex-b p, .hex-b-rev p { color: #ffffff !important; }
.hex-g p, .hex-g-rev p { color: #2d333d !important; }
.hex .ic-para { text-align: center !important; }
.tltb { color: #1f242c !important; font-weight: 700 !important; }
@media (min-width: 992px) {
    .col-lg-8 > div {
        justify-content: flex-end !important;
    }
    .col-lg-8 .ic-list.last {
        width: auto !important;
        margin-right: auto !important;
        margin-left: 0 !important;
        justify-content: flex-end !important;
    }
}

@media (max-width: 767.98px) {
    .hex-cont {
        width: 100% !important;
        max-width: 360px !important;
        min-height: auto !important;
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 12px !important;
        justify-items: center !important;
        margin: 0 auto 2.5rem !important;
    }
    .hex-cont .hex,
    .hex-cont .hex1,
    .hex-cont .hex2,
    .hex-cont .hex3,
    .hex-cont .hex4,
    .hex-cont .hex5,
    .hex-cont .hex6,
    .hex-cont .hex7 {
        position: relative !important;
        top: auto !important;
        left: auto !important;
        right: auto !important;
        width: 164px !important;
        height: 148px !important;
        padding: 12px 20px !important;
        margin: 0 !important;
    }
    .hex-cont .hex7 { grid-column: span 2 !important; }
    .hex-cont img.ic-icon { height: 24px !important; }
    .hex-cont .hex .lf-tlb { font-size: 1.15rem !important; line-height: 1.2 !important; margin-top: 6px !important; }
    .hex-cont .hex .ic-para { font-size: 8.5px !important; line-height: 11px !important; margin-top: 4px !important; }

    .ic-list, .ic-list.first, .ic-list.last {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 16px 12px !important;
        width: 100% !important;
        max-width: 360px !important;
        margin: 0 auto 16px !important;
        padding: 0 !important;
        position: static !important;
    }
    .ic-list li, .ic-list.first li, .ic-list.last li {
        position: static !important;
        float: none !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        height: auto !important;
        margin: 0 !important;
        padding: 14px 6px !important;
        display: flex !important;
        justify-content: center !important;
        text-align: center !important;
        border-bottom: 1px solid rgba(154, 123, 50, 0.22) !important;
    }
    .ic-list.first li:last-child {
        grid-column: span 2 !important;
        max-width: 200px !important;
        justify-self: center !important;
    }
    .ic-list .ic-div {
        position: static !important;
        width: 100% !important;
        min-width: 0 !important;
        margin: 0 auto !important;
        padding: 0 !important;
        text-align: center !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        border: none !important;
    }
    .ic-list .ic-div img.ic-icon { margin: 0 auto !important; height: 36px !important; }
    .ic-list .tltb { font-size: 1.75rem !important; line-height: 1.15 !important; margin-top: 10px !important; }
    .ic-list .ic-para { font-size: 10px !important; line-height: 1.35 !important; white-space: normal !important; }
}
</style>
@endsection

@section('content')
{!! $pageContent !!}
@endsection

@section('scripts')
{!! $pageScripts ?? '' !!}
@endsection
