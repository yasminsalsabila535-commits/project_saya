@props([
    'question' => '',
])

@php
    $cardUid = 'wsp_captcha_' . \Illuminate\Support\Str::random(6);
    $challengeCode = 'WSP-' . strtoupper(bin2hex(random_bytes(2)));
@endphp

<div id="{{ $cardUid }}" class="wsp-captcha-card rounded-3 border p-3 mb-3" data-refresh-url="{{ route('captcha.refresh') }}">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                Anti-Bot Guard
            </span>
            <small class="text-muted font-monospace" data-challenge-id>{{ $challengeCode }}</small>
        </div>
        <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis" data-captcha-status>
            Menunggu Jawaban
        </span>
    </div>

    <div class="d-flex align-items-center justify-content-between gap-2 bg-body-tertiary rounded-3 border px-3 py-2 mb-2">
        <div>
            <div class="small text-muted">Tantangan Verifikasi</div>
            <div class="fw-bold fs-5 font-monospace tracking-wide text-dark" data-captcha-question>
                {{ $question }}
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" data-captcha-refresh title="Ganti soal CAPTCHA">
            <span data-refresh-icon>&#8635;</span>
            <span>Ganti Soal</span>
        </button>
    </div>

    <div class="input-group">
        <span class="input-group-text bg-white text-muted small fw-semibold">Hasil</span>
        <input
            type="number"
            name="captcha"
            data-captcha-input
            class="form-control @error('captcha') is-invalid @enderror"
            placeholder="Ketik hasil perhitungan"
            autocomplete="off"
            required
        >
    </div>

    @error('captcha')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>

@once
<style>
    .wsp-captcha-card {
        background: linear-gradient(145deg, #f8fafc 0%, #eef4ff 100%);
        border-color: #cbd5e1 !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .wsp-captcha-card:focus-within {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.12);
    }
    .wsp-captcha-card .is-spinning {
        display: inline-block;
        animation: wspSpin 0.6s linear infinite;
    }
    @keyframes wspSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.wsp-captcha-card').forEach(function (card) {
        const refreshBtn = card.querySelector('[data-captcha-refresh]');
        const refreshIcon = card.querySelector('[data-refresh-icon]');
        const questionEl = card.querySelector('[data-captcha-question]');
        const challengeEl = card.querySelector('[data-challenge-id]');
        const statusEl = card.querySelector('[data-captcha-status]');
        const inputEl = card.querySelector('[data-captcha-input]');
        const refreshUrl = card.getAttribute('data-refresh-url');

        function syncStatus() {
            if (!statusEl || !inputEl) return;
            if (inputEl.value.trim() !== '') {
                statusEl.className = 'badge rounded-pill bg-success-subtle text-success border border-success-subtle';
                statusEl.textContent = 'Siap Diverifikasi';
            } else {
                statusEl.className = 'badge rounded-pill bg-secondary-subtle text-secondary-emphasis';
                statusEl.textContent = 'Menunggu Jawaban';
            }
        }

        if (inputEl) {
            inputEl.addEventListener('input', syncStatus);
            syncStatus();
        }

        if (refreshBtn && refreshUrl) {
            refreshBtn.addEventListener('click', async function () {
                refreshBtn.disabled = true;
                if (refreshIcon) refreshIcon.classList.add('is-spinning');

                try {
                    const res = await fetch(refreshUrl, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    if (!res.ok) throw new Error('Gagal memuat soal');
                    const data = await res.json();

                    if (data.question && questionEl) {
                        questionEl.textContent = data.question;
                    }
                    if (data.challenge_id && challengeEl) {
                        challengeEl.textContent = data.challenge_id;
                    }
                    if (inputEl) {
                        inputEl.value = '';
                        inputEl.focus();
                    }
                    syncStatus();
                } catch (err) {
                    if (statusEl) {
                        statusEl.className = 'badge rounded-pill bg-warning-subtle text-warning-emphasis';
                        statusEl.textContent = 'Gagal Ganti Soal';
                    }
                } finally {
                    refreshBtn.disabled = false;
                    if (refreshIcon) refreshIcon.classList.remove('is-spinning');
                }
            });
        }
    });
});
</script>
@endonce