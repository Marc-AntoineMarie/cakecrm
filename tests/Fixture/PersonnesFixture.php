<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PersonnesFixture
 */
class PersonnesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'nom' => '',
                'prenom' => '',
                'biographie' => 'Lorem ipsum dolor sit amet',
                'date_de_naissance' => '2026-02-09',
            ],
        ];
        parent::init();
    }
}
