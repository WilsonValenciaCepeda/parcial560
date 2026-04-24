<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        $firstUser = $users->first();
        
        // Crear 15 notas
        Note::factory(15)->create()->each(function ($note) use ($users, $firstUser) {
            // Asignar owner (primer usuario)
            $note->users()->attach($firstUser->id, ['role' => 'owner']);
            
            // Compartir con 1-2 usuarios aleatorios (excluyendo owner)
            $otherUsers = $users->where('id', '!=', $firstUser->id);
            $randomUsers = $otherUsers->random(rand(1, min(2, $otherUsers->count())));
            
            foreach ($randomUsers as $user) {
                $role = rand(0, 1) ? 'editor' : 'viewer';
                $note->users()->attach($user->id, ['role' => $role]);
            }
        });
    }
}
