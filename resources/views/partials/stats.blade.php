{{-- Ringkasan angka dalam satu panel. Variabel: $stats (label => nilai) --}}
<dl class="stats card panel mb-4">
    @foreach ($stats as $label => $value)
        <div class="stats-item">
            <dt>{{ $label }}</dt>
            <dd>{{ $value }}</dd>
        </div>
    @endforeach
</dl>
