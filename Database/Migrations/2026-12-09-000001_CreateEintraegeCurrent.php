<?php

namespace App\Database\Migrations;

use App\Database\EintraegeCurrentProjection;
use CodeIgniter\Database\Migration;
use RuntimeException;

class CreateEintraegeCurrent extends Migration
{
    public function up(): void
    {
        if ($this->db->DBDriver !== 'MySQLi') {
            throw new RuntimeException('The eintraege_current migration requires MySQL or MariaDB.');
        }

        if ($this->db->tableExists('eintraege_current')) {
            throw new RuntimeException('eintraege_current already exists; refusing to overwrite it.');
        }

        if (!$this->db->tableExists('eintraege')) {
            throw new RuntimeException('The eintraege table does not exist.');
        }
        $this->assertInnoDB('eintraege');
        $entryColumns = array_column($this->db->getFieldData('eintraege'), 'name');
        foreach (['id', 'date_created', 'created_by', 'deleted'] as $requiredColumn) {
            if (!in_array($requiredColumn, $entryColumns, true)) {
                throw new RuntimeException("Expected {$requiredColumn} column in eintraege.");
            }
        }

        foreach (EintraegeCurrentProjection::HISTORY_FIELDS as $field) {
            $table = 'eintraege_' . $field;
            if (!$this->db->tableExists($table)) {
                throw new RuntimeException("The {$table} table does not exist.");
            }
            $this->assertInnoDB($table);
            $columns = array_column($this->db->getFieldData($table), 'name');
            if (!in_array('id', $columns, true) || !in_array('id_eintrag', $columns, true) || !in_array('val', $columns, true)) {
                throw new RuntimeException("Expected id, id_eintrag and val columns in {$table}.");
            }
        }

        $sql = 'CREATE TABLE `eintraege_current` ENGINE=InnoDB AS '
            . EintraegeCurrentProjection::selectLatestValues();
        $this->db->query($sql);

        $this->db->query('ALTER TABLE `eintraege_current` ADD PRIMARY KEY (`id`)');
        $this->db->query('CREATE INDEX `idx_eintraege_current_deleted_id` ON `eintraege_current` (`deleted`, `id`)');
        $dateColumn = $this->indexColumn('datum', 'eintraege_datum', 10);
        $this->db->query("CREATE INDEX `idx_eintraege_current_deleted_datum_id` ON `eintraege_current` (`deleted`, {$dateColumn}, `id`)");
        foreach (['marketingkanal', 'angebotsstatus', 'auftrag', 'vermittler'] as $field) {
            $index = 'idx_eintraege_current_' . strtolower($field) . '_datum_id';
            $filterColumn = $this->indexColumn($field, 'eintraege_' . $field, 32);
            $this->db->query("CREATE INDEX `{$index}` ON `eintraege_current` (`deleted`, {$filterColumn}, {$dateColumn}, `id`)");
        }

        EintraegeCurrentProjection::installTriggers($this->db);
    }

    public function down(): void
    {
        EintraegeCurrentProjection::dropTriggers($this->db);
        $this->forge->dropTable('eintraege_current', true);
    }

    private function indexColumn(string $column, string $historyTable, int $prefixLength): string
    {
        foreach ($this->db->getFieldData($historyTable) as $field) {
            if ($field->name !== 'val') {
                continue;
            }

            $type = strtolower($field->type);
            $maxLength = (int)($field->max_length ?? 0);
            $prefixTypes = ['tinytext', 'text', 'mediumtext', 'longtext', 'tinyblob', 'blob', 'mediumblob', 'longblob'];
            if (in_array($type, $prefixTypes, true)
                || (in_array($type, ['char', 'varchar', 'binary', 'varbinary'], true) && $maxLength > $prefixLength)) {
                return "`{$column}`({$prefixLength})";
            }

            return "`{$column}`";
        }

        throw new RuntimeException("Could not find val column metadata for {$historyTable}.");
    }

    private function assertInnoDB(string $table): void
    {
        $row = $this->db->query(
            'SELECT LOWER(ENGINE) AS engine FROM information_schema.TABLES '
                . 'WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
            [$table]
        )->getRowArray();

        if (($row['engine'] ?? null) !== 'innodb') {
            throw new RuntimeException("The {$table} table must use InnoDB for transactional projection updates.");
        }
    }
}