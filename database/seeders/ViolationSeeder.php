<?php

namespace Database\Seeders;

use App\Models\Violation;
use Illuminate\Database\Seeder;

class ViolationSeeder extends Seeder
{
    public function run(): void
    {
        $violations = [
            'Спам или введение в заблуждение',
            'Сцены насилия или жестокости',
            'Оскорбления или дискриминация',
            'Контент 18+',
            'Нарушение авторских прав',
            'Пропаганда запрещённых веществ или действий',
            'Другое',
        ];

        foreach ($violations as $name) {
            Violation::firstOrCreate([
                'violation_name' => $name,
            ]);
        }
    }
}
