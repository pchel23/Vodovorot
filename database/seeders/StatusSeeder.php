<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    public function run():void
    {
        $statuses =[
            ['status_name' => 'Активно'],
            ['status_name' => 'Заблокировано'],
            ['status_name' => 'На рассмотрении'],
            ['status_name' => 'Удалено админом'],
        ];

        foreach($statuses as $status){
            Status::firstOrCreate($status);
        }
    }
}
