<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Faker\Factory as FakerFactory;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker =  FakerFactory::create('ja_JP');
        $categoryIds = Category::pluck('id')->all();
        $tagIds = Tag::pluck('id')->all();

        for ($i = 0; $i <20; $i++) {
            $tel = preg_replace('/\D/', '', $faker->phoneNumber());
            $tel = substr($tel, 0, 11);
            if (strlen($tel) < 10) {
                $tel = '09012345678';
            }

            $contact = Contact::create([
                'category_id' => $faker->randomElement($categoryIds),
                'first_name' => $faker->firstName(),
                'last_name' => $faker->lastName(),
                'gender' => $faker->numberBetween(1, 3),
                'email' => $faker->unique()->safeEmail(),
                'tel' => $tel,
                'address' => $faker->prefecture() . $faker->city() . $faker->streetAddress(),
                'building' => $faker->boolean(60) ? $faker->secondaryAddress() : null,
                'detail' => mb_substr($faker->realText(100), 0, 120),
            ]);

            $attachCount = min($faker->numberBetween(1, 3), count($tagIds));
            $selectedTagIds = $faker->randomElements($tagIds, $attachCount);
            $contact->tags()->attach($selectedTagIds);
        }
        //
    }
}
