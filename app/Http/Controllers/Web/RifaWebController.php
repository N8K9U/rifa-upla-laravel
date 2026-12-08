<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Participante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RifaWebController extends Controller
{
    public function panel()
    {
        return view('rifa.panel');
    }

    public function rifa(Request $request)
    {
        $reservados = $request->session()->get('numeros_reservados', []);
        return view('rifa.reservar', compact('reservados'));
    }

    public function reservarNumero(Request $request)
    {
        $request->validate([
            'numero' => 'required|integer|min:1|max:100',
        ]);

        $numero = (int) $request->input('numero');
        $reservados = $request->session()->get('numeros_reservados', []);

        if (in_array($numero, $reservados)) {
            return back()->withErrors(['error' => "El número $numero ya está reservado."]);
        }

        $reservados[] = $numero;
        sort($reservados);
        $request->session()->put('numeros_reservados', $reservados);

        return back()->with('exito', "Número $numero reservado exitosamente.");
    }

    public function liberarNumeros(Request $request)
    {
        $request->session()->forget('numeros_reservados');
        return back()->with('exito', 'Todas las reservas han sido liberadas.');
    }

    public function buscar(Request $request)
    {
        $termino = $request->query('q', '');
        $resultados = [];

        if ($termino !== '') {
            $resultados = Participante::where('nombre', 'LIKE', "%{$termino}%")
                ->orWhere('apellido', 'LIKE', "%{$termino}%")
                ->orWhere('ciudad', 'LIKE', "%{$termino}%")
                ->orWhere('categoria', 'LIKE', "%{$termino}%")
                ->get();
        }

        return view('rifa.buscar', compact('resultados', 'termino'));
    }

    public function showSubir()
    {
        return view('rifa.subir');
    }

    public function subirComprobante(Request $request)
    {
        $request->validate([
            'comprobante' => 'required|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);

        $archivo = $request->file('comprobante');
        $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();
        Storage::disk('public')->putFileAs('comprobantes', $archivo, $nombreArchivo);

        return redirect()->route('archivos')->with('exito', 'Comprobante subido correctamente.');
    }

    public function archivos()
    {
        $archivos = Storage::disk('public')->files('comprobantes');
        return view('rifa.archivos', compact('archivos'));
    }
}