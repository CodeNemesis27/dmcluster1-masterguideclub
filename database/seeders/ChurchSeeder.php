<?php

namespace Database\Seeders;

use App\Models\Church;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChurchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $churches = [
            ['name' => 'Adams Center'],
            ['name' => 'Binowang'],
            ['name' => 'Buhangin Center'],
            ['name' => 'Bunawan'],
            ['name' => 'Callawa'],
            ['name' => 'Communal'],
            ['name' => 'Davao Central Church'],
            ['name' => 'English Congregation'],
            ['name' => 'Fil-Chinese Church'],
            ['name' => 'Indangan'],
            ['name' => 'Ipa Hills'],
            ['name' => 'Ipil Life Center'],
            ['name' => 'Kasilak'],
            ['name' => 'Lam`s Memorial'],
            ['name' => 'Maa'],
            ['name' => 'Madapo'],
            ['name' => 'Mandug'],
            ['name' => 'Matina Aplaya'],
            ['name' => 'Matina Pangi'],
            ['name' => 'Panacan'],
            ['name' => 'Riverdale'],
            ['name' => 'SIR'],
            ['name' => 'Talomo'],
            ['name' => 'Tautoan'],
            ['name' => 'Tibungco Proper'],
            ['name' => 'Tibungco Relocation'],
            ['name' => 'Veterans'],
        ];

        foreach ($churches as $church) {
            Church::updateOrCreate(
                ['name' => $church['name']],
                $church
            );
        }
    }
}
