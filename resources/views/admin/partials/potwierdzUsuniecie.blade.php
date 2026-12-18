{{-- Ekran potwierdzenia usunięcia. Parametry: $co (np. „ten wpis”), $skutek (opcjonalny opis), $powrot (URL „Anuluj”). --}}
<div class="card a-potwierdzenie">
    <div class="card-body p-5">
        <div class="a-stat-ikona a-ton-red"><i class="fa-solid fa-trash"></i></div>
        <h1>Usunąć {{ $co }}?</h1>
        <p>{{ $skutek ?? 'Tej operacji nie da się cofnąć.' }}</p>
        <form method="POST" class="a-przyciski">
            @csrf
            <a href="{{ $powrot ?? url()->previous() }}" class="btn btn-light">Anuluj</a>
            <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash"></i> Tak, usuń</button>
        </form>
    </div>
</div>
