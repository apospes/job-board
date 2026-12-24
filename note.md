#### Necessary command
./setup.sh - Laravel project creation

----------

#### Necessary command
Conflig with jobs table in database. - Laravel 13 by default migrates a jobs table for queues. I renamed in 0001_01_01_000002_create_jobs_table.php jobs to queue_jobs (both up and down) and in config/queue.php\
'database' => [\
'driver' => 'database',\
'connection' => env('DB_QUEUE_CONNECTION'),\
'table' => env('DB_QUEUE_TABLE', 'queue_jobs'),

----------

#### Necessary command
make artisan cmd="migrate --seed" - Build schema and seed tables

----------

#### Dev command
make composer cmd="require barryvdh/laravel-debugbar --dev" - Install debugbar. To disable set at src/.env APP_DEGUB=false

----------

#### Necessary command
make npm cmd="install tailwindcss @tailwindcss/vite" - Install TailwindCSS

----------

#### Dev command
make npm cmd="run dev" - For running vite with terminal running

----------

#### Necessary command
make npm cmd="run build" - For running vite in background

----------

#### Dev command
make npm cmd="install -D @tailwindcss/forms" - Install TailwindCSS Form Plugin

----------

#### Dev command
make npm cmd="install alpinejs" - Install AlpineJS

----------

default user Apostolos Pes - apo@pes.gr password



