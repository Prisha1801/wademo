<?php

namespace Modules\Referrals\Database\Seeds;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Modules\Referrals\Models\ReferralAccountTypes;

class ReferralAccountTypesSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        ReferralAccountTypes::create([
            'name' => 'Paypal',
            'logo' => 'img/paypal afiliado whatbox icon.svg',
            'description' => 'Colocar datos requeridos para recibir pago',
            'contains_email' => true,
        ]);

        ReferralAccountTypes::create([
            'name' => 'Cuenta Bancaria USA',
            'logo' => 'img/usa ico whatbox.svg',
            'description' => 'Colocar datos requeridos para recibir pago',
            'contains_name' => true,
            'contains_bank_name' => true,
            'contains_bank_number' => true,
            'contains_routing_number' => true,
        ]);

        ReferralAccountTypes::create([
            'name' => 'Cuenta Bancaria en República Dominicana',
            'logo' => 'img/republica dominicana bandera whatbox.svg',
            'description' => 'Colocar datos requeridos para recibir pago',
            'contains_name' => true,
            'contains_dni' => true,
            'contains_bank_name' => true,
            'contains_bank_number' => true,
        ]);

        Model::reguard();
    }
}
