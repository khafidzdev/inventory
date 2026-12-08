<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupDatabaseController extends Controller
{
    // generate dan download backup database (.sql)
    public function download(): StreamedResponse
    {
        $databaseName = DB::getDatabaseName();
        $safeName = preg_replace('/[^A-Za-z0-9_-]+/', '-', $databaseName ?: 'database');
        $filename = 'backup-' . $safeName . '-' . now()->format('Y-m-d_His') . '.sql';

        return response()->streamDownload(function () use ($databaseName): void {
            $pdo = DB::getPdo();

            echo "-- Backup Database: {$databaseName}\n";
            echo '-- Generated at: ' . now()->toDateTimeString() . "\n\n";
            echo "SET FOREIGN_KEY_CHECKS=0;\n";
            echo "SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n\n";

            $tables = array_map(
                fn (object $row): string => (string) array_values((array) $row)[0],
                DB::select('SHOW TABLES')
            );

            foreach ($tables as $table) {
                $escapedTable = str_replace('`', '``', $table);
                $createResult = DB::select("SHOW CREATE TABLE `{$escapedTable}`");
                $createRow = (array) ($createResult[0] ?? []);
                $createSql = $createRow['Create Table'] ?? array_values($createRow)[1] ?? null;

                if (! $createSql) {
                    continue;
                }

                echo "-- --------------------------------------------------------\n";
                echo "-- Table structure for `{$escapedTable}`\n";
                echo "-- --------------------------------------------------------\n";
                echo "DROP TABLE IF EXISTS `{$escapedTable}`;\n";
                echo "{$createSql};\n\n";

                $rows = DB::table($table)->cursor();
                $hasRows = false;

                foreach ($rows as $row) {
                    if (! $hasRows) {
                        echo "-- Dumping data for table `{$escapedTable}`\n";
                        $hasRows = true;
                    }

                    $rowArray = (array) $row;
                    $columns = implode('`, `', array_map(
                        fn (string $col): string => str_replace('`', '``', $col),
                        array_keys($rowArray)
                    ));

                    $values = implode(', ', array_map(function (mixed $value) use ($pdo): string {
                        if ($value === null) {
                            return 'NULL';
                        }
                        if (is_bool($value)) {
                            return $value ? '1' : '0';
                        }
                        if (is_int($value) || is_float($value)) {
                            return (string) $value;
                        }

                        return $pdo->quote((string) $value);
                    }, array_values($rowArray)));

                    echo "INSERT INTO `{$escapedTable}` (`{$columns}`) VALUES ({$values});\n";
                }

                if ($hasRows) {
                    echo "\n";
                }
            }

            echo "SET FOREIGN_KEY_CHECKS=1;\n";
        }, $filename, [
            'Content-Type' => 'application/sql; charset=UTF-8',
        ]);
    }
}

