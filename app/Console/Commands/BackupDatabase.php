<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use ZipArchive;

/**
 * Comando artisan para generar backups completos de la base de datos
 * y (opcionalmente) de las imágenes subidas.
 *
 * Uso:
 *   ./vendor/bin/sail artisan backup:database              → solo BD
 *   ./vendor/bin/sail artisan backup:database --images      → BD + imágenes
 *
 * Guarda el archivo en storage/backups/
 * La carpeta se crea automáticamente si no existe.
 */
class BackupDatabase extends Command
{
    protected $signature   = 'backup:database {--images : Incluir imágenes subidas (avatars, productos, categorías)}';
    protected $description = 'Genera un backup de la BD y opcionalmente de las imágenes subidas';

    public function handle(): int
    {
        // Leemos las credenciales desde config/database.php que a su vez lee el .env
        // Así el comando funciona en cualquier entorno sin hardcodear nada
        $connection = config('database.default');
        $database   = config("database.connections.{$connection}.database");
        $username   = config("database.connections.{$connection}.username");
        $password   = config("database.connections.{$connection}.password");
        $host       = config("database.connections.{$connection}.host");
        $port       = config("database.connections.{$connection}.port", 3306);

        // Validación básica: si faltan credenciales, abortamos con mensaje claro
        if (empty($database) || empty($username) || empty($host)) {
            $this->error('Faltan credenciales de BD en el .env (DB_DATABASE, DB_USERNAME, DB_HOST).');
            return self::FAILURE;
        }

        // Crear el directorio storage/backups/ si no existe
        $backupsDir = storage_path('backups');
        if (!File::exists($backupsDir)) {
            File::makeDirectory($backupsDir, 0755, true);
            $this->line("  Carpeta creada: storage/backups/");
        }

        // Nombre del archivo con fecha y hora: backup_20260310_143022.sql
        $filename   = 'backup_' . now()->format('Ymd_His') . '.sql';
        $outputPath = $backupsDir . DIRECTORY_SEPARATOR . $filename;

        $this->info("Generando backup de «{$database}»...");

        // Construimos el array de argumentos para mysqldump.
        // Usamos array en lugar de string para evitar inyección de comandos.
        //
        // --single-transaction: snapshot consistente sin bloquear tablas (InnoDB)
        // --routines:           incluye procedimientos almacenados y funciones
        // --triggers:           incluye los triggers de las tablas
        // --no-tablespaces:     evita el error de permiso "PROCESS privilege" en MySQL 8+
        $command = [
            'mysqldump',
            "--host={$host}",
            "--port={$port}",
            "--user={$username}",
            '--single-transaction',
            '--routines',
            '--triggers',
            '--no-tablespaces',
            $database,
        ];

        // Pasamos la contraseña como variable de entorno MYSQL_PWD en lugar de --password=
        // para evitar el warning "Using a password on the command line interface can be insecure"
        // y para manejar correctamente contraseñas con caracteres especiales.
        $env = array_filter(['MYSQL_PWD' => (string) $password]);

        $process = new Process($command, null, $env ?: null);
        $process->setTimeout(300); // 5 minutos máximo para bases de datos grandes

        try {
            $process->mustRun();

            // Escribimos el output de mysqldump directamente al archivo
            File::put($outputPath, $process->getOutput());

            $sizeKb = round(File::size($outputPath) / 1024, 2);

            if ($this->option('images')) {
                $zipFilename = 'backup_' . now()->format('Ymd_His') . '.zip';
                $zipPath     = $backupsDir . DIRECTORY_SEPARATOR . $zipFilename;

                $this->info("  Empaquetando BD + imágenes en {$zipFilename}...");

                $result = $this->crearZipConImagenes($outputPath, $zipPath);

                // Eliminamos el .sql suelto, ya está dentro del .zip
                File::delete($outputPath);

                if (!$result) {
                    $this->error('No se pudo crear el archivo ZIP.');
                    return self::FAILURE;
                }

                $sizeKb = round(File::size($zipPath) / 1024, 2);
                $sizeMb = round($sizeKb / 1024, 2);
                $sizeLabel = $sizeKb > 1024 ? "{$sizeMb} MB" : "{$sizeKb} KB";

                $this->info("  Backup completado correctamente.");
                $this->line("  Archivo : storage/backups/{$zipFilename}");
                $this->line("  Tamaño  : {$sizeLabel}");

                $this->limpiarBackupsAntiguos($backupsDir, 5, 'zip');
            } else {
                $this->info("  Backup completado correctamente.");
                $this->line("  Archivo : storage/backups/{$filename}");
                $this->line("  Tamaño  : {$sizeKb} KB");

                $this->limpiarBackupsAntiguos($backupsDir, 5, 'sql');
            }

            return self::SUCCESS;

        } catch (ProcessFailedException $e) {
            // Si mysqldump falla, mostramos el error exacto que devuelve
            $this->error('mysqldump ha fallado:');
            $this->error($process->getErrorOutput());

            // Borramos el archivo vacío o parcial si se llegó a crear
            if (File::exists($outputPath)) {
                File::delete($outputPath);
            }

            return self::FAILURE;
        }
    }

    /**
     * Crea un ZIP con el dump SQL y todas las imágenes de storage/app/public/.
     */
    private function crearZipConImagenes(string $sqlPath, string $zipPath): bool
    {
        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return false;
        }

        // Añadir el dump SQL en la raíz del ZIP
        $zip->addFile($sqlPath, basename($sqlPath));

        // Añadir las imágenes subidas (avatars, productos, categorías)
        $publicStorage = storage_path('app/public');

        if (File::isDirectory($publicStorage)) {
            $allFiles = File::allFiles($publicStorage);
            $count    = 0;

            foreach ($allFiles as $file) {
                // Ruta relativa dentro del ZIP: images/productos/xxx.jpg
                $relativePath = 'images/' . $file->getRelativePathname();
                $zip->addFile($file->getPathname(), $relativePath);
                $count++;
            }

            $this->line("  Imágenes incluidas: {$count} archivos");
        }

        $zip->close();

        return true;
    }

    /**
     * Elimina los backups más antiguos dejando solo los últimos N.
     * Filtra por extensión para no mezclar .sql y .zip.
     */
    private function limpiarBackupsAntiguos(string $backupsDir, int $maxBackups = 5, string $extension = 'sql'): void
    {
        $archivos = collect(File::files($backupsDir))
            ->filter(fn ($f) => str_ends_with($f->getFilename(), ".{$extension}"))
            ->sortBy(fn ($f) => $f->getFilename())
            ->values();

        $sobrantes = $archivos->count() - $maxBackups;

        if ($sobrantes <= 0) {
            return;
        }

        $archivos->take($sobrantes)->each(function ($archivo) {
            File::delete($archivo->getPathname());
            $this->line("  Eliminado backup antiguo: " . $archivo->getFilename());
        });
    }
}
