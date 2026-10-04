<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('approved');
    }

    public function down(): void
    {
        // สามารถสร้างตารางคืนได้ถ้าต้องการ rollback
}
};
