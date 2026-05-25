<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use ZipArchive;

class RestoreBackup extends Command
{
    /**
     * El nombre y la firma del comando.
     *
     * @var string
     */
    protected $signature = 'backup:restore {file? : El nombre del archivo de backup a restaurar (opcional)}';

    /**
     * La descripción del comando.
     *
     * @var string
     */
    protected $description = 'Restaura un backup de la base de datos y opcionalmente las imágenes';

    /**
     * Ejecuta el comando.
     */
    public function handle(): int
    {
        $backupsDir = storage_path('backups');

        if (!File::exists($backupsDir)) {
            $this->error('No existe el directorio de backups storage/backups/');
            return self::FAILURE;
        }

        $file = $this->argument('file');

        if (!$file) {
            $files = collect(File::files($backupsDir))
                ->filter(fn ($f) => str_ends_with($f->getFilename(), '.sql') || str_ends_with($f->getFilename(), '.zip'))
                ->sortByDesc(fn ($f) => $f->getMTime())
                ->map(fn ($f) => $f->getFilename())
                ->values()
                ->toArray();

            if (empty($files)) {
                $this->error('No se encontraron archivos de backup en storage/backups/');
                return self::FAILURE;
            }

            $file = $this->choice('Selecciona el backup a restaurar', $files, 0);
        }

        $filePath = $backupsDir . DIRECTORY_SEPARATOR . $file;

        if (!File::exists($filePath)) {
            $this->error("El archivo {$file} no existe.");
            return self::FAILURE;
        }

        if (!$this->confirm("¿Estás seguro de que deseas restaurar el backup {$file}? Esto SOBRESCRIBIRÁ los datos actuales.")) {
            $this->info('Operación cancelada.');
            return self::SUCCESS;
        }

        if (str_ends_with($file, '.zip')) {
            return $this->restoreFromZip($filePath);
        }

        return $this->restoreFromSql($filePath);
    }

    /**
     * Restaura desde un archivo SQL.
     */
    private function restoreFromSql(string $sqlPath): int
    {
        $this->info("Restaurando base de datos desde " . basename($sqlPath) . "...");

        $connection = config('database.default');
        $database   = config("database.connections.{$connection}.database");
        $username   = config("database.connections.{$connection}.username");
        $password   = config("database.connections.{$connection}.password");
        $host       = config("database.connections.{$connection}.host");
        $port       = config("database.connections.{$connection}.port", 3306);

        $command = [
            'mysql',
            "--host={$host}",
            "--port={$port}",
            "--user={$username}",
            $database,
        ];

        $env = array_filter(['MYSQL_PWD' => (string) $password]);

        // Usamos proc_open o redirigimos el archivo al input del proceso
        $process = new Process($command, null, $env ?: null);
        $process->setInput(File::get($sqlPath));
        $process->setTimeout(300);

        try {
            $process->mustRun();
            $this->info('Base de datos restaurada correctamente.');
            return self::SUCCESS;
        } catch (ProcessFailedException $e) {
            $this->error('La restauración de la base de datos ha fallado:');
            $this->error($process->getErrorOutput());
            return self::FAILURE;
        }
    }

    /**
     * Restaura desde un archivo ZIP (SQL + imágenes).
     */
    private function restoreFromZip(string $zipPath): int
    {
        $this->info("Procesando archivo ZIP...");

        $tempDir = storage_path('app/temp_restore_' . time());
        File::makeDirectory($tempDir, 0755, true);

        $zip = new ZipArchive();
        if ($zip->open($zipPath) === true) {
            $zip->extractTo($tempDir);
            $zip->close();
        } else {
            $this->error('No se pudo abrir el archivo ZIP.');
            File::deleteDirectory($tempDir);
            return self::FAILURE;
        }

        // Buscar el archivo SQL dentro del ZIP
        $sqlFiles = File::files($tempDir);
        $sqlPath = null;
        foreach ($sqlFiles as $file) {
            if (str_ends_with($file->getFilename(), '.sql')) {
                $sqlPath = $file->getPathname();
                break;
            }
        }

        if (!$sqlPath) {
            $this->error('No se encontró un archivo SQL dentro del ZIP.');
            File::deleteDirectory($tempDir);
            return self::FAILURE;
        }

        // 1. Restaurar BD
        $result = $this->restoreFromSql($sqlPath);

        if ($result !== self::SUCCESS) {
            File::deleteDirectory($tempDir);
            return $result;
        }

        // 2. Restaurar imágenes
        $imagesDir = $tempDir . DIRECTORY_SEPARATOR . 'images';
        if (File::isDirectory($imagesDir)) {
            $this->info('Restaurando imágenes...');
            $publicStorage = storage_path('app/public');
            
            // Copiamos el contenido de images/* a storage/app/public/
            File::copyDirectory($imagesDir, $publicStorage);
            $this->info('Imágenes restauradas correctamente.');
        } else {
            $this->warn('No se encontró carpeta de imágenes en el backup.');
        }

        // Limpiar
        File::deleteDirectory($tempDir);

        $this->info('Proceso de restauración completado.');
        return self::SUCCESS;
    }
}
