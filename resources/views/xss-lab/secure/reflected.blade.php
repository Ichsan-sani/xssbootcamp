@extends('layouts.app')

@section('title', 'Reflected XSS - Secure')

@push('styles')
<style>
    .card { box-shadow: none !important; }
    .accent-card { border: none; border-left: 3px solid; border-radius: 0.5rem; }
    .accent-success { border-left-color: #198754; }
    .accent-dark { border-left-color: #343a40; }
    .accent-info { border-left-color: #0dcaf0; }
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
    .compare-col {
        background: #fff; border: 1px solid #e9ecef;
        border-radius: 0.5rem; padding: 1rem;
    }
    .section-title {
        font-size: 0.75rem; font-weight: 600; text-transform: uppercase;
        letter-spacing: 0.08em; color: #6c757d; margin-bottom: 0.75rem;
    }
    .practice-item {
        padding: 0.4rem 0;
        border-bottom: 1px solid #f1f3f5;
        font-size: 0.85rem;
    }
    .practice-item:last-child { border-bottom: none; }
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
             style="width: 42px; height: 42px; background: #1987541a; flex-shrink: 0;">
            <i class="bi bi-shield-check text-success"></i>
        </div>
        <div>
            <h4 class="mb-0 fw-semibold">Reflected XSS <span class="label-badge bg-success text-white">Secure</span></h4>
            <p class="text-muted small mb-0 mt-1">
                Halaman ini menggunakan Blade auto-escape untuk mencegah XSS.
            </p>
        </div>
    </div>

    <div class="row g-4">
        {{-- Main Content --}}
        <div class="col-lg-8">

            {{-- Search Card --}}
            <div class="card accent-card accent-success">
                <div class="card-body p-4">
                    <p class="section-title"><i class="bi bi-search"></i> Pencarian Tiket (SECURE)</p>

                    <form action="{{ route('xss-lab.reflected.secure') }}" method="GET" class="mb-3">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control border-end-0" 
                                   placeholder="Cari tiket..."
                                   value="{{ $searchQuery }}"
                                   style="border-color: #dee2e6;">
                            <button type="submit" class="btn btn-outline-success border-start-0"
                                    style="border-color: #dee2e6;">
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </form>

                    @if($searchQuery)
                        <div class="p-3 rounded-3" style="background: #f8f9fa; border: 1px dashed #dee2e6;">
                            <small class="text-muted d-block mb-1">Hasil pencarian untuk:</small>
                            <span class="fw-medium">{{ $searchQuery }}</span>
                        </div>
                    @endif

                    <p class="text-muted small mb-0 mt-3">
                        <i class="bi bi-info-circle"></i> Tidak ada hasil ditemukan — ini hanya demo
                    </p>
                </div>
            </div>

            {{-- Secure Code Block --}}
            <div class="card accent-card accent-dark mt-4">
                <div class="card-body p-4">
                    <p class="section-title"><i class="bi bi-code-slash"></i> Kode Secure</p>
                    <pre class="code-block"><code>&lt;div class="alert"&gt;
    Hasil pencarian untuk: @{{ $searchQuery }}
&lt;/div&gt;

Blade otomatis memanggil htmlspecialchars()
Jika user memasukkan: &lt;script&gt;alert('XSS')&lt;/script&gt;
Output: &amp;lt;script&amp;gt;alert('XSS')&amp;lt;/script&amp;gt;
Browser menampilkan sebagai TEKS, tidak dieksekusi!</code></pre>
                </div>
            </div>

            {{-- Comparison --}}
            <div class="card accent-card accent-info mt-4">
                <div class="card-body p-4">
                    <p class="section-title"><i class="bi bi-arrow-left-right"></i> Perbandingan</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="compare-col" style="border-left: 3px solid #dc3545;">
                                <h6 class="text-danger small fw-semibold mb-2">Vulnerable</h6>
                                <pre class="code-block mb-2" style="font-size: 0.78rem;"><code>@{!! $searchQuery !!}</code></pre>
                                <p class="small text-muted mb-0">
                                    User input langsung di-render tanpa escape
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="compare-col" style="border-left: 3px solid #198754;">
                                <h6 class="text-success small fw-semibold mb-2">Secure</h6>
                                <pre class="code-block mb-2" style="font-size: 0.78rem;"><code>@{{ $searchQuery }}</code></pre>
                                <p class="small text-muted mb-0">
                                    Blade auto-escape mencegah eksekusi script
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">

            {{-- Testing Guide --}}
            <div class="card accent-card accent-success">
                <div class="card-body p-4">
                    <p class="section-title"><i class="bi bi-lightbulb"></i> Cara Testing</p>
                    <p class="small text-muted">Coba masukkan payload yang sama:</p>

                    <div class="p-2 rounded-3 mb-3" style="background: #f8f9fa; border: 1px solid #e9ecef;">
                        <code class="text-dark" style="font-size: 0.82rem;">&lt;script&gt;alert('XSS')&lt;/script&gt;</code>
                    </div>

                    <hr class="my-3">
                    <p class="small text-success mb-0">
                        <i class="bi bi-check-circle"></i>
                        Script akan ditampilkan sebagai <strong>TEKS</strong>, 
                        bukan dieksekusi!
                    </p>
                </div>
            </div>

            {{-- Link ke versi vulnerable --}}
            <div class="card accent-card accent-muted mt-3">
                <div class="card-body p-3 text-center">
                    <p class="small text-muted mb-2">Bandingkan dengan versi vulnerable:</p>
                    <a href="{{ route('xss-lab.reflected.vulnerable') }}" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-unlock"></i> Versi Vulnerable
                    </a>
                </div>
            </div>

            {{-- Best Practices --}}
            <div class="card accent-card accent-muted mt-3">
                <div class="card-body p-4">
                    <p class="section-title"><i class="bi bi-bookmark"></i> Best Practices</p>
                    <div class="practice-item">
                        <i class="bi bi-check2 text-success"></i> Selalu gunakan <code>@{{ }}</code> untuk output
                    </div>
                    <div class="practice-item">
                        <i class="bi bi-x text-danger"></i> Hindari <code>@{!! !!}</code> untuk user input
                    </div>
                    <div class="practice-item">
                        <i class="bi bi-check2 text-success"></i> Validasi input di server
                    </div>
                    <div class="practice-item">
                        <i class="bi bi-check2 text-success"></i> Gunakan Content Security Policy
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
