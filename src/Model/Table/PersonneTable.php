<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Personne Model
 *
 * @method \App\Model\Entity\Personne newEmptyEntity()
 * @method \App\Model\Entity\Personne newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Personne> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Personne get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Personne findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Personne patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Personne> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Personne|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Personne saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Personne>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Personne>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Personne>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Personne> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Personne>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Personne>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Personne>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Personne> deleteManyOrFail(iterable $entities, array $options = [])
 */
class PersonneTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('personne');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('nom')
            ->maxLength('nom', 50)
            ->allowEmptyString('nom');

        $validator
            ->scalar('prenom')
            ->maxLength('prenom', 50)
            ->allowEmptyString('prenom');

        $validator
            ->scalar('biographie')
            ->maxLength('biographie', 255)
            ->allowEmptyString('biographie');

        $validator
            ->date('birth_date')
            ->allowEmptyDate('birth_date');

        $validator
            ->dateTime('created_at')
            ->allowEmptyDateTime('created_at');

        $validator
            ->dateTime('updated_at')
            ->allowEmptyDateTime('updated_at');

        return $validator;
    }
}
