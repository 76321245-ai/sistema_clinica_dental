<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\{Paciente, Odontologo, Cita, Tratamiento, Pago, HistorialClinico, Diagnostico, User};

class DeploymentDemoSeeder extends Seeder
{
    protected function passwords(): array
    {
        return json_decode(file_get_contents('/run/secrets/demo_credentials'), true, 512, JSON_THROW_ON_ERROR);
    }

    public function run(): void
    {
        $passwords = $this->passwords();
        DB::transaction(function () use ($passwords) {
            foreach ([1,2] as $i) {
                Odontologo::firstOrCreate(['idodontologo'=>sprintf('O%03d',$i)], [
                    'nomodontologo'=>'Profesional Demo '.$i,'especialidad'=>$i===1?'Odontología general':'Ortodoncia',
                    'telefono'=>'90000001'.$i,'tarifa'=>120.50,
                ]);
            }
            foreach (range(1,6) as $i) {
                Paciente::firstOrCreate(['idpaciente'=>9000+$i],[
                    'nompaciente'=>'Paciente Demostración '.$i,'direccion'=>'Dirección ficticia '.$i,
                    'telefono'=>'90000000'.$i,'dni'=>77001000+$i,
                    'correo'=>'demo'.$i.'@example.invalid','fecha_registro'=>today()->subDays(10)->toDateString(),
                ]);
                Cita::firstOrCreate(['idcita'=>sprintf('C%03d',$i)],[
                    'idpaciente'=>9000+$i,'idodontologo'=>$i%2?'O001':'O002',
                    'fecha'=>today()->addDays($i-3)->toDateString(),'hora'=>sprintf('%02d:00:00',8+$i),
                    'motivo'=>'Consulta de demostración. Datos ficticios.',
                    'estado'=>$i<3?'atendido':($i===6?'cancelada':'pendiente'),
                ]);
            }
            foreach ([1,2] as $i) {
                Tratamiento::firstOrCreate(['idtratamiento'=>sprintf('T%03d',$i)],[
                    'idcita'=>sprintf('C%03d',$i),'tipo_tratamiento'=>'Limpieza dental',
                    'descripcion'=>'Tratamiento ficticio para la exposición','costo'=>300.50,
                    'observaciones'=>'Solo demostración.',
                ]);
                Pago::firstOrCreate(['idpago'=>sprintf('P%03d',$i)],[
                    'idtratamiento'=>sprintf('T%03d',$i),'cuota'=>1,'fecha'=>today()->subDay()->toDateString(),
                    'importe'=>150.50,'metodo_pago'=>'Efectivo',
                ]);
                $historial=HistorialClinico::firstOrCreate(['idpaciente'=>9000+$i],[
                    'idodontologo'=>$i%2?'O001':'O002','fecha_registro'=>today()->subDays(3)->toDateString(),
                    'antecedentes'=>'Registro ficticio. Sin datos médicos reales.',
                    'alergias'=>'Ejemplo para demostración','observaciones'=>'No corresponde a una persona real.',
                ]);
                Diagnostico::firstOrCreate(['idcita'=>sprintf('C%03d',$i)],[
                    'idhistorial'=>$historial->id,'idpaciente'=>9000+$i,'idodontologo'=>$i%2?'O001':'O002',
                    'fecha'=>today()->subDay()->toDateString(),'pieza_dental'=>'16',
                    'descripcion'=>'Diagnóstico ficticio para la exposición','observaciones'=>'Solo demostración.',
                ]);
            }
            foreach (['administrador','odontologo','paciente'] as $role) {
                User::firstOrCreate(['email'=>($role==='administrador'?'admin':$role).'@clinica.test'],[
                    'name'=>ucfirst($role).' Demostración','password'=>$passwords[$role],'rol'=>$role,
                    'idodontologo'=>$role==='odontologo'?'O001':null,'idpaciente'=>$role==='paciente'?9001:null,
                ]);
            }
        });
    }
}
