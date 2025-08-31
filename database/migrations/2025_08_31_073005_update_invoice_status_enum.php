<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up()
    {
        // Change enum to correct values
        DB::statement("ALTER TABLE invoices MODIFY status ENUM('paid','pending','overdue') DEFAULT 'pending'");
    }

    public function down()
    {
        // Rollback to previous (if it was unpaid)
        DB::statement("ALTER TABLE invoices MODIFY status ENUM('paid','unpaid','overdue') DEFAULT 'unpaid'");
    }
};
