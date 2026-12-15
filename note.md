./setup.sh - Laravel project creation

make artisan cmd="migrate --seed" - Build schema and seed tables

Conflig with jobs table in database. - Laravel 13 by default migrates a jobs table for queues. I renamed in 0001_01_01_000002_create_jobs_table.php jobs to queue_jobs (both up and down) and in config/queue.php\
'database' => [\
'driver' => 'database',\
'connection' => env('DB_QUEUE_CONNECTION'),\
'table' => env('DB_QUEUE_TABLE', 'queue_jobs'),\

make artisan cmd="migrate --seed" - Build schema and seed tables

make composer cmd="require barryvdh/laravel-debugbar --dev" - Install debugbar. To disable set at src/.env APP_DEGUB=false



