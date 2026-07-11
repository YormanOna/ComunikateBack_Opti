<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE INDEX IF NOT EXISTS idx_personas_cedula ON people.personas(cedula)');

        DB::statement('CREATE INDEX IF NOT EXISTS idx_transacciones_ingreso_fecha_pago ON finance.transacciones_ingreso(fecha_pago)');

        DB::statement('CREATE INDEX IF NOT EXISTS idx_cuentas_por_cobrar_estado ON finance.cuentas_por_cobrar(estado)');

        DB::statement('CREATE INDEX IF NOT EXISTS idx_cuentas_por_cobrar_matricula_id ON finance.cuentas_por_cobrar(matricula_id)');

        DB::statement('CREATE INDEX IF NOT EXISTS idx_cuentas_por_cobrar_inscripcion_taller_id ON finance.cuentas_por_cobrar(inscripcion_taller_id)');

        DB::statement('CREATE INDEX IF NOT EXISTS idx_asistencias_estado ON academic.asistencias(estado)');

        DB::statement('CREATE INDEX IF NOT EXISTS idx_asistencias_asistio ON academic.asistencias(asistio)');

        DB::statement('CREATE INDEX IF NOT EXISTS idx_cursos_abiertos_modalidad ON academic.cursos_abiertos(modalidad)');

        DB::statement('CREATE INDEX IF NOT EXISTS idx_cursos_abiertos_ciudad_id ON academic.cursos_abiertos(ciudad_id)');

        DB::statement('CREATE INDEX IF NOT EXISTS idx_solicitudes_inscripcion_persona_id ON academic.solicitudes_inscripcion(persona_id)');

        DB::statement('CREATE INDEX IF NOT EXISTS idx_modulos_curso_abierto_id ON academic.modulos(curso_abierto_id)');

        DB::statement('CREATE INDEX IF NOT EXISTS idx_transacciones_ingreso_estado_verificacion ON finance.transacciones_ingreso(estado_verificacion)');
    }

    public function down(): void
    {
        $indexes = [
            ['idx_personas_cedula', 'people.personas'],
            ['idx_transacciones_ingreso_fecha_pago', 'finance.transacciones_ingreso'],
            ['idx_cuentas_por_cobrar_estado', 'finance.cuentas_por_cobrar'],
            ['idx_cuentas_por_cobrar_matricula_id', 'finance.cuentas_por_cobrar'],
            ['idx_cuentas_por_cobrar_inscripcion_taller_id', 'finance.cuentas_por_cobrar'],
            ['idx_asistencias_estado', 'academic.asistencias'],
            ['idx_asistencias_asistio', 'academic.asistencias'],
            ['idx_cursos_abiertos_modalidad', 'academic.cursos_abiertos'],
            ['idx_cursos_abiertos_ciudad_id', 'academic.cursos_abiertos'],
            ['idx_solicitudes_inscripcion_persona_id', 'academic.solicitudes_inscripcion'],
            ['idx_modulos_curso_abierto_id', 'academic.modulos'],
            ['idx_transacciones_ingreso_estado_verificacion', 'finance.transacciones_ingreso'],
        ];

        foreach ($indexes as [$index, $table]) {
            try {
                DB::statement("DROP INDEX IF EXISTS {$index}");
            } catch (\Exception $e) {
            }
        }
    }
};
