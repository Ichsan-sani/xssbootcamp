{{-- ============================================ --}}
{{-- XSS LAB: Reflected XSS - VULNERABLE --}}
{{-- ⚠️ JANGAN GUNAKAN DI PRODUCTION! --}}
{{-- ============================================ --}}

@extends('layouts.app')

@section('title', 'Reflected XSS - Vulnerable')

@push('styles')
<style>
    .card { box-shadow: none !important; }
    .accent-card { border: none; border-left: 3px solid; border-radius: 0.5rem; }
    .accent-danger { border-left-color: #dc3545; }
    .accent-dark { border-left-color: #343a40; }
    .accent-warning { border-left-color: #ffc107; }
    .accent-muted { border-left-color: #dee2e6; }
    .label-badge {
        display: inline-flex; align-items: center; gap: 0.35rem;
        font-size: 0.7rem; font-weight: 600; text-transform: uppercase;
        letter-spacing: 0.05em; padding: 0.3rem 0.65rem;
        border-radius: 50rem;
    }
    .code-block {
        background: #f8f9fa; border: 1px solid #e9ecef;
        border-radius: 0.5rem; padding: 1rem 1.25rem;
        font-size: 0.82rem; margin: 0;
    }
    .payload-item {
        background: #fff; border: 1px solid #e9ecef;
        border-radius: 0.4rem; padding: 0.5rem 0.75rem;
        font-size: 0.82rem; margin-bottom: 0.5rem;
        transition: border-color 0.15s;
    }
    .payload-item:hover { border-color: #dc3545; }
    .section-title {
        font-size: 0.75rem; font-weight: 600; text-transform: uppercase;
        letter-spacing: 0.08em; color: #6c757d; margin-bottom: 0.75rem;
    }
</style>
@endpush

@section('content')
<div class="container" style="max-width: 960px;">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small mb-0" style="background: none; padding: 0;">
            <li class="breadcrumb-item"><a href="{{ route('xss-lab.index') }}" class="text-decoration-none text-muted">XSS Lab</a></li>
            <li class="breadcrumb-item active text-dark">Reflected XSS</li>
        </ol>
    </nav>

    {{-- Page Header --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="rounded-circle d-flex align-items-center justify-content-center"
             style="width: 42px; height: 42px; background: #dc35451a; flex-shrink: 0;">
            <i class="bi bi-unlock text-danger"></i>
        </div>
        <div>
            <h4 class="mb-0 fw-semibold">Reflected XSS <span class="label-badge bg-danger text-white">Vulnerable</span></h4>
            <p class="text-muted small mb-0 mt-1">
                Halaman ini SENGAJA dibuat vulnerable untuk demonstrasi. 
                Jangan gunakan pola ini di production!
            </p>
        </div>
    </div>

    <div class="row g-4">
        {{-- Main Content --}}
        <div class="col-lg-8">

            {{-- Search Card --}}
            <div class="card accent-card accent-danger">
                <div class="card-body p-4">
                    <p class="section-title"><i class="bi bi-search"></i> Pencarian Tiket (VULNERABLE)</p>

                    <form action="{{ route('xss-lab.reflected.vulnerable') }}" method="GET" class="mb-3">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control border-end-0" 
                                   placeholder="Cari tiket..."
                                   value="{{ $searchQuery }}"
                                   style="border-color: #dee2e6;">
                            <button type="submit" class="btn btn-outline-danger border-start-0"
                                    style="border-color: #dee2e6;">
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </form>

                    {{-- ============================================ --}}
                    {{-- VULNERABLE CODE! --}}
                    {{-- Menggunakan {!! !!} dengan user input --}}
                    {{-- ============================================ --}}
                    @if($searchQuery)
                        <div class="p-3 rounded-3" style="background: #f8f9fa; border: 1px dashed #dee2e6;">
                            <small class="text-muted d-block mb-1">Hasil pencarian untuk:</small>
                            {{-- ❌ VULNERABLE! User input langsung di-render tanpa escape --}}
                            <span class="fw-medium">{!! $searchQuery !!}</span>
                        </div>
                    @endif

                    <p class="text-muted small mb-0 mt-3">
                        <i class="bi bi-info-circle"></i> Tidak ada hasil ditemukan — ini hanya demo
                    </p>
                </div>
            </div>

            {{-- Code Block --}}
            <div class="card accent-card accent-dark mt-4">
                <div class="card-body p-4">
                    <p class="section-title"><i class="bi bi-code-slash"></i> Kode Vulnerable</p>
                    <pre class="code-block"><code>{{-- ❌ VULNERABLE CODE --}}
&lt;div class="alert"&gt;
    Hasil pencarian untuk: {!! $searchQuery !!}
&lt;/div&gt;

{{-- $searchQuery langsung dari user tanpa escaping! --}}
{{-- Jika user memasukkan: &lt;script&gt;alert('XSS')&lt;/script&gt; --}}
{{-- Script akan DIEKSEKUSI! --}}</code></pre>
                </div>
            </div>

        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">

            {{-- Testing Guide --}}
            <div class="card accent-card accent-warning">
                <div class="card-body p-4">
                    <p class="section-title"><i class="bi bi-lightbulb"></i> Cara Testing</p>
                    <p class="small text-muted">Coba masukkan payload berikut di form pencarian:</p>

                    <div class="payload-item">
                        <small class="text-muted d-block" style="font-size: 0.7rem;">Basic</small>
                        <code class="text-danger">&lt;script&gt;alert('XSS')&lt;/script&gt;</code>
                    </div>

                    <div class="payload-item">
                        <small class="text-muted d-block" style="font-size: 0.7rem;">Image onerror</small>
                        <code class="text-danger">&lt;img src=x onerror=alert('XSS')&gt;</code>
                    </div>

                    <div class="payload-item mb-0">
                        <small class="text-muted d-block" style="font-size: 0.7rem;">SVG</small>
                        <code class="text-danger">&lt;svg onload=alert('XSS')&gt;</code>
                    </div>

                    <hr class="my-3">
                    <p class="small text-muted mb-0">
                        <i class="bi bi-exclamation-circle text-warning"></i>
                        Jika muncul alert popup, berarti XSS berhasil!
                    </p>
                </div>
            </div>

            {{-- Link ke versi aman --}}
            <div class="card accent-card accent-muted mt-3">
                <div class="card-body p-3 text-center">
                    <p class="small text-muted mb-2">Lihat versi yang sudah diperbaiki:</p>
                    <a href="{{ route('xss-lab.reflected.secure') }}" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-shield-check"></i> Versi Secure
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
