@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'form-control', 'style' => 'background:#0c120f;border:1px solid #29372f;color:#f4f7f4']) }}>
