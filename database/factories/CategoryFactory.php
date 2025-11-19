<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        return [
            // name zorunlu (NOT NULL) olduğu için bir kelime atayın
            'name' => $this->faker->unique()->word(),
            
            // color nullable olduğu için boş geçilebilir
            'color' => $this->faker->hexColor(),
            
            // DÜZELTME: Array to string conversion hatasını engeller
            // text() veya paragraph(1, true) kullanın, paragraphs() kullanmayın
            'description' => $this->faker->optional()->text(100), 
        ];
    }
}