<?php

require_once 'purge_date.civix.php';

use CRM_PurgeDate_ExtensionUtil as E;

/**
 * Implements hook_civicrm_config().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_config/
 */
function purge_date_civicrm_config(&$config): void {
  _purge_date_civix_civicrm_config($config);
}

/**
 * Implements hook_civicrm_install().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_install
 */
function purge_date_civicrm_install(): void {
  _purge_date_civix_civicrm_install();
  CRM_Core_DAO::executeQuery('ALTER TABLE civicrm_mailing ADD COLUMN purge_date timestamp NULL DEFAULT NULL');
}

/**
 * Implements hook_civicrm_enable().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_enable
 */
function purge_date_civicrm_enable(): void {
  _purge_date_civix_civicrm_enable();
}
