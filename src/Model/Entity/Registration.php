<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Registration Entity
 *
 * @property int $id
 * @property int $participant_id
 * @property int $event_id
 * @property string $attendance
 * @property \Cake\I18n\Date $registered_date
 * @property string $type
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property string $status
 *
 * @property \App\Model\Entity\Participant $participant
 * @property \App\Model\Entity\Event $event
 */
class Registration extends Entity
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
        'participant_id' => true,
        'event_id' => true,
        'attendance' => true,
        'registered_date' => true,
        'type' => true,
        'created' => true,
        'modified' => true,
        'status' => true,
        'participant' => true,
        'event' => true,
    ];
}
