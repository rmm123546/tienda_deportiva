<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 🔹 Trigger: Insertar movimiento después de una venta
        DB::unprepared('
        CREATE TRIGGER tr_insert_movimientos_after_venta
        AFTER INSERT ON ventas
        FOR EACH ROW
        BEGIN
            INSERT INTO movimientos (
                fk_id_producto,
                tipo_movimientos,
                cantidad,
                dinero_venta,
                descripcion,
                created_at,
                updated_at
            )
            SELECT
                d.fk_id_producto,
                "Salida",
                d.cantidad,
                d.subtotal,
                "Movimiento realizado por venta",
                NOW(),
                NOW()
            FROM detalle_venta d
            WHERE d.estado = "pagado";
        END
        ');

        // 🔹 Trigger: Actualizar stock después de actualizar detalle_venta
        DB::unprepared('
        CREATE TRIGGER actualizar_stock
        AFTER UPDATE ON detalle_venta
        FOR EACH ROW
        BEGIN
            IF NEW.estado = "pagado" THEN
                UPDATE productos
                SET stock = stock - NEW.cantidad
                WHERE id = NEW.fk_id_producto;
            END IF;
        END
        ');

        // 🔹 Trigger: Movimiento después de agregar producto
        DB::unprepared('
        CREATE TRIGGER insert_movimiento_despues_de_agregar_producto
        AFTER INSERT ON productos
        FOR EACH ROW
        BEGIN
            INSERT INTO movimientos (
                fk_id_producto,
                tipo_movimientos,
                cantidad,
                dinero_venta,
                descripcion,
                created_at,
                updated_at
            )
            VALUES (
                NEW.id,
                "Entrada",
                NEW.stock,
                0,
                "Movimiento realizado por ingreso de producto al inventario",
                NOW(),
                NOW()
            );
        END
        ');

        // 🔹 Trigger: Movimiento después de actualizar producto (por ejemplo, reabastecimiento)
        DB::unprepared('
        CREATE TRIGGER insert_movimiento_despues_de_actualizar_producto
        AFTER UPDATE ON productos
        FOR EACH ROW
        BEGIN
            IF NEW.stock > OLD.stock THEN
                INSERT INTO movimientos (
                    fk_id_producto,
                    tipo_movimientos,
                    cantidad,
                    dinero_venta,
                    descripcion,
                    created_at,
                    updated_at
                )
                VALUES (
                    NEW.id,
                    "Entrada",
                    NEW.stock - OLD.stock,
                    0,
                    "Movimiento realizado por actualización de inventario",
                    NOW(),
                    NOW()
                );
            END IF;
        END
        ');
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS tr_insert_movimientos_after_venta');
        DB::unprepared('DROP TRIGGER IF EXISTS actualizar_stock');
        DB::unprepared('DROP TRIGGER IF EXISTS insert_movimiento_despues_de_agregar_producto');
        DB::unprepared('DROP TRIGGER IF EXISTS insert_movimiento_despues_de_actualizar_producto');
    }
};
