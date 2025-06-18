    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        /**
         * Run the migrations.
         */
        public function up(): void
        {
            Schema::create('product', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('merchant_id')->nullable();
                $table->string('code');
                $table->string('name');
                $table->text('description');
                $table->decimal('price', 15, 2);
                $table->integer('stock');
                $table->string('unit');
                $table->text('image');
                $table->timestamps();
                $table->softDeletes();
                $table->foreign('merchant_id')->references('id')->on('merchant')->onDelete('cascade');
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('product');
        }
    };
