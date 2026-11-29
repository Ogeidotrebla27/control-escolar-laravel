<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Personal;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class PersonalSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where("email", "admin@cuauhtemoc.com")->first();
        $adminId = $adminUser?->id;

        $rolDirector = Role::where("name", "Director")->first();
        $rolDocente = Role::where("name", "Docente")->first();
        $rolAdministrativo = Role::where("name", "Administrativo")->first();
        $rolPAAE = Role::where("name", "PAAE")->first();

        $personalData = [
            ["nombre"=>"Roberto","apellidos"=>"Hernández López","curp"=>"HELR700315HDFRRB09","rfc"=>"HELR700315AB1","funcion"=>"Director","clave_presupuestal"=>"DIR-001-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"1995-09-01","fecha_ingreso_zona"=>"2010-08-16","fecha_ingreso_escuela"=>"2020-08-01","estatus"=>"Activo","tipo_plaza"=>"Base","turno"=>"Ambos","observaciones"=>"Director con 28 años de servicio, capacitado en liderazgo educativo","email"=>"director@escuela.edu.mx","password"=>"Director2024!","rol"=>"Director","created_by"=>$adminId],
            ["nombre"=>"María Elena","apellidos"=>"García Martínez","curp"=>"GAME750822MDFRRL05","rfc"=>"GAME750822CD2","funcion"=>"Subdirector","clave_presupuestal"=>"SUB-001-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"1998-09-01","fecha_ingreso_zona"=>"2012-08-16","fecha_ingreso_escuela"=>"2021-08-01","estatus"=>"Activo","tipo_plaza"=>"Base","turno"=>"Matutino","observaciones"=>"Subdirectora académica, responsable de planeación didáctica","email"=>"subdirectora@escuela.edu.mx","password"=>"Subdirector2024!","rol"=>"Director","created_by"=>$adminId],
            ["nombre"=>"Ana Lucía","apellidos"=>"Martínez Rodríguez","curp"=>"MARA800514MDFRRN03","rfc"=>"MARA800514EF3","funcion"=>"Docente","clave_presupuestal"=>"DOC-101-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"2005-09-01","fecha_ingreso_zona"=>"2015-08-16","fecha_ingreso_escuela"=>"2015-08-16","estatus"=>"Activo","tipo_plaza"=>"Base","turno"=>"Matutino","observaciones"=>"Titular de 1° A, especialista en lectoescritura inicial","email"=>"ana.martinez@escuela.edu.mx","password"=>"Docente2024!","rol"=>"Docente","created_by"=>$adminId],
            ["nombre"=>"Carlos Alberto","apellidos"=>"López Sánchez","curp"=>"LOSC820120HDFRPR07","rfc"=>"LOSC820120GH4","funcion"=>"Docente","clave_presupuestal"=>"DOC-102-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"2008-09-01","fecha_ingreso_zona"=>"2016-08-16","fecha_ingreso_escuela"=>"2018-08-01","estatus"=>"Activo","tipo_plaza"=>"Base","turno"=>"Matutino","observaciones"=>"Titular de 2° B, maneja estrategias de matemáticas concretas","email"=>"carlos.lopez@escuela.edu.mx","password"=>"Docente2024!","rol"=>"Docente","created_by"=>$adminId],
            ["nombre"=>"Patricia","apellidos"=>"González Torres","curp"=>"GOTP850312MDFRRC04","rfc"=>"GOTP850312IJ5","funcion"=>"Docente","clave_presupuestal"=>"DOC-103-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"2010-09-01","fecha_ingreso_zona"=>"2018-08-16","fecha_ingreso_escuela"=>"2019-08-01","estatus"=>"Activo","tipo_plaza"=>"Base","turno"=>"Matutino","observaciones"=>"Titular de 3° A, capacitada en nueva escuela mexicana","email"=>"patricia.gonzalez@escuela.edu.mx","password"=>"Docente2024!","rol"=>"Docente","created_by"=>$adminId],
            ["nombre"=>"Jorge Luis","apellidos"=>"Ramírez Pérez","curp"=>"RAPJ880725HDFRRR08","rfc"=>"RAPJ880725KL6","funcion"=>"Docente","clave_presupuestal"=>"DOC-104-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"2012-09-01","fecha_ingreso_zona"=>"2020-08-16","fecha_ingreso_escuela"=>"2020-08-16","estatus"=>"Activo","tipo_plaza"=>"Interino","turno"=>"Matutino","observaciones"=>"Titular de 4° B, plaza interina por concurso","email"=>"jorge.ramirez@escuela.edu.mx","password"=>"Docente2024!","rol"=>"Docente","created_by"=>$adminId],
            ["nombre"=>"Laura Isabel","apellidos"=>"Flores Jiménez","curp"=>"FOLL900228MDFRRL09","rfc"=>"FOLL900228MN7","funcion"=>"Docente","clave_presupuestal"=>"DOC-105-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"2015-09-01","fecha_ingreso_zona"=>"2021-08-16","fecha_ingreso_escuela"=>"2022-08-01","estatus"=>"Activo","tipo_plaza"=>"Contrato","turno"=>"Matutino","observaciones"=>"Titular de 5° A, contratada por horas frente a grupo","email"=>"laura.flores@escuela.edu.mx","password"=>"Docente2024!","rol"=>"Docente","created_by"=>$adminId],
            ["nombre"=>"Miguel Ángel","apellidos"=>"Vargas Castillo","curp"=>"VACM830917HDFRRG02","rfc"=>"VACM830917OP8","funcion"=>"Docente","clave_presupuestal"=>"DOC-106-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"2009-09-01","fecha_ingreso_zona"=>"2017-08-16","fecha_ingreso_escuela"=>"2017-08-16","estatus"=>"Activo","tipo_plaza"=>"Base","turno"=>"Matutino","observaciones"=>"Titular de 6° B, prepara alumnos para examen de secundaria","email"=>"miguel.vargas@escuela.edu.mx","password"=>"Docente2024!","rol"=>"Docente","created_by"=>$adminId],
            ["nombre"=>"Roberto Carlos","apellidos"=>"Mendoza Ruiz","curp"=>"MERC780411HDFRRZ06","rfc"=>"MERC780411QZ9","funcion"=>"Docente de especialidad","clave_presupuestal"=>"ESP-EF-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"2002-09-01","fecha_ingreso_zona"=>"2014-08-16","fecha_ingreso_escuela"=>"2014-08-16","estatus"=>"Activo","tipo_plaza"=>"Base","turno"=>"Ambos","observaciones"=>"Profesor de Educación Física, atiende todos los grados matutino y vespertino","email"=>"roberto.mendoza@escuela.edu.mx","password"=>"Especialidad2024!","rol"=>"Docente","created_by"=>$adminId],
            ["nombre"=>"Claudia Patricia","apellidos"=>"Ortega Vargas","curp"=>"OEVC851203MDFRRL07","rfc"=>"OEVC851203AB0","funcion"=>"Docente de especialidad","clave_presupuestal"=>"ESP-EN-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"2011-09-01","fecha_ingreso_zona"=>"2019-08-16","fecha_ingreso_escuela"=>"2021-08-01","estatus"=>"Activo","tipo_plaza"=>"Contrato","turno"=>"Matutino","observaciones"=>"Profesora de Inglés, certificación TOEFL, programa nacional de inglés","email"=>"claudia.ortega@escuela.edu.mx","password"=>"Especialidad2024!","rol"=>"Docente","created_by"=>$adminId],
            ["nombre"=>"José Luis","apellidos"=>"Álvarez Mora","curp"=>"AAMJ720630HDFRLR04","rfc"=>"AAMJ720630CD1","funcion"=>"Administrativo","clave_presupuestal"=>"ADM-SEC-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"1996-09-01","fecha_ingreso_zona"=>"2008-08-16","fecha_ingreso_escuela"=>"2015-08-01","estatus"=>"Activo","tipo_plaza"=>"Base","turno"=>"Matutino","observaciones"=>"Secretario escolar, responsable de control escolar y documentación oficial","email"=>"secretario@escuela.edu.mx","password"=>"Admin2024!","rol"=>"Administrativo","created_by"=>$adminId],
            ["nombre"=>"Silvia","apellidos"=>"Delgado Herrera","curp"=>"DEHS770214MDFRLL08","rfc"=>"DEHS770214EF2","funcion"=>"Administrativo","clave_presupuestal"=>"ADM-PRE-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"2000-09-01","fecha_ingreso_zona"=>"2013-08-16","fecha_ingreso_escuela"=>"2016-08-01","estatus"=>"Activo","tipo_plaza"=>"Base","turno"=>"Matutino","observaciones"=>"Preceptora, atención a alumnos, control de asistencia y disciplina","email"=>"silvia.delgado@escuela.edu.mx","password"=>"Admin2024!","rol"=>"Administrativo","created_by"=>$adminId],
            ["nombre"=>"Antonio","apellidos"=>"Soto Ramírez","curp"=>"SORA800807HDFTMN05","rfc"=>"SORA800807GH3","funcion"=>"Administrativo","clave_presupuestal"=>"ADM-ARC-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"2005-09-01","fecha_ingreso_zona"=>"2018-08-16","fecha_ingreso_escuela"=>"2019-08-01","estatus"=>"Activo","tipo_plaza"=>"Interino","turno"=>"Matutino","observaciones"=>"Encargado de archivo y documentación histórica de la escuela","email"=>"antonio.soto@escuela.edu.mx","password"=>"Admin2024!","rol"=>"Administrativo","created_by"=>$adminId],
            ["nombre"=>"Francisco","apellidos"=>"Juárez Mendoza","curp"=>"JUMF650312HDFRRN02","rfc"=>"JUMF650312IJ4","funcion"=>"Servicios generales","clave_presupuestal"=>"SG-INT-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"1990-09-01","fecha_ingreso_zona"=>"1990-09-01","fecha_ingreso_escuela"=>"1990-09-01","estatus"=>"Activo","tipo_plaza"=>"Base","turno"=>"Matutino","observaciones"=>"Intendente principal, 34 años en la escuela, responsable de mantenimiento general","email"=>"francisco.juarez@escuela.edu.mx","password"=>"Servicios2024!","rol"=>"PAAE","created_by"=>$adminId],
            ["nombre"=>"Guadalupe","apellidos"=>"Cruz Hernández","curp"=>"CUHG880521MDFRRZ03","rfc"=>"CUHG880521KL5","funcion"=>"Servicios generales","clave_presupuestal"=>"SG-INT-V-2024","sostenimiento"=>"Federal","fecha_ingreso_servicio"=>"2012-09-01","fecha_ingreso_zona"=>"2018-08-16","fecha_ingreso_escuela"=>"2018-08-16","estatus"=>"Activo","tipo_plaza"=>"Base","turno"=>"Vespertino","observaciones"=>"Intendente turno vespertino, limpieza y resguardo de instalaciones","email"=>"guadalupe.cruz@escuela.edu.mx","password"=>"Servicios2024!","rol"=>"PAAE","created_by"=>$adminId],
        ];
        
        foreach ($personalData as $data) {
            $email = $data["email"] ?? null;
            $password = $data["password"] ?? null;
            $rolName = $data["rol"] ?? null;
            unset($data["email"], $data["password"], $data["rol"]);

            $existe = Personal::where("curp", $data["curp"])
                            ->orWhere("rfc", $data["rfc"])
                            ->first();
            if ($existe) {
                $this->command->info("⏭️  Ya existe: " . $data["nombre"] . " " . $data["apellidos"]);
                continue;
            }

            $userId = null;
            if ($email) {
                $user = User::firstOrCreate(["email" => $email], ["name" => $data["nombre"] . " " . $data["apellidos"], "password" => Hash::make($password), "email_verified_at" => now()]);
                if ($rolName) {
                    $role = Role::where("name", $rolName)->first();
                    if ($role && !$user->hasRole($rolName)) $user->assignRole($rolName);
                }
                $userId = $user->id;
                $data["user_id"] = $userId;
            }
            $data["created_by"] = $adminId;
            Personal::create($data);
            $this->command->info("✅ Creado: " . $data["nombre"] . " " . $data["apellidos"] . " - " . $data["funcion"] . " (" . $data["turno"] . ")");
        }
        $this->command->info("🎉 PersonalSeeder completado: 15 registros");
    }
}
