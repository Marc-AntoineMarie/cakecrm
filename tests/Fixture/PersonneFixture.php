<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PersonneFixture
 */
class PersonneFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'personne';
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
                'birth_date' => '2026-02-09',
                'created_at' => '2026-02-09 15:51:54',
                'updated_at' => '2026-02-09 15:51:54',
            ],
        ];
        parent::init();
    }
}
