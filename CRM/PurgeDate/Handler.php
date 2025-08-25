<?php
use CRM_PurgeDate_ExtensionUtil as E;
use Civi\Core\Service\AutoService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * @service purge_date.handler
 */
class CRM_PurgeDate_Handler extends AutoService implements EventSubscriberInterface {

  public static function getSubscribedEvents(): array {
    return [
      '&civi.entity.fields::Mailing' => 'onMailingFields',
    ];
  }

  public function onMailingFields(string $entity, array &$fields) {
    // This schema resembles the `approval_date` schema.
    $fields['purge_date'] = [
      'title' => ts('Auto-Purge Date'),
      'sql_type' => 'timestamp',
      'input_type' => 'Select Date',
      'description' => ts('Date/time when this mailing should be automatically deleted'),
      // ASIDE: Tried a couple variations of `add` but none seemed to work.
      // 'add' => NULL,
      // 'add' => CRM_Utils_System::version(),
      'default' => NULL,
      'input_attrs' => [
        'format_type' => 'activityDateTime',
      ],
    ];
  }

}
