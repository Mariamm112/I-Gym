<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Membership;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Coach;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer les rôles
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['description' => 'Administrateur']);
        $managerRole = Role::firstOrCreate(['name' => 'manager'], ['description' => 'Manager']);
        $coachRole = Role::firstOrCreate(['name' => 'coach'], ['description' => 'Coach']);
        $memberRole = Role::firstOrCreate(['name' => 'member'], ['description' => 'Adhérent']);

        // Créer l'administrateur
        $admin = User::firstOrCreate(
            ['email' => 'admin@igym.local'],
            [
                'firstname' => 'Admin',
                'lastname' => 'I-Gym',
                'phone' => '0600000000',
                'date_of_birth' => '1985-01-01',
                'gender' => 'other',
                'city' => 'Paris',
                'password' => Hash::make('password123'),
            ]
        );
        $admin->assignRole($adminRole);

        // Créer des coachs
        for ($i = 1; $i <= 3; $i++) {
            $coach = User::firstOrCreate(
                ['email' => "coach{$i}@igym.local"],
                [
                    'firstname' => "Coach",
                    'lastname' => "Name{$i}",
                    'phone' => "060000000{$i}",
                    'date_of_birth' => "198" . (5 + $i) . "-01-01",
                    'gender' => $i % 2 == 0 ? 'female' : 'male',
                    'city' => 'Paris',
                    'password' => Hash::make('password123'),
                ]
            );
            $coach->assignRole($coachRole);

            // Créer le profil coach
            Coach::firstOrCreate(
                ['user_id' => $coach->id],
                [
                    'specializations' => json_encode(['CrossFit', 'Cardio', 'Musculation']),
                    'bio' => "Coach expérimenté avec {5 + $i} ans d'expérience",
                    'experience_years' => 5 + $i,
                    'certifications' => json_encode(['CrossFit Level 1', 'Fitness']),
                    'hourly_rate' => 50 + ($i * 10),
                    'availability_status' => 'available',
                ]
            );
        }

        // Créer des adhérents
        for ($i = 1; $i <= 10; $i++) {
            $member = User::firstOrCreate(
                ['email' => "member{$i}@igym.local"],
                [
                    'firstname' => "Member",
                    'lastname' => "Name{$i}",
                    'phone' => "061000000{$i}",
                    'date_of_birth' => "199" . (0 + $i % 10) . "-01-01",
                    'gender' => $i % 2 == 0 ? 'female' : 'male',
                    'city' => 'Paris',
                    'address' => "{$i} Rue de Paris",
                    'postal_code' => '75001',
                    'country' => 'France',
                    'password' => Hash::make('password123'),
                ]
            );
            $member->assignRole($memberRole);

            // Créer un abonnement actif
            Membership::create([
                'user_id' => $member->id,
                'membership_type' => ['monthly', 'quarterly', 'annual', 'premium'][$i % 4],
                'start_date' => now()->subMonths(1),
                'end_date' => now()->addMonths(2),
                'status' => 'active',
                'auto_renew' => $i % 2 == 0,
                'price' => [49.99, 129.99, 449.99, 99.99][$i % 4],
            ]);
        }

        // Créer les catégories de cours
        $categories = [
            ['name' => 'CrossFit', 'description' => 'Entraînement fonctionnel intense', 'color' => '#00ff00'],
            ['name' => 'Yoga', 'description' => 'Relaxation et bien-être', 'color' => '#0099ff'],
            ['name' => 'Cardio', 'description' => 'Entraînement cardio-vasculaire', 'color' => '#ff6600'],
            ['name' => 'Musculation', 'description' => 'Renforcement musculaire', 'color' => '#ff3333'],
            ['name' => 'Coaching', 'description' => 'Coaching personnalisé', 'color' => '#ffff00'],
        ];

        foreach ($categories as $catData) {
            CourseCategory::firstOrCreate(['name' => $catData['name']], $catData);
        }

        // Créer les cours
        $courseNames = [
            'CrossFit Advanced' => ['CrossFit', 'advanced', 20],
            'CrossFit Beginner' => ['CrossFit', 'beginner', 15],
            'Yoga Relaxation' => ['Yoga', 'beginner', 12],
            'Cardio Intensive' => ['Cardio', 'intermediate', 25],
            'Muscle Building' => ['Musculation', 'intermediate', 18],
        ];

        $coaches = Coach::with('user')->take(3)->get();
        $coachIndex = 0;

        foreach ($courseNames as $courseName => $data) {
            $category = CourseCategory::where('name', $data[0])->first();
            $coach = $coaches[$coachIndex % count($coaches)];

            Course::firstOrCreate(
                ['name' => $courseName],
                [
                    'description' => "Description du cours {$courseName}",
                    'course_category_id' => $category->id,
                    'coach_id' => $coach->id,
                    'capacity' => $data[2],
                    'duration_minutes' => 60,
                    'difficulty_level' => $data[1],
                    'room' => 'Room ' . (++$coachIndex),
                    'is_active' => true,
                ]
            );
        }

        // Créer les produits
        $products = [
            ['name' => 'Protéines Whey', 'category' => 'Supplements', 'price' => 29.99, 'stock' => 50],
            ['name' => 'BCAA Powder', 'category' => 'Supplements', 'price' => 19.99, 'stock' => 35],
            ['name' => 'Barre Énergétique', 'category' => 'Food', 'price' => 2.99, 'stock' => 100],
            ['name' => 'Boisson Isotonique', 'category' => 'Drinks', 'price' => 3.99, 'stock' => 80],
            ['name' => 'T-Shirt I-Gym', 'category' => 'Merchandise', 'price' => 24.99, 'stock' => 40],
            ['name' => 'Serviette', 'category' => 'Merchandise', 'price' => 14.99, 'stock' => 25],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['name' => $product['name']],
                [
                    'description' => "Description pour {$product['name']}",
                    'category' => $product['category'],
                    'price' => $product['price'],
                    'stock_quantity' => $product['stock'],
                    'status' => $product['stock'] > 10 ? 'available' : 'low_stock',
                    'reorder_level' => 10,
                    'is_available' => true,
                ]
            );
        }
    }
}
