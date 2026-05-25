<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            'A Coruña', 'Albacete', 'Alicante', 'Almería', 'Ávila',
            'Badajoz', 'Barcelona', 'Bilbao', 'Burgos', 'Cáceres',
            'Cádiz', 'Castellón', 'Ceuta', 'Ciudad Real', 'Córdoba',
            'Cuenca', 'Gerona', 'Gijón', 'Granada', 'Guadalajara',
            'Huelva', 'Huesca', 'Jaén', 'Las Palmas', 'León',
            'Lérida', 'Logroño', 'Lugo', 'Madrid', 'Málaga',
            'Melilla', 'Murcia', 'Ourense', 'Oviedo', 'Palencia',
            'Palma de Mallorca', 'Pamplona', 'Pontevedra', 'Salamanca', 'San Sebastián',
            'Santa Cruz de Tenerife', 'Santander', 'Segovia', 'Sevilla', 'Soria',
            'Tarragona', 'Teruel', 'Toledo', 'Valencia', 'Valladolid',
            'Vitoria', 'Zamora', 'Zaragoza',
        ];

        foreach ($cities as $city) {
            Location::firstOrCreate(['name' => $city]);
        }
    }
}
