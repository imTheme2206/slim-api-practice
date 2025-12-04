<?php

declare(strict_types=1);

use Faker\Factory as FakerFactory;
use Phinx\Seed\AbstractSeed;

final class ProductSeeder extends AbstractSeed
{
    public function run(): void
    {
        $faker = FakerFactory::create();

        $table = $this->table('product');
        $table->truncate();

        $rows = [];
        for ($i = 0; $i < 10; $i++) {
            $rows[] = [
                'name' => $faker->unique()->words(3, true),
                'description' => $faker->sentence(8),
                'size' => $faker->numberBetween(1, 100),
                'created_at' => $faker->dateTimeThisYear()->format('Y-m-d H:i:s'),
            ];
        }

        $table->insert($rows)->save();
    }
}
