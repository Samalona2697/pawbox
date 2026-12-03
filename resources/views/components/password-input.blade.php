@props(['name' => 'password', 'autocomplete' => 'current-password', 'invalid' => false])
{{-- Input password dengan tombol tampilkan/sembunyikan --}}
<div class="password-field">
    <input {{ $attributes->merge(['class' => 'input']) }} type="password" name="{{ $name }}" autocomplete="{{ $autocomplete }}"
           @if ($invalid) aria-invalid="true" @endif data-password>
    <button type="button" class="password-toggle" aria-label="Tampilkan password" aria-pressed="false" data-password-toggle>
        <x-icon name="eye" class="icon-show" />
        <x-icon name="eye-off" class="icon-hide" />
    </button>
</div>
