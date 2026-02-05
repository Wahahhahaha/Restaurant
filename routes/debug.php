<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Since I cannot run artisan tinker, I will create a route or just use a temporary script if I could run php.
// But I can only edit files.
// So I will create a temporary route in web.php to dump the columns.

Route::get('/debug-db', function() {
    $columns = Schema::getColumnListing('user_vouchers');
    dd($columns);
});
