<?php

namespace App\Http\Controllers\DownloadDB;

use App\Http\Controllers\Controller;
use App\Models\Admin\DownloadDB;
use App\Models\Admin\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Log;
use Session;
use Illuminate\Support\Facades\File;

class DownloaddbController extends Controller
{

    function __construct()
    {
        // $this->middleware('permission:read dbbackup|write dbbackup|create dbbackup', ['only' => ['index', 'show']]);
        // $this->middleware('permission:create dbbackup', ['only' => ['create', 'store']]);
        // $this->middleware('permission:write dbbackup', ['only' => ['edit', 'update', 'destroy']]);

        $this->middleware('permission:write dbbackup', ['only' => ['our_backup_database']]);
    }


    public function our_backup_database()
    {
        // Get database connection info from environment variables
        $mysqlHostName = env('DB_HOST');
        $mysqlUserName = env('DB_USERNAME');
        $mysqlPassword = env('DB_PASSWORD');
        $DbName = env('DB_DATABASE');

        $connect = new \PDO("mysql:host=$mysqlHostName;dbname=$DbName;charset=utf8", "$mysqlUserName", "$mysqlPassword", [
            \PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"
        ]);

        $output = "-- Database Backup: " . $DbName . "\n-- Backup Date: " . date('Y-m-d H:i:s') . "\n\n";

        // Backup Tables
        $get_all_table_query = "SHOW TABLES";
        $statement = $connect->prepare($get_all_table_query);
        $statement->execute();
        $tables = $statement->fetchAll(\PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            // Get Table Structure
            $show_table_query = "SHOW CREATE TABLE `$table`";
            $statement = $connect->prepare($show_table_query);
            $statement->execute();
            $show_table_result = $statement->fetch(\PDO::FETCH_ASSOC);
            $output .= "\n\n" . $show_table_result["Create Table"] . ";\n\n";

            // Get Table Data
            $select_query = "SELECT * FROM `$table`";
            $statement = $connect->prepare($select_query);
            $statement->execute();

            while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
                $columns = array_map(fn($col) => "`$col`", array_keys($row));
                $values = array_map(fn($value) => isset($value) ? $connect->quote($value) : "NULL", array_values($row));

                $output .= "INSERT INTO `$table` (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $values) . ");\n";
            }
        }

        // Backup Stored Procedures
        $output .= "\n\n-- Stored Procedures Backup --\n\n";

        // First Attempt: Using `SHOW CREATE PROCEDURE`
        $get_procedures_query = "SHOW PROCEDURE STATUS WHERE Db = :db";
        $statement = $connect->prepare($get_procedures_query);
        $statement->execute(['db' => $DbName]);
        $procedures = $statement->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($procedures as $procedure) {
            $procedure_name = $procedure['Name'];
            $show_create_procedure_query = "SHOW CREATE PROCEDURE `$procedure_name`";
            $statement = $connect->prepare($show_create_procedure_query);
            $statement->execute();
            $procedure_result = $statement->fetch(\PDO::FETCH_ASSOC);

            if (!empty($procedure_result['Create Procedure'])) {
                $output .= "\nDELIMITER $$\n";
                $output .= $procedure_result['Create Procedure'] . " $$\n";
                $output .= "DELIMITER ;\n\n";
            }
        }

        // Second Attempt: Using `INFORMATION_SCHEMA.ROUTINES` (If `SHOW CREATE PROCEDURE` Fails)
        if (empty($procedures)) {
            $get_procedures_query = "SELECT ROUTINE_NAME, ROUTINE_TYPE, ROUTINE_DEFINITION FROM INFORMATION_SCHEMA.ROUTINES WHERE ROUTINE_SCHEMA = :db";
            $statement = $connect->prepare($get_procedures_query);
            $statement->execute(['db' => $DbName]);
            $procedures = $statement->fetchAll(\PDO::FETCH_ASSOC);

            foreach ($procedures as $procedure) {
                $procedure_name = $procedure['ROUTINE_NAME'];
                $procedure_type = $procedure['ROUTINE_TYPE'];
                $procedure_definition = $procedure['ROUTINE_DEFINITION'];

                if (!empty($procedure_definition)) {
                    $output .= "\nDELIMITER $$\n";
                    $output .= "CREATE $procedure_type `$procedure_name`()\nBEGIN\n$procedure_definition\nEND $$\n";
                    $output .= "DELIMITER ;\n\n";
                }
            }
        }

        // Third Attempt: Using `mysql.proc` (Works in cPanel if previous methods fail)
        if (empty($procedures)) {
            $get_procedures_query = "SELECT name, body FROM mysql.proc WHERE db = :db";
            $statement = $connect->prepare($get_procedures_query);
            $statement->execute(['db' => $DbName]);
            $procedures = $statement->fetchAll(\PDO::FETCH_ASSOC);

            foreach ($procedures as $procedure) {
                $procedure_name = $procedure['name'];
                $procedure_body = $procedure['body'];

                if (!empty($procedure_body)) {
                    $output .= "\nDELIMITER $$\n";
                    $output .= "CREATE PROCEDURE `$procedure_name`()\nBEGIN\n$procedure_body\nEND $$\n";
                    $output .= "DELIMITER ;\n\n";
                }
            }
        }

        // Save and Download Backup
        $backup_name = 'database_backup_on_' . date('Y-m-d') . '.sql';
        file_put_contents($backup_name, $output);

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . basename($backup_name));
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($backup_name));
        ob_clean();
        flush();
        readfile($backup_name);

        unlink($backup_name);
    }

    // public function our_backup_database()
    // {
    //     // Get database connection info from environment variables
    //     $mysqlHostName = env('DB_HOST');
    //     $mysqlUserName = env('DB_USERNAME');
    //     $mysqlPassword = env('DB_PASSWORD');
    //     $DbName = env('DB_DATABASE');

    //     $connect = new \PDO("mysql:host=$mysqlHostName;dbname=$DbName;charset=utf8", "$mysqlUserName", "$mysqlPassword", [
    //         \PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"
    //     ]);

    //     $output = "-- Database Backup: " . $DbName . "\n-- Backup Date: " . date('Y-m-d H:i:s') . "\n\n";

    //     // Backup Tables
    //     $get_all_table_query = "SHOW TABLES";
    //     $statement = $connect->prepare($get_all_table_query);
    //     $statement->execute();
    //     $tables = $statement->fetchAll(\PDO::FETCH_COLUMN);

    //     foreach ($tables as $table) {
    //         // Get Table Structure
    //         $show_table_query = "SHOW CREATE TABLE `$table`";
    //         $statement = $connect->prepare($show_table_query);
    //         $statement->execute();
    //         $show_table_result = $statement->fetch(\PDO::FETCH_ASSOC);
    //         $output .= "\n\n" . $show_table_result["Create Table"] . ";\n\n";

    //         // Get Table Data
    //         $select_query = "SELECT * FROM `$table`";
    //         $statement = $connect->prepare($select_query);
    //         $statement->execute();

    //         while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
    //             $columns = array_map(fn($col) => "`$col`", array_keys($row));
    //             $values = array_map(fn($value) => isset($value) ? $connect->quote($value) : "NULL", array_values($row));

    //             $output .= "INSERT INTO `$table` (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $values) . ");\n";
    //         }
    //     }


    //     // Backup Stored Procedures (Alternative for cPanel)
    //     $output .= "\n\n-- Stored Procedures Backup --\n\n";
    //     $get_procedures_query = "SELECT ROUTINE_NAME, ROUTINE_DEFINITION FROM INFORMATION_SCHEMA.ROUTINES WHERE ROUTINE_TYPE = 'PROCEDURE' AND ROUTINE_SCHEMA = :db";
    //     $statement = $connect->prepare($get_procedures_query);
    //     $statement->execute(['db' => $DbName]);
    //     $procedures = $statement->fetchAll(\PDO::FETCH_ASSOC);

    //     foreach ($procedures as $procedure) {
    //         $procedure_name = $procedure['ROUTINE_NAME'];
    //         $procedure_definition = $procedure['ROUTINE_DEFINITION'];

    //         if (!empty($procedure_definition)) {
    //             $output .= "\nDELIMITER $$\n";
    //             $output .= "CREATE PROCEDURE `$procedure_name`()\nBEGIN\n$procedure_definition\nEND $$\n";
    //             $output .= "DELIMITER ;\n\n";
    //         }
    //     }

    //     // Save and Download Backup
    //     $backup_name = 'database_backup_on_' . date('Y-m-d') . '.sql';
    //     file_put_contents($backup_name, $output);

    //     header('Content-Description: File Transfer');
    //     header('Content-Type: application/octet-stream');
    //     header('Content-Disposition: attachment; filename=' . basename($backup_name));
    //     header('Content-Transfer-Encoding: binary');
    //     header('Expires: 0');
    //     header('Cache-Control: must-revalidate');
    //     header('Pragma: public');
    //     header('Content-Length: ' . filesize($backup_name));
    //     ob_clean();
    //     flush();
    //     readfile($backup_name);

    //     unlink($backup_name);
    // }



    // public function home()
    // {
    //     $data['companyProfile'] = CompanyProfile::orderBy('id', 'DESC')->first();
    //     $data['trainings'] = Training::orderBy('id', 'desc')->paginate(1);
    //     return view('pages.training', $data)
    //         ->with('i', (request()->input('page', 1) - 1) * 1);
    // }

    // public function index()
    // {
    //     $files = Storage::disk('laravel')->allFiles();
    //     rsort($files);
    //     return view('pages.dbbackup.dbbackups.index', compact('files'));
    // }

    // public function download_db()
    // {
    //     $db_name = "db_backup_" . date('Y_m_d_h_i_s_A');

    //     $globalPass = 'x+DaSpG2Cr?g';

    //     shell_exec("F:/xampp/mysql/bin/mysqldump -h localhost -u root shahjalal_equity_hr> F:/xampp/htdocs/shahjalal_equity_hr/storage/app/laravel/" . $db_name . ".sql");

    //     //        shell_exec("/usr/bin/mysqldump -h localhost -u gslcorporate_erpuser -p'$globalPass' gslcorporate_erpdb > /home/gslcorporate/public_html/storage/app/laravel/" . $db_name . ".sql");

    //     //$files = Storage::disk('laravel')->allFiles();
    //     //rsort($files);

    //     return back()->withSuccess('Database backup successfully!');

    //     // return view('pages.dbbackup.dbbackups.index', compact('files'));
    // }

    // function downloadFile($file_name)
    // {
    //     //dd('here');
    //     // $file = Storage::disk('laravel')->get($file_name);
    //     //dd($file);
    //     return Storage::disk('laravel')->download($file_name);
    // }

    // public function dbDestroy($name)
    // {

    //     Storage::disk('laravel')->delete($name);
    //     //        $files = Storage::disk('laravel')->allFiles();
    //     //        rsort($files);
    //     //        return view('pages.dbbackup.dbbackups.index', compact('files'));
    //     return back()->withSuccess('Database delete successfully!');
    // }






}
