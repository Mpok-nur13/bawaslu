@extends('layouts.base')

@section('title', $page->meta_title ?? $page->title)

@section('extra-head')
@if($page->meta_description)
<meta name="description" content="{{ $page->meta_description }}">
@endif
<style>
    .prose {
        color: #374151;
        line-height: 1.75;
    }
    .prose h1, .prose h2, .prose h3, .prose h4 {
        color: #111827;
        font-weight: 700;
        margin-top: 1.5em;
        margin-bottom: 0.75em;
    }
    .prose h1 { font-size: 2.25em; }
    .prose h2 { font-size: 1.875em; }
    .prose h3 { font-size: 1.5em; }
    .prose h4 { font-size: 1.25em; }
    .prose p { margin-bottom: 1.25em; }
    .prose ul, .prose ol {
        margin-top: 1.25em;
        margin-bottom: 1.25em;
        padding-left: 1.625em;
    }
    .prose li { margin-top: 0.5em; margin-bottom: 0.5em; }
    .prose strong { font-weight: 600; color: #111827; }
    .prose a { color: #dc2626; text-decoration: underline; }
    .prose a:hover { color: #b91c1c; }
    .prose img { border-radius: 0.5rem; margin-top: 2em; margin-bottom: 2em; }
    .prose table { width: 100%; margin-top: 2em; margin-bottom: 2em; }
    .prose table th { background-color: #f3f4f6; padding: 0.75rem; text-align: left; font-weight: 600; }
    .prose table td { padding: 0.75rem; border-top: 1px solid #e5e7eb; }
</style>
@endsection

@section('content')
<div style="padding-top: 64px;">
    <div class="bg-gradient-to-r from-red-600 to-red-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-4">{{ $page->title }}</h1>
            @if($page->excerpt)
            <p class="text-xl text-red-100">{{ $page->excerpt }}</p>
            @endif
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="prose prose-lg max-w-none">
                {!! $page->content !!}
            </div>
        </div>
    </div>
</div>
@endsection
