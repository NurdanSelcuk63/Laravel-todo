<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Todo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\ToDoStatusEnum;
use App\Enums\ToDoPriotyEnum;

class TodoFactory extends Factory
{
    protected $model = Todo::class;

    public function definition(): array
    {
        return [
            // DÜZELTME: title zorunlu olduğu için bir değer atayın.
            'title' => $this->faker->sentence(5), 
            
            // description nullable olduğu için metin veya boş geçilebilir
            'description' => $this->faker->optional()->text(),
            
            // user_id zorunlu yabancı anahtar olduğu için User Factory'si ile ilişkilendirin
            'user_id' => User::factory(), 
            
            // category_id nullable yabancı anahtar olduğu için boş geçilebilir
            'category_id' => Category::factory(), 
            
            // Diğer zorunlu alanlar:
            'status' => $this->faker->randomElement(ToDoStatusEnum::cases()),
            'priority' => $this->faker->randomElement(ToDoPriotyEnum::cases()),
            'due_date' => $this->faker->dateTimeBetween('now', '+1 year'),
            'completed_at' => $this->faker->optional()->dateTime(),
            'is_starred' => $this->faker->boolean(),
        ];
    }
}