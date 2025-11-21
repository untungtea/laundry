        Laravel Full Implementation (scaffold)
        -------------------------------------
        These files are meant to be copied into a fresh Laravel 10 project.
        Steps:
1. composer create-project laravel/laravel laundry
2. Copy the files from this folder into the project (routes/, app/Http/Controllers/, app/Models/, database/migrations/, resources/views/)
3. composer require spatie/laravel-permission barryvdh/laravel-dompdf maatwebsite/excel intervention/image guzzlehttp/guzzle
4. php artisan migrate
5. Set .env and run php artisan serve
