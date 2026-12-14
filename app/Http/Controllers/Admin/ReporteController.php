<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function ventas()
    {
        try {
            $ventas = Venta::with(['producto', 'cliente', 'user'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            if ($ventas->isEmpty()) {
                session()->flash('info', 'No hay ventas registradas para generar el reporte.');
            }
            
            return view('admin.reportes.ventas', compact('ventas'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al generar el reporte.');
        }
    }

    public function ventasPdf(Request $request)
    {
        try {
            $ventas = Venta::with(['producto', 'cliente', 'user'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            if ($ventas->isEmpty()) {
                return redirect()->route('reportes.ventas')
                    ->with('error', 'No hay ventas para generar el PDF.');
            }
            
            $total = $ventas->sum('ve_precio_venta');
            
            $pdf = Pdf::loadView('admin.reportes.ventas-pdf', compact('ventas', 'total'));
            return $pdf->download('reporte_ventas_' . date('Ymd') . '.pdf');
        } catch (\Exception $e) {
            return redirect()->route('reportes.ventas')
                ->with('error', 'Error al generar el PDF.');
        }
    }
}