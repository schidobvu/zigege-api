<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class MalawiLocationsSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $rows = [];

        // 1. Default Country Scope
        $rows[] = [
            'slug' => 'mw-all',
            'name' => 'Malawi (All Regions)',
            'short_label' => 'Malawi',
            'kind' => 'all',
            'region' => null,
            'institution_type' => null,
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];

        // 2. Four Major Cities
        $cities = [
            ['slug' => 'city-lilongwe', 'name' => 'Lilongwe', 'region' => 'Central'],
            ['slug' => 'city-blantyre', 'name' => 'Blantyre', 'region' => 'Southern'],
            ['slug' => 'city-mzuzu', 'name' => 'Mzuzu', 'region' => 'Northern'],
            ['slug' => 'city-zomba', 'name' => 'Zomba', 'region' => 'Southern'],
        ];

        foreach ($cities as $i => $city) {
            $rows[] = [
                'slug' => $city['slug'],
                'name' => $city['name'],
                'short_label' => $city['name'],
                'kind' => 'city',
                'region' => $city['region'],
                'institution_type' => null,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 10 + $i,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // 3. All 28 Districts of Malawi
        $districts = [
            // Northern (6)
            ['Chitipa', 'Northern'],
            ['Karonga', 'Northern'],
            ['Likoma', 'Northern'],
            ['Mzimba', 'Northern'],
            ['Nkhata Bay', 'Northern'],
            ['Rumphi', 'Northern'],
            // Central (9)
            ['Dedza', 'Central'],
            ['Dowa', 'Central'],
            ['Kasungu', 'Central'],
            ['Lilongwe', 'Central'],
            ['Mchinji', 'Central'],
            ['Nkhotakota', 'Central'],
            ['Ntcheu', 'Central'],
            ['Ntchisi', 'Central'],
            ['Salima', 'Central'],
            // Southern (13)
            ['Balaka', 'Southern'],
            ['Blantyre', 'Southern'],
            ['Chikwawa', 'Southern'],
            ['Chiradzulu', 'Southern'],
            ['Machinga', 'Southern'],
            ['Mangochi', 'Southern'],
            ['Mulanje', 'Southern'],
            ['Mwanza', 'Southern'],
            ['Neno', 'Southern'],
            ['Nsanje', 'Southern'],
            ['Phalombe', 'Southern'],
            ['Thyolo', 'Southern'],
            ['Zomba', 'Southern'],
        ];

        foreach ($districts as $i => [$name, $region]) {
            $slug = 'dist-' . strtolower(str_replace(' ', '-', $name));
            $rows[] = [
                'slug' => $slug,
                'name' => $name,
                'short_label' => $name,
                'kind' => 'district',
                'region' => $region,
                'institution_type' => null,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 100 + $i,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // 4. Famous Public & Private Universities (NCHE Accredited)
        $universities = [
            // Public
            ['uni-unima', 'University of Malawi', 'UNIMA', 'Southern', 'public'],
            ['uni-mubas', 'Malawi University of Business and Applied Sciences', 'MUBAS', 'Southern', 'public'],
            ['uni-must', 'Malawi University of Science and Technology', 'MUST', 'Southern', 'public'],
            ['uni-kuhes', 'Kamuzu University of Health Sciences', 'KUHeS', 'Southern', 'public'],
            ['uni-luanar', 'Lilongwe University of Agriculture and Natural Resources', 'LUANAR', 'Central', 'public'],
            ['uni-mzuni', 'Mzuzu University', 'MZUNI', 'Northern', 'public'],
            ['uni-mca', 'Malawi College of Accountancy', 'MCA', 'Southern', 'public'],
            // Private
            ['uni-cunima', 'The Catholic University of Malawi', 'CUNIMA', 'Southern', 'private'],
            ['uni-unilia', 'University of Livingstonia', 'UNILIA', 'Northern', 'private'],
            ['uni-magu', 'Malawi Assemblies of God University', 'MAGU', 'Central', 'private'],
            ['uni-du', 'Daeyang University', 'Daeyang', 'Central', 'private'],
            ['uni-dmi', 'DMI St John the Baptist University', 'DMI', 'Southern', 'private'],
            ['uni-mau', 'Malawi Adventist University', 'MAU', 'Central', 'private'],
            ['uni-nkhuni', 'Nkhoma University', 'NKHUNI', 'Central', 'private'],
            ['uni-eu', 'Exploits University', 'Exploits', 'Central', 'private'],
            ['uni-abc', 'African Bible College', 'ABC', 'Central', 'private'],
            ['uni-biu', 'Blantyre International University', 'BIU', 'Southern', 'private'],
            ['uni-uum', 'Unicaf University Malawi', 'Unicaf', 'Central', 'private'],
        ];

        foreach ($universities as $i => [$slug, $name, $short, $region, $type]) {
            $rows[] = [
                'slug' => $slug,
                'name' => $name,
                'short_label' => $short,
                'kind' => 'campus',
                'region' => $region,
                'institution_type' => $type,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 200 + $i,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('match_scopes')->upsert(
            $rows,
            ['slug'],
            ['name', 'short_label', 'kind', 'region', 'institution_type', 'is_featured', 'is_active', 'sort_order', 'updated_at'],
        );
    }
}
