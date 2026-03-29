<?php

namespace App\Http\Controllers;

use App\Models\producten;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class ProductenController extends Controller
{
    /**
     * Scenario 01 & 02: Overzicht producten uit het assortiment.
     * Toont alle producten met EinddatumLevering, gesorteerd aflopend.
     * Bij datum-filter worden alleen producten in die periode getoond.
     * Paginering: max 4 records per pagina.
     */
    public function index(Request $request): View
    {
        $startdatum = $request->input('startdatum');
        $einddatum  = $request->input('einddatum');

        if ($startdatum && $einddatum) {
            $productenData = producten::getProductenUitAssortimentByPeriod($startdatum, $einddatum);
        } else {
            $productenData = producten::getProductenUitAssortiment();
        }

        $productenCollection = collect($productenData);

        $perPage     = 4;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $productenCollection->slice(($currentPage - 1) * $perPage, $perPage);

        $producten = new LengthAwarePaginator(
            $currentItems->values(),
            $productenCollection->count(),
            $perPage,
            $currentPage,
            [
                'path'     => $request->url(),
                'pageName' => 'page',
                'query'    => $request->query(),
            ]
        );

        return view('producten.index', [
            'producten'  => $producten,
            'startdatum' => $startdatum,
            'einddatum'  => $einddatum,
        ]);
    }

    /**
     * Scenario 02 & 03: Product-detailpagina met verwijderknop (Wireframe-03 / Wireframe-05).
     */
    public function show(int $id, Request $request): View
    {
        $product = producten::getProductById($id);

        abort_if(!$product, 404);

        return view('producten.show', [
            'product'    => $product,
            'startdatum' => $request->input('startdatum'),
            'einddatum'  => $request->input('einddatum'),
        ]);
    }

    /**
     * Scenario 02: Verwijder product – succesvol als vandaag >= EinddatumLevering.
     * Scenario 03: Verwijder product – geeft foutmelding als vandaag < EinddatumLevering.
     */
    public function destroy(int $id, Request $request): RedirectResponse
    {
        $product = producten::getProductById($id);

        abort_if(!$product, 404);

        if ($product->EinddatumLevering
            && Carbon::today()->lt(Carbon::parse($product->EinddatumLevering))
        ) {
            return redirect()
                ->route('producten.show', [
                    'id'         => $id,
                    'startdatum' => $request->input('startdatum'),
                    'einddatum'  => $request->input('einddatum'),
                ])
                ->with('error', 'Product kan niet worden verwijdert, datum van vandaag ligt voor einddatum levering');
        }

        producten::deleteProduct($id);

        return redirect()
            ->route('producten.index')
            ->with('success', 'Product is succesvol verwijdert');
    }
}
