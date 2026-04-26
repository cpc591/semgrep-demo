<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    /**
     * VULN NUEVA — introducida en feature/demo-baseline.
     *
     * Demuestra el comportamiento del baseline scan:
     *   - Develop ya tiene 7 vulns. El baseline las ignora.
     *   - Esta SQLi nueva sí debe aparecer en el reporte del PR a develop.
     *
     * Fix: usar DB::table('products')->where('name', 'like', '%' . $term . '%')->get();
     */
    public function query(Request $request)
    {
        $term = $request->input('q');

        return DB::select("SELECT * FROM products WHERE name LIKE '%" . $term . "%'");
    }
}
