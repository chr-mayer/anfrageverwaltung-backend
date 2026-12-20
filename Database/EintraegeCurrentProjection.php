<?php

namespace App\Database;

class EintraegeCurrentProjection
{
    public const HISTORY_FIELDS = [
        'datum', 'uhrzeitAnfrage', 'uhrzeitBeantwortung', 'raus', 'anmerkung', 'kaeufer_vorh', 'marketingkanal',
        'vermittler', 'nachname', 'vorname', 'ort', 'plz', 'strasse_hausnr',
        'PREIS', 'email', 'telefon', 'termin', 'auftrag', 'notizVermerk',
        'nachruf', 'bfvb', 'angebotsstatus',
    ];

    public static function selectLatestValues(): string
    {
        $select = [
            'e.id',
            'e.date_created',
            'e.created_by',
            'e.deleted',
        ];
        $joins = [];

        foreach (self::HISTORY_FIELDS as $field) {
            $table = 'eintraege_' . $field;
            $latest = 'latest_' . strtolower($field);
            $history = 'history_' . strtolower($field);
            $select[] = "`{$history}`.`val` AS `{$field}`";
            $select[] = "`{$history}`.`id` AS `__latest_id_{$field}`";
            $joins[] = "LEFT JOIN (SELECT id_eintrag, MAX(id) AS last_id FROM `{$table}` GROUP BY id_eintrag) `{$latest}` ON `{$latest}`.id_eintrag = e.id";
            $joins[] = "LEFT JOIN `{$table}` `{$history}` ON `{$history}`.`id` = `{$latest}`.`last_id`";
        }

        return 'SELECT ' . implode(', ', $select)
            . ' FROM `eintraege` e '
            . implode(' ', $joins);
    }

    public static function projectionColumns(): array
    {
        $columns = ['id', 'date_created', 'created_by', 'deleted'];
        foreach (self::HISTORY_FIELDS as $field) {
            $columns[] = $field;
            $columns[] = '__latest_id_' . $field;
        }

        return $columns;
    }

    public static function dropTriggers($db): void
    {
        foreach ([
            'eintraege_current_after_insert',
            'eintraege_current_after_update',
            'eintraege_current_after_delete',
        ] as $trigger) {
            $db->query("DROP TRIGGER IF EXISTS `{$trigger}`");
        }

        foreach (self::HISTORY_FIELDS as $field) {
            $db->query('DROP TRIGGER IF EXISTS `eintraege_current_' . strtolower($field) . '_after_insert`');
        }
    }

    public static function installTriggers($db, bool $includeDelete = true): void
    {
        $db->query(<<<'SQL'
CREATE TRIGGER `eintraege_current_after_insert`
AFTER INSERT ON `eintraege`
FOR EACH ROW
INSERT INTO `eintraege_current` (`id`, `date_created`, `created_by`, `deleted`)
VALUES (NEW.`id`, NEW.`date_created`, NEW.`created_by`, NEW.`deleted`)
SQL);

        $db->query(<<<'SQL'
CREATE TRIGGER `eintraege_current_after_update`
AFTER UPDATE ON `eintraege`
FOR EACH ROW
UPDATE `eintraege_current`
SET `date_created` = NEW.`date_created`, `created_by` = NEW.`created_by`, `deleted` = NEW.`deleted`
WHERE `id` = NEW.`id`
SQL);

        if ($includeDelete) {
            $db->query(<<<'SQL'
CREATE TRIGGER `eintraege_current_after_delete`
AFTER DELETE ON `eintraege`
FOR EACH ROW
DELETE FROM `eintraege_current` WHERE `id` = OLD.`id`
SQL);
        }

        foreach (self::HISTORY_FIELDS as $field) {
            $table = 'eintraege_' . $field;
            $historyId = '__latest_id_' . $field;
            $trigger = 'eintraege_current_' . strtolower($field) . '_after_insert';
            $sql = "CREATE TRIGGER `{$trigger}` AFTER INSERT ON `{$table}` FOR EACH ROW "
                . "UPDATE `eintraege_current` SET `{$field}` = NEW.`val`, `{$historyId}` = NEW.`id` "
                . "WHERE `id` = NEW.`id_eintrag` AND NEW.`id` > COALESCE(`{$historyId}`, 0)";
            $db->query($sql);
        }
    }
}