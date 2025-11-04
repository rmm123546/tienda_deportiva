<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Productos;
use App\Models\Detalle_Venta;

use Illuminate\Support\Facades\Auth;

class Detalle_Venta_Controller extends Controller
{
    public function carrito(){
        $cliente = Auth::user()->clientes;
        $carrito = Detalle_Venta::where('fk_id_cliente',$cliente->id)
        ->where('estado',"pendiente")
        ->get();
        return view('carrito_productos',['carritos'=>$carrito]);
    }
    public function agregar_productos(Request $request,$id_Producto){
        $producto = Productos::find($id_Producto);
        $usuario = Auth::user()->clientes;
        $validated = $request->validate([
        'cantidad'=>'required|numeric']);
        $subtotal = $producto->precio * $validated['cantidad'];
        $detalle = $usuario->detalle_venta()->create([
            'fk_id_producto' => $id_Producto,
            'cantidad' => $request->cantidad,
            'subtotal' => $subtotal
        ]);
        return redirect()->route('carrito');
    }
    public function delete($id){
        $detalle = Detalle_Venta::findOrFail($id);
        $detalle->delete();
        return redirect()->route('dashboard_cliente');
    }

}
