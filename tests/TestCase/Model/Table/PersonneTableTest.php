<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PersonneTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PersonneTable Test Case
 */
class PersonneTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PersonneTable
     */
    protected $Personne;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Personne',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Personne') ? [] : ['className' => PersonneTable::class];
        $this->Personne = $this->getTableLocator()->get('Personne', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Personne);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\PersonneTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
