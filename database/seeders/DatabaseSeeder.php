<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Comment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ejecutar el seeder de Roles primero (para que existan los roles)
        $this->call(RoleSeeder::class);

        // 2. Crear usuario Admin principal
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com', // o usa el tuyo: admin@admin.com
            'password' => bcrypt('password123'),
        ]);
        
        $adminRole = Role::where('name', 'admin')->first();
        $admin->roles()->attach($adminRole);

        // 3. Crear 10 usuarios aleatorios
        $users = User::factory(10)->create();
        
        // Asignar rol de editor a 5 de ellos
        $editorRole = Role::where('name', 'editor')->first();
        $users->random(5)->each(function ($user) use ($editorRole) {
            $user->roles()->attach($editorRole);
        });

        // 4. Crear Categorías y Tags independientes
        $categories = Category::factory(5)->create();
        $tags = Tag::factory(10)->create();

        // 5. Crear 50 Posts
        Post::factory(50)->make()->each(function ($post) use ($users, $categories, $tags) {
            // Asignar autor y categoría aleatoria a cada post antes de guardarlo
            $post->user_id = $users->random()->id;
            $post->category_id = $categories->random()->id;
            $post->save();

            // Agregar entre 1 y 3 tags aleatorios a este post
            $post->tags()->attach($tags->random(rand(1, 3))->pluck('id')->toArray());

            // Agregar entre 0 y 5 comentarios aleatorios a este post
            Comment::factory(rand(0, 5))->create([
                'post_id' => $post->id,
                'user_id' => $users->random()->id
            ]);
        });
    }
}