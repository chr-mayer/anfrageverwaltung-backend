<?php

namespace App\Database\Migrations;

use App\Database\EintraegeCurrentProjection;
use CodeIgniter\Database\Migration;
use RuntimeException;

class ReconcileEintraegeCurrent extends Migration
{
    public function up(): void
    {
        if ($this->db->DBDriver !== 'MySQLi') {
            throw new RuntimeException('The eintraege_current migration requires MySQL or MariaDB.');
        }

        if (!$this->db->tableExists('eintraege_current', false)) {
            throw new RuntimeException('The eintraege_current table does not exist; run its create migration first.');
        }
        if (!$this->db->tableExists('eintraege')) {
            throw new RuntimeException('The eintraege table does not exist.');
        }

        $projectionColumns = array_column($this->db->getFieldData('eintraege_current'), 'name');
        foreach (EintraegeCurrentProjection::projectionColumns() as $column) {
            if (!in_array($column, $projectionColumns, true)) {
                throw new RuntimeException("Expected {$column} column in eintraege_current.");
            }
        }

        foreach (array_merge(['eintraege', 'eintraege_current'], array_map(
            static fn($field) => 'eintraege_' . $field,
            EintraegeCurrentProjection::HISTORY_FIELDS
        )) as $table) {
            if (!$this->db->tableExists($table)) {
                throw new RuntimeException("The {$table} table does not exist.");
            }

            $engine = $this->db->query(
                'SELECT LOWER(ENGINE) AS engine FROM information_schema.TABLES '
                    . 'WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
                [$table]
            )->getRowArray();
            if (($engine['engine'] ?? null) !== 'innodb') {
                throw new RuntimeException("The {$table} table must use InnoDB for transactional projection updates.");
            }
        }

        EintraegeCurrentProjection::dropTriggers($this->db);

        $this->db->transBegin();
        $this->db->query('DELETE FROM `eintraege_current`');
        $columns = implode(', ', array_map(static fn($column) => '`' . $column . '`', EintraegeCurrentProjection::projectionColumns()));
        $this->db->query(
            'INSERT INTO `eintraege_current` (' . $columns . ') '
                . EintraegeCurrentProjection::selectLatestValues()
        );

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            throw new RuntimeException('Could not rebuild eintraege_current from the history tables.');
        }
        $this->db->transCommit();

        EintraegeCurrentProjection::installTriggers($this->db);
    }

    public function down(): void
    {
        EintraegeCurrentProjection::dropTriggers($this->db);
        EintraegeCurrentProjection::installTriggers($this->db, false);
    }
}