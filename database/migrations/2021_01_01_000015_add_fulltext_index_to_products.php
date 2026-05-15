<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddFulltextIndexToProducts extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE products ADD FULLTEXT fulltext_name_desc_brand (name, description, brand)');
    }

    public function down()
    {
        DB::statement('ALTER TABLE products DROP INDEX fulltext_name_desc_brand');
    }
}
