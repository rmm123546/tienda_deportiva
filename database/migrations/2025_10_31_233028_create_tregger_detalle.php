<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
     DB::unprepared('
        CREATE TRIGGER update_detalle
        AFTER INSERT ON VENTAS
        FOR EACH ROW
        BEGIN
            UPDATE detalle_venta
            SET estado = "pagado"
            WHERE id = NEW.fk_detalle_venta;
            END
        ');
        DB::unprepared(
            'INSERT INTO tipo_producto(categoria)VALUES
            ("Fútbol"),
            ("Baloncesto"),
            ("Tenis"),
            ("Ciclismo"),
            ("Natación"),
            ("Gimnasio");
            '
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
DB::unprepared('DROP TRIGGER IF EXISTS update_detalle');    }
};
