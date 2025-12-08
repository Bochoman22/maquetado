<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class BackupController extends Controller
{
    // ---------------------------------------------------------
    //  GENERAR RESPALDO Y DESCARGAR ARCHIVO SQL
    // ---------------------------------------------------------
    public function backup()
    {
        $db = config('database.connections.mysql.database');
        $user = config('database.connections.mysql.username');
        $pass = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');

        $file = storage_path('app/backups/' . $db . '_' . date('Y-m-d_H-i-s') . '.sql');

        if (!file_exists(storage_path('app/backups'))) {
            mkdir(storage_path('app/backups'), 0775, true);
        }

        // mysqldump command
        $process = new Process([
            'mysqldump',
            "-h$host",
            "-u$user",
            "-p$pass",
            $db
        ]);

        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        file_put_contents($file, $process->getOutput());

        return response()->download($file);
    }

    // ---------------------------------------------------------
    //  RESTAURAR DESDE ARCHIVO SQL SUBIDO
    // ---------------------------------------------------------
    public function restore(Request $request)
    {
        $request->validate([
            'sql_file' => 'required|mimes:sql'
        ]);

        $file = $request->file('sql_file')->getRealPath();

        $db = config('database.connections.mysql.database');
        $user = config('database.connections.mysql.username');
        $pass = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');

        $process = new Process([
            'mysql',
            "-h$host",
            "-u$user",
            "-p$pass",
            $db
        ]);

        $process->setInput(file_get_contents($file));
        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        return back()->with('success', 'Base de datos restaurada correctamente.');
    }
}
