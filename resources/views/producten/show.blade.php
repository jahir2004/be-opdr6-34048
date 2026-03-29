<x-app-layout>
    <x-slot name="header">
        <h1 class="display-4 text-center mb-4">Product Details</h1>
    </x-slot>

    <div class="container py-4">

        <a href="{{ route('producten.index', ['startdatum' => $startdatum, 'einddatum' => $einddatum]) }}" class="btn btn-link text-decoration-none mb-3 ps-0">
            ← Terug naar Overzicht
        </a>

        @if ($product)
            <div class="card shadow-sm mb-4">
                <div class="card-body bg-light">
                    <h5 class="mb-0 fw-semibold">
                        Product: <span class="text-primary">{{ $product->Naam }}</span>
                    </h5>
                </div>
            </div>

            {{-- Error Messages --}}
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary bg-opacity-10 text-primary fw-semibold text-uppercase small">
                    Productinformatie
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex gap-3">
                        <span class="text-muted" style="width:180px">Productnaam</span>
                        <span>{{ $product->Naam ?? 'N/A' }}</span>
                    </li>
                    <li class="list-group-item d-flex gap-3">
                        <span class="text-muted" style="width:180px">Barcode</span>
                        <span>{{ $product->Barcode ?? 'N/A' }}</span>
                    </li>
                    <li class="list-group-item d-flex gap-3">
                        <span class="text-muted" style="width:180px">Einddatum Levering</span>
                        <span>{{ $product->EinddatumLevering ?? 'N/A' }}</span>
                    </li>
                </ul>
            </div>

            {{-- Delete Button --}}
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('producten.destroy', $product->Id) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="startdatum" value="{{ $startdatum }}">
                        <input type="hidden" name="einddatum" value="{{ $einddatum }}">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Weet je zeker dat je dit product wilt verwijderen?')">
                            Verwijder Product
                        </button>
                    </form>
                </div>
            </div>

        @else
            <div class="card shadow-sm">
                <div class="card-body text-center text-muted">
                    Product niet gevonden.
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
