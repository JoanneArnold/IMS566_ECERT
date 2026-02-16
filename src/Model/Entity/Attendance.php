<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Attendance Entity
 *
 * @property int $id
 * @property int $registration_id
 * @property int $participant_id
 * @property int $recorded_by
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property string $status
 *
 * @property \App\Model\Entity\Registration[] $registrations
 */
class Attendance extends Entity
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
        'registration_id' => true,
        'participant_id' => true,
        'recorded_by' => true,
        'created' => true,
        'modified' => true,
        'status' => true,
        'registrations' => true,
    ];
}
