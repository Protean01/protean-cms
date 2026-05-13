<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PDO;
use PDOException;

class InstallerController extends Controller
{
    public function index()
    {
        $checks     = $this->runChecks();
        $allPassed  = ! in_array(false, $checks, true);

        return view('installer.index', compact('checks', 'allPassed'));
    }

    public function database()
    {
        return view('installer.database', [
            'defaults' => [
                'app_name'    => config('app.name', 'Protean CMS'),
                'app_url'     => config('app.url', 'http://localhost'),
                'db_host'     => env('DB_HOST', '127.0.0.1'),
                'db_port'     => env('DB_PORT', '3306'),
                'db_database' => env('DB_DATABASE', ''),
                'db_username' => env('DB_USERNAME', 'root'),
            ],
        ]);
    }

    public function storeDatabase(Request $request)
    {
        $request->validate([
            'app_name'    => ['required', 'string', 'max:100'],
            'app_url'     => ['required', 'url', 'max:255'],
            'db_host'     => ['required', 'string', 'max:100'],
            'db_port'     => ['required', 'integer', 'min:1', 'max:65535'],
            'db_database' => ['required', 'string', 'max:100'],
            'db_username' => ['required', 'string', 'max:100'],
            'db_password' => ['nullable', 'string', 'max:255'],
        ]);

        // Test the connection before touching anything
        try {
            new PDO(
                "mysql:host={$request->db_host};port={$request->db_port};dbname={$request->db_database};charset=utf8mb4",
                $request->db_username,
                $request->db_password ?? '',
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]
            );
        } catch (PDOException $e) {
            return back()->withInput()->withErrors([
                'db_error' => 'Cannot connect to database: ' . $e->getMessage(),
            ]);
        }

        // Persist credentials to .env
        $this->writeEnvValues([
            'APP_NAME'    => $request->app_name,
            'APP_URL'     => rtrim($request->app_url, '/'),
            'DB_HOST'     => $request->db_host,
            'DB_PORT'     => $request->db_port,
            'DB_DATABASE' => $request->db_database,
            'DB_USERNAME' => $request->db_username,
            'DB_PASSWORD' => $request->db_password ?? '',
        ]);

        // Reconfigure the live connection so migrations use the new credentials
        config([
            'database.connections.mysql.host'     => $request->db_host,
            'database.connections.mysql.port'     => $request->db_port,
            'database.connections.mysql.database' => $request->db_database,
            'database.connections.mysql.username' => $request->db_username,
            'database.connections.mysql.password' => $request->db_password ?? '',
        ]);
        DB::purge('mysql');
        DB::reconnect('mysql');

        // Run all migrations
        try {
            Artisan::call('migrate', ['--force' => true]);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'db_error' => 'Migrations failed: ' . $e->getMessage(),
            ]);
        }

        session(['installer_db_done' => true]);

        return redirect('/install/account');
    }

    public function testConnection(Request $request)
    {
        $request->validate([
            'db_host'     => ['required', 'string'],
            'db_port'     => ['required'],
            'db_database' => ['required', 'string'],
            'db_username' => ['required', 'string'],
            'db_password' => ['nullable', 'string'],
        ]);

        try {
            new PDO(
                "mysql:host={$request->db_host};port={$request->db_port};dbname={$request->db_database};charset=utf8mb4",
                $request->db_username,
                $request->db_password ?? '',
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]
            );

            return response()->json(['success' => true, 'message' => 'Connection successful!']);
        } catch (PDOException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function account()
    {
        if (! session('installer_db_done')) {
            return redirect('/install/database');
        }

        return view('installer.account');
    }

    public function storeAccount(Request $request)
    {
        if (! session('installer_db_done')) {
            return redirect('/install/database');
        }

        $request->validate([
            'name'                  => ['required', 'string', 'max:100'],
            'email'                 => ['required', 'email', 'max:255'],
            'password'              => ['required', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'role'              => 'super_admin',
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        // Mark as installed
        file_put_contents(storage_path('app/installed.lock'), now()->toIso8601String());

        session()->forget('installer_db_done');

        return redirect('/install/complete');
    }

    public function complete()
    {
        return view('installer.complete');
    }

    // -------------------------------------------------------------------------

    private function runChecks(): array
    {
        return [
            'PHP >= 8.2'               => version_compare(PHP_VERSION, '8.2.0', '>='),
            'PDO Extension'            => extension_loaded('pdo'),
            'PDO MySQL Driver'         => extension_loaded('pdo_mysql'),
            'OpenSSL Extension'        => extension_loaded('openssl'),
            'Mbstring Extension'       => extension_loaded('mbstring'),
            'Tokenizer Extension'      => extension_loaded('tokenizer'),
            'JSON Extension'           => extension_loaded('json'),
            'cURL Extension'           => extension_loaded('curl'),
            'GD or Imagick'            => extension_loaded('gd') || extension_loaded('imagick'),
            'storage/ is writable'     => is_writable(storage_path()),
            'bootstrap/cache writable' => is_writable(base_path('bootstrap/cache')),
            '.env is writable'         => is_writable(base_path('.env')),
        ];
    }

    private function writeEnvValues(array $values): void
    {
        $envPath = base_path('.env');
        $content = file_exists($envPath) ? file_get_contents($envPath) : '';

        foreach ($values as $key => $value) {
            $escaped = $this->escapeEnvValue((string) $value);

            if (preg_match("/^{$key}=/m", $content)) {
                $content = preg_replace("/^{$key}=.*/m", "{$key}={$escaped}", $content);
            } else {
                $content .= PHP_EOL . "{$key}={$escaped}";
            }
        }

        file_put_contents($envPath, $content);
    }

    private function escapeEnvValue(string $value): string
    {
        if ($value === '') {
            return '';
        }

        if (preg_match('/[\s#"\'\\\\]/', $value)) {
            return '"' . str_replace(['"', '\\'], ['\\"', '\\\\'], $value) . '"';
        }

        return $value;
    }
}
