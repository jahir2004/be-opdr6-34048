<x-app-layout>
    <x-slot name="header">
        <h1 class="display-4 text-center mb-4">Overzicht Producten uit het Assortiment</h1>
    </x-slot>

    <div class="container py-4">

        {{-- Filter form --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="GET" action="{{ route('producten.index') }}" class="row align-items-end g-3">
                    <div class="col-auto">
                        <label for="startdatum" class="form-label fw-medium">Startdatum:</label>
                        <input type="date" name="startdatum" id="startdatum" class="form-control" value="{{ $startdatum }}">
                    </div>
                    <div class="col-auto">
                        <label for="einddatum" class="form-label fw-medium">Einddatum:</label>
                        <input type="date" name="einddatum" id="einddatum" class="form-control" value="{{ $einddatum }}">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Maak selectie</button>
                    </div>
                </form>

                @if ($startdatum && $einddatum)
                    <p class="mt-2 mb-0 text-muted small">
                        Producten uit het assortiment van <strong class="text-primary">{{ $startdatum }}</strong> t/m <strong class="text-primary">{{ $einddatum }}</strong>
                    </p>
                @endif
            </div>
        </div>

        {{-- Success/Error Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Products table --}}
        <div class="card shadow-sm">
            @if ($producten->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product naam</th>
                                <th>Barcode</th>
                                <th>Einddatum Levering</th>
                                <th class="text-center">Actie</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($producten as $product)
                                <tr>
                                    <td class="fw-medium">{{ $product->Naam }}</td>
                                    <td>{{ $product->Barcode }}</td>
                                    <td>{{ $product->EinddatumLevering }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('producten.show', ['id' => $product->Id, 'startdatum' => $startdatum, 'einddatum' => $einddatum]) }}"
                                           title="Verwijder {{ $product->Naam }}"
                                           class="btn btn-sm btn-outline-danger">
                                            Verwijderen
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Links --}}
                @if ($producten->hasPages())
                    <div class="card-footer bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                Pagina {{ $producten->currentPage() }} van {{ $producten->lastPage() }}
                                ({{ $producten->total() }} producten, {{ $producten->perPage() }} per pagina)
                            </div>
                            <div>
                                {{ $producten->links() }}
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <div class="card-body text-center text-muted">
                    Geen producten uit het assortiment
                    @if ($startdatum && $einddatum)
                        in de periode <strong>{{ $startdatum }} t/m {{ $einddatum }}</strong>
                    @endif
                    .
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
