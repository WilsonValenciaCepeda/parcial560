<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class NoteFactory extends Factory
{
    protected $model = Note::class;
    
    public function definition()
    {
        return [
            'title' => fake()->sentence(4),
            'content' => fake()->paragraphs(3, true),
            'is_public' => fake()->boolean(30), // 30% true
            'category_id' => Category::factory(),
        ];
    }
}
