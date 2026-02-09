<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Personne Entity
 *
 * @property int $id
 * @property string|null $nom
 * @property string|null $prenom
 * @property string|null $biographie
 * @property \Cake\I18n\Date|null $date_de_naissance
 */
class Personne extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'nom' => true,
        'prenom' => true,
        'biographie' => true,
        'date_de_naissance' => true,
    ];
}
