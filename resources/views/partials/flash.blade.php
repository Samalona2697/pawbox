@php($toastError = isset($errors) && ! ($hideErrors ?? false) && $errors->any() ? $errors->first() : null)
@if (session('status') || $toastError)
    <div class="toasts" aria-live="polite">
        @if (session('status'))
            <div class="toast" role="status" data-toast>
                <span class="toast__icon"><x-icon name="check" stroke-width="2.6" /></span>
                <p>{{ session('status') }}</p>
                <button type="button" aria-label="Tutup">&times;</button>
            </div>
        @endif
        @if ($toastError)
            <div class="toast toast--error" role="alert" data-toast>
                <span class="toast__icon"><x-icon name="info" stroke-width="2.2" /></span>
                <p>{{ $toastError }}</p>
                <button type="button" aria-label="Tutup">&times;</button>
            </div>
        @endif
    </div>
@endif
