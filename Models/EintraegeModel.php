<?php

namespace App\Models;

use ArrayObject;
use CodeIgniter\Database\BaseResult;
use CodeIgniter\Database\Query;
use CodeIgniter\I18n\Time;
use CodeIgniter\Model;

class EintraegeModel extends Model

{
    protected $DBGroup = 'default';
    protected $table = 'eintraege';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    //protected $allowedFields = ['id_anbieter', 'id_projektstatus', 'plz_bvh', 'ort_bvh', 'deleted'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'timestamp';
    protected $createdField = 'date_created';
    //protected $updatedField = 'date_updated';

    // Validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    protected $columnNamesOfTableEintraege = [
        'datum', 'uhrzeitBeantwortung', 'uhrzeitAnfrage', 'raus', 'anmerkung', 'marketingkanal',
        'vermittler', 'nachname', 'vorname', 'PREIS', 'email',
        'telefon', 'auftrag', 'notizVermerk', 'nachruf', 'bfvb',
        'angebotsstatus', 'kaeufer_vorh', 'ort', 'plz', 'strasse_hausnr', 'termin'];

    public function getUserInfo($loginname)
    {
        $sql = "select loginname, vorname, nachname, email from frontend_users
where disabled = 0
and loginname = ?";

        $db = db_connect();
        $res = $db->query($sql, [$loginname]);
        return $res->getResultArray();
    }

    public function idEintragExists($id)
    {
        $sql = "select id from eintraege where id = ? and deleted = 0";
        $db = db_connect();
        $res = $db->query($sql, [(int)$id]);
        return sizeof($res->getResultArray()) > 0;
    }

    public function getAll()
    {
        $sql = "select e.id, e.date_created, frontend_users.loginname as created_by, 
e_datum_latest.val as datum, 
e_uhrzeitAnfrage_latest.val as uhrzeitAnfrage, 
e_uhrzeitBeantwortung_latest.val as uhrzeitBeantwortung, 
e_raus_latest.val as raus, 
e_anmerkung_latest.val as anmerkung, 
e_marketingkanal_latest.bezeichnung as marketingkanal, 
e_vermittler_latest.val as vermittler, 
e_nachname_latest.val as nachname,
e_vorname_latest.val as vorname, 
e_ort_latest.val as ort, 
e_plz_latest.val as plz, 
e_strasse_hausnr_latest.val as strasse_hausnr, 
e_PREIS_latest.val as PREIS, 
e_email_latest.val as email, 
e_telefon_latest.val as telefon, 
DATE_FORMAT(e_termin_latest.val, '%Y-%m-%d %H:%i') AS termin,
e_auftrag_latest.bezeichnung as auftrag,
e_notizVermerk_latest.val as notizVermerk, 
e_nachruf_latest.val as nachruf, 
e_bfvb_latest.val as bfvb, 
e_angebotsstatus_latest.id as angebotsstatus
from (eintraege e 
join frontend_users on frontend_users.id = e.created_by
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ek.id_eintrag, ek.val, ek.date_created, ek.created_by  FROM eintraege_uhrzeitAnfrage ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitAnfrage sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
) e_uhrzeitAnfrage_latest on e.id = e_uhrzeitAnfrage_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_uhrzeitBeantwortung et 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitBeantwortung sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_uhrzeitBeantwortung_latest on e.id = e_uhrzeitBeantwortung_latest.id_eintrag
LEFT join (
SELECT er.id_eintrag, er.val, er.date_created, er.created_by  FROM eintraege_raus er 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_raus sq 
    GROUP BY sq.id_eintrag) latest
ON er.id = latest.lastId
) e_raus_latest on e.id = e_raus_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ea.val, ea.date_created, ea.created_by  FROM eintraege_anmerkung ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId
) e_anmerkung_latest on e.id = e_anmerkung_latest.id_eintrag
LEFT join (
SELECT ew.id_eintrag, owzt.bezeichnung , ew.date_created, ew.created_by FROM eintraege_marketingkanal ew
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_marketingkanal sq 
    GROUP BY sq.id_eintrag) latest
ON ew.id = latest.lastId 
JOIN opt_marketingkanal owzt 
ON ew.val = owzt.id 
) e_marketingkanal_latest on e.id = e_marketingkanal_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachname en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_nachname_latest on e.id = e_nachname_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_vorname ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) e_vorname_latest on e.id = e_vorname_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_ort ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_ort sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) e_ort_latest on e.id = e_ort_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_plz ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_plz sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) e_plz_latest on e.id = e_plz_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_strasse_hausnr ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_strasse_hausnr sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) e_strasse_hausnr_latest on e.id = e_strasse_hausnr_latest.id_eintrag
LEFT join (
SELECT ep.id_eintrag, ep.val, ep.date_created, ep.created_by  FROM eintraege_PREIS ep
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_PREIS sq 
    GROUP BY sq.id_eintrag) latest
ON ep.id = latest.lastId
) e_PREIS_latest on e.id = e_PREIS_latest.id_eintrag
LEFT join (
SELECT ee.id_eintrag, ee.val, ee.date_created, ee.created_by  FROM eintraege_email ee
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_email sq 
    GROUP BY sq.id_eintrag) latest
ON ee.id = latest.lastId
) e_email_latest on e.id = e_email_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_telefon et
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_telefon_latest on e.id = e_telefon_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_termin et
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_termin sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_termin_latest on e.id = e_termin_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, oa.bezeichnung , ea.date_created, ea.created_by FROM eintraege_auftrag ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_auftrag sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
JOIN opt_auftrag oa
ON ea.val = oa.id 
) e_auftrag_latest on e.id = e_auftrag_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_notizVermerk en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_notizVermerk sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_notizVermerk_latest on e.id = e_notizVermerk_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachruf en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachruf sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_nachruf_latest on e.id = e_nachruf_latest.id_eintrag
LEFT join (
SELECT eb.id_eintrag, eb.val, eb.date_created, eb.created_by  FROM eintraege_bfvb eb
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_bfvb sq 
    GROUP BY sq.id_eintrag) latest
ON eb.id = latest.lastId
) e_bfvb_latest on e.id = e_bfvb_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ans.bezeichnung, ans.id, ea.date_created, ea.created_by FROM eintraege_angebotsstatus ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_angebotsstatus sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
JOIN opt_angebotsstatus ans
ON ea.val = ans.id 
) e_angebotsstatus_latest on e.id = e_angebotsstatus_latest.id_eintrag)
where e.deleted = 0
order by e.id asc";

        $db = db_connect();
        $res = $db->query($sql);
        return $res->getResultArray();
    }

    public function getAllSingle($id)
    {
        $id = (int)$id;
        $sql = "select e.id, e.date_created, frontend_users.loginname as created_by, 
e_datum_latest.val as datum, 
e_uhrzeitAnfrage_latest.val as uhrzeitAnfrage, 
e_uhrzeitBeantwortung_latest.val as uhrzeitBeantwortung, 
e_raus_latest.val as raus, 
e_anmerkung_latest.val as anmerkung, 
e_kaeufer_vorh_latest.val as kaeufer_vorh, 
e_marketingkanal_latest.bezeichnung as marketingkanal, 
e_vermittler_latest.val as vermittler, 
e_nachname_latest.val as nachname,
e_vorname_latest.val as vorname, 
e_ort_latest.val as ort, 
e_plz_latest.val as plz, 
e_strasse_hausnr_latest.val as strasse_hausnr, 
e_PREIS_latest.val as PREIS, 
e_email_latest.val as email, 
e_telefon_latest.val as telefon, 
e_termin_latest.val as termin, 
e_auftrag_latest.bezeichnung as auftrag,
e_notizVermerk_latest.val as notizVermerk, 
e_nachruf_latest.val as nachruf, 
e_bfvb_latest.val as bfvb, 
e_angebotsstatus_latest.id as angebotsstatus
from (eintraege e 
join frontend_users on frontend_users.id = e.created_by
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ek.id_eintrag, ek.val, ek.date_created, ek.created_by  FROM eintraege_uhrzeitAnfrage ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitAnfrage sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
) e_uhrzeitAnfrage_latest on e.id = e_uhrzeitAnfrage_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_uhrzeitBeantwortung et 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitBeantwortung sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_uhrzeitBeantwortung_latest on e.id = e_uhrzeitBeantwortung_latest.id_eintrag
LEFT join (
SELECT er.id_eintrag, er.val, er.date_created, er.created_by  FROM eintraege_raus er 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_raus sq 
    GROUP BY sq.id_eintrag) latest
ON er.id = latest.lastId
) e_raus_latest on e.id = e_raus_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ea.val, ea.date_created, ea.created_by  FROM eintraege_anmerkung ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId
) e_anmerkung_latest on e.id = e_anmerkung_latest.id_eintrag    
LEFT join (
SELECT ek.id_eintrag, ek.val, ek.date_created, ek.created_by  FROM eintraege_kaeufer_vorh ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_kaeufer_vorh sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
) e_kaeufer_vorh_latest on e.id = e_kaeufer_vorh_latest.id_eintrag       
LEFT join (
SELECT ew.id_eintrag, owzt.bezeichnung , ew.date_created, ew.created_by FROM eintraege_marketingkanal ew
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_marketingkanal sq 
    GROUP BY sq.id_eintrag) latest
ON ew.id = latest.lastId 
JOIN opt_marketingkanal owzt 
ON ew.val = owzt.id 
) e_marketingkanal_latest on e.id = e_marketingkanal_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachname en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_nachname_latest on e.id = e_nachname_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_vorname ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) e_vorname_latest on e.id = e_vorname_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_ort ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_ort sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) e_ort_latest on e.id = e_ort_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_plz ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_plz sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) e_plz_latest on e.id = e_plz_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_strasse_hausnr ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_strasse_hausnr sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) e_strasse_hausnr_latest on e.id = e_strasse_hausnr_latest.id_eintrag
LEFT join (
SELECT ep.id_eintrag, ep.val, ep.date_created, ep.created_by  FROM eintraege_PREIS ep
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_PREIS sq 
    GROUP BY sq.id_eintrag) latest
ON ep.id = latest.lastId
) e_PREIS_latest on e.id = e_PREIS_latest.id_eintrag
LEFT join (
SELECT ee.id_eintrag, ee.val, ee.date_created, ee.created_by  FROM eintraege_email ee
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_email sq 
    GROUP BY sq.id_eintrag) latest
ON ee.id = latest.lastId
) e_email_latest on e.id = e_email_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_telefon et
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_telefon_latest on e.id = e_telefon_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_termin et
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_termin sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_termin_latest on e.id = e_termin_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, oa.bezeichnung , ea.date_created, ea.created_by FROM eintraege_auftrag ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_auftrag sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
JOIN opt_auftrag oa
ON ea.val = oa.id 
) e_auftrag_latest on e.id = e_auftrag_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_notizVermerk en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_notizVermerk sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_notizVermerk_latest on e.id = e_notizVermerk_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachruf en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachruf sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_nachruf_latest on e.id = e_nachruf_latest.id_eintrag
LEFT join (
SELECT eb.id_eintrag, eb.val, eb.date_created, eb.created_by  FROM eintraege_bfvb eb
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_bfvb sq 
    GROUP BY sq.id_eintrag) latest
ON eb.id = latest.lastId
) e_bfvb_latest on e.id = e_bfvb_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ans.bezeichnung, ans.id, ea.date_created, ea.created_by FROM eintraege_angebotsstatus ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_angebotsstatus sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
JOIN opt_angebotsstatus ans
ON ea.val = ans.id 
) e_angebotsstatus_latest on e.id = e_angebotsstatus_latest.id_eintrag)
where e.deleted = 0
and e.id = $id";

        $db = db_connect();
        $res = $db->query($sql);
        return $res->getResultArray()[0];
    }

    public function getEntries($year, $month, $searchTerm, $plz, $ort, $optMarketingkanal, $optAngebotsstatus, $optAuftrag, $vermittler, $orderBy, $sortOrder, $pageSize, $cursor)
    {
        return $this->getEntriesFromCurrent($year, $month, $searchTerm, $plz, $ort, $optMarketingkanal, $optAngebotsstatus, $optAuftrag, $vermittler, $orderBy, $sortOrder, $pageSize, $cursor);
    }

    private function getEntriesFromCurrent($year, $month, $searchTerm, $plz, $ort, $optMarketingkanal, $optAngebotsstatus, $optAuftrag, $vermittler, $orderBy, $sortOrder, $pageSize, $cursor): array
    {
        $sortColumns = [
            'id' => 'ec.id',
            'datum' => 'ec.datum',
            'plz' => 'ec.plz',
            'ort' => 'ec.ort',
        ];
        if (!isset($sortColumns[$orderBy])) {
            throw new \InvalidArgumentException("Unsupported entry sort column: {$orderBy}");
        }
        $sortOrder = strtolower((string)$sortOrder) === 'asc' ? 'ASC' : 'DESC';
        $sortColumn = $sortColumns[$orderBy];
        $orderSql = "{$sortColumn} {$sortOrder}, ec.id {$sortOrder}";
        if ($orderBy === 'plz' || $orderBy === 'ort') {
            $orderSql = "CASE WHEN {$sortColumn} IS NULL OR OCTET_LENGTH({$sortColumn}) = 0 THEN 1 ELSE 0 END ASC, "
                . "{$sortColumn} {$sortOrder}, ec.id {$sortOrder}";
        }
        $pageSize = max(1, abs((int)$pageSize));

        $where = ['ec.deleted = 0', 'ec.__latest_id_datum > 0'];
        $filterParams = [];

        if ($year !== 'all') {
            $year = (int)$year;
            if ($year < 1 || $year > 9998) {
                $where[] = '1 = 0';
            } elseif ($month !== 'all') {
                $month = (int)$month;
                if (!checkdate($month, 1, $year)) {
                    $where[] = '1 = 0';
                } else {
                    $startDate = sprintf('%04d-%02d-01', $year, $month);
                    $endDate = (new \DateTimeImmutable($startDate))->modify('+1 month')->format('Y-m-d');
                    $where[] = 'ec.datum >= ? AND ec.datum < ?';
                    $filterParams[] = $startDate;
                    $filterParams[] = $endDate;
                }
            } else {
                $where[] = 'ec.datum >= ? AND ec.datum < ?';
                $filterParams[] = sprintf('%04d-01-01', $year);
                $filterParams[] = sprintf('%04d-01-01', $year + 1);
            }
        }

        foreach ([
            ['marketingkanal', $optMarketingkanal],
            ['angebotsstatus', $optAngebotsstatus],
            ['auftrag', $optAuftrag],
            ['vermittler', $vermittler],
        ] as [$column, $values]) {
            $values = is_array($values) ? array_values($values) : (empty($values) ? [] : [$values]);
            if ($values !== []) {
                $where[] = 'ec.`' . $column . '` IN (' . implode(',', array_fill(0, count($values), '?')) . ')';
                $filterParams = array_merge($filterParams, $values);
            }
        }

        foreach ([['plz', $plz], ['ort', $ort]] as [$column, $value]) {
            $value = is_scalar($value) ? trim((string)$value) : '';
            if ($value !== '') {
                $where[] = "ec.`{$column}` LIKE ? ESCAPE '!'";
                $filterParams[] = strtr($value, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            }
        }

        $searchTerm = trim((string)$searchTerm);
        if ($searchTerm !== '') {
            $searchColumns = [
                'anmerkung', 'nachname', 'vorname', 'email', 'telefon', 'notizVermerk',
                'nachruf', 'bfvb', 'ort', 'plz', 'strasse_hausnr',
            ];
            $where[] = '(' . implode(' OR ', array_map(static fn($column) => 'ec.`' . $column . '` LIKE ?', $searchColumns)) . ')';
            foreach ($searchColumns as $_) {
                $filterParams[] = '%' . $searchTerm . '%';
            }
        }

        $whereSql = ' WHERE ' . implode(' AND ', $where);
        $cursorSql = '';
        $cursorParams = [];
        $cursor = trim((string)$cursor);

        if ($cursor !== '') {
            $cursorId = 0;
            $cursorValue = null;
            $cursorIsNull = false;

            if ($orderBy === 'id') {
                $cursorId = abs((int)$cursor);
            } elseif (preg_match('/^n:(\d+)$/', $cursor, $parts)) {
                $cursorId = (int)$parts[1];
                $cursorIsNull = true;
            } elseif (preg_match('/^v:([A-Za-z0-9_-]*):(\d+)$/', $cursor, $parts)) {
                $cursorId = (int)$parts[2];
                $encodedValue = strtr($parts[1], '-_', '+/');
                $encodedValue .= str_repeat('=', (4 - strlen($encodedValue) % 4) % 4);
                $cursorValue = base64_decode($encodedValue, true);
                if ($cursorValue === false) {
                    $cursorId = 0;
                }
            } elseif (($separator = strrpos($cursor, '|')) !== false) {
                $cursorValue = substr($cursor, 0, $separator);
                $cursorId = abs((int)substr($cursor, $separator + 1));
                // Older clients represented NULL and the empty string identically.
                $cursorIsNull = $cursorValue === '';
            }

            if ($cursorId > 0) {
                if ($orderBy === 'id') {
                    $cursorSql = $sortOrder === 'DESC' ? ' AND ec.id < ?' : ' AND ec.id > ?';
                    $cursorParams[] = $cursorId;
                } elseif (($orderBy === 'plz' || $orderBy === 'ort') && ($cursorIsNull || $cursorValue === '')) {
                    $cursorOperator = $sortOrder === 'DESC' ? '<' : '>';
                    $cursorSql = " AND ({$sortColumn} IS NULL OR OCTET_LENGTH({$sortColumn}) = 0)"
                        . " AND ec.id {$cursorOperator} ?";
                    $cursorParams[] = $cursorId;
                } elseif ($orderBy === 'plz' || $orderBy === 'ort') {
                    $cursorOperator = $sortOrder === 'DESC' ? '<' : '>';
                    $cursorSql = " AND (({$sortColumn} IS NOT NULL AND OCTET_LENGTH({$sortColumn}) > 0"
                        . " AND ({$sortColumn} {$cursorOperator} ? OR ({$sortColumn} = ? AND ec.id {$cursorOperator} ?)))"
                        . " OR {$sortColumn} IS NULL OR OCTET_LENGTH({$sortColumn}) = 0)";
                    array_push($cursorParams, $cursorValue, $cursorValue, $cursorId);
                } elseif ($cursorIsNull) {
                    $cursorSql = $sortOrder === 'DESC'
                        ? " AND ({$sortColumn} IS NULL AND ec.id < ?)"
                        : " AND ({$sortColumn} IS NOT NULL OR ({$sortColumn} IS NULL AND ec.id > ?))";
                    $cursorParams[] = $cursorId;
                } elseif ($cursorValue !== null) {
                    if ($sortOrder === 'DESC') {
                        $cursorSql = " AND ({$sortColumn} < ? OR {$sortColumn} IS NULL OR ({$sortColumn} = ? AND ec.id < ?))";
                    } else {
                        $cursorSql = " AND ({$sortColumn} > ? OR ({$sortColumn} = ? AND ec.id > ?))";
                    }
                    array_push($cursorParams, $cursorValue, $cursorValue, $cursorId);
                }
            }
        }

        $db = db_connect();
        $countRow = $db->query(
            'SELECT COUNT(*) AS count FROM eintraege_current ec' . $whereSql,
            $filterParams
        )->getRowArray();
        $totalNumberOfRecords = (int)$countRow['count'];

        $sumRows = $db->query(
            'SELECT ansopt.id, SUM(ec.PREIS) AS summe '
                . 'FROM eintraege_current ec'
                . ' LEFT JOIN opt_angebotsstatus ansopt ON ansopt.id = ec.angebotsstatus'
                . $whereSql
                . ' GROUP BY ansopt.id ORDER BY ansopt.id',
            $filterParams
        )->getResultArray();

        $pageSql = "WITH page_ids AS (
            SELECT ec.id
            FROM eintraege_current ec{$whereSql}{$cursorSql}
            ORDER BY {$orderSql}
            LIMIT ?
        )
        SELECT ec.id, ec.date_created, u.loginname AS created_by, ec.datum, ec.uhrzeitAnfrage,
            ec.uhrzeitBeantwortung, ec.raus, ec.anmerkung, ec.kaeufer_vorh,
            wopt.id AS marketingkanal, wopt.bezeichnung AS marketingkanal_bezeichnung,
            ec.vermittler, mf.val AS vermittler_firma, mv.val AS vermittler_vorname,
            mn.val AS vermittler_nachname, ec.nachname, ec.vorname, ec.ort, ec.plz,
            ec.strasse_hausnr, ec.PREIS, ansopt.id AS angebotsstatus,
            ansopt.bezeichnung AS angebotsstatus_bezeichnung, ec.email, ec.telefon,
            DATE_FORMAT(ec.termin, '%Y-%m-%d %H:%i') AS termin,
            auopt.id AS auftrag, auopt.bezeichnung AS auftrag_bezeichnung,
            ec.notizVermerk, ec.nachruf, ec.bfvb
        FROM page_ids pi
        JOIN eintraege_current ec ON ec.id = pi.id
        JOIN frontend_users u ON u.id = ec.created_by
        LEFT JOIN opt_marketingkanal wopt ON wopt.id = ec.marketingkanal
        LEFT JOIN opt_angebotsstatus ansopt ON ansopt.id = ec.angebotsstatus
        LEFT JOIN opt_auftrag auopt ON auopt.id = ec.auftrag
        LEFT JOIN (SELECT val, MAX(id) AS last_id FROM vertriebspartner_kundennr GROUP BY val) mk
            ON mk.val = ec.vermittler
        LEFT JOIN vertriebspartner_kundennr mkdnr ON mkdnr.id = mk.last_id
        LEFT JOIN (SELECT id_eintrag, MAX(id) AS last_id FROM vertriebspartner_firma GROUP BY id_eintrag) l_mf
            ON l_mf.id_eintrag = mkdnr.id_eintrag
        LEFT JOIN vertriebspartner_firma mf ON mf.id = l_mf.last_id
        LEFT JOIN (SELECT id_eintrag, MAX(id) AS last_id FROM vertriebspartner_vorname GROUP BY id_eintrag) l_mv
            ON l_mv.id_eintrag = mkdnr.id_eintrag
        LEFT JOIN vertriebspartner_vorname mv ON mv.id = l_mv.last_id
        LEFT JOIN (SELECT id_eintrag, MAX(id) AS last_id FROM vertriebspartner_nachname GROUP BY id_eintrag) l_mn
            ON l_mn.id_eintrag = mkdnr.id_eintrag
        LEFT JOIN vertriebspartner_nachname mn ON mn.id = l_mn.last_id
        ORDER BY {$orderSql}";
        $pageRows = $db->query($pageSql, array_merge($filterParams, $cursorParams, [$pageSize + 1]))->getResultArray();

        $hasMore = count($pageRows) > $pageSize;
        if ($hasMore) {
            array_pop($pageRows);
        }

        foreach ($pageRows as &$row) {
            $row['weekOfYear'] = $row['datum'] === null ? null : $this->getWeekOfYear($row['datum']);
        }
        unset($row);

        $nextCursor = null;
        if ($hasMore && $pageRows !== []) {
            $lastRow = $pageRows[array_key_last($pageRows)];
            $lastId = (int)$lastRow['id'];
            if ($orderBy === 'id') {
                $nextCursor = (string)$lastId;
            } else {
                $lastValue = $lastRow[$orderBy];
                if ($lastValue === null) {
                    $nextCursor = 'n:' . $lastId;
                } else {
                    $encodedValue = rtrim(strtr(base64_encode((string)$lastValue), '+/', '-_'), '=');
                    $nextCursor = 'v:' . $encodedValue . ':' . $lastId;
                }
            }
        }

        return [
            'eintraege' => $pageRows,
            'next_cursor' => $nextCursor,
            'total_number_of_records' => $totalNumberOfRecords,
            'summen' => $sumRows,
        ];
    }

    private function getEntriesLegacy($year, $month, $searchTerm, $optMarketingkanal, $optAngebotsstatus, $optAuftrag, $vermittler, $orderBy, $sortOrder, $pageSize, $cursor)
    {
        $searchTerm = trim($searchTerm);
        $next_cursor = null;
        $querypart_cursor = '';
        $querypart_year_month = '';
        $querypart_marketingkanal = '';
        $querypart_angebotsstatus = '';
        $querypart_auftrag = '';
        $querypart_vermittler = '';
        $querypart_orderBy_sortOrder = '';
        $querypart_searchTerm = '';
        $searchParams = [];
        switch ($orderBy) {
            case 'id':
                $querypart_orderBy_sortOrder = " ORDER BY e.id $sortOrder ";
                $cursor = abs((int)$cursor);
                if ($cursor > 0 && $sortOrder == 'desc') {
                    $querypart_cursor = " and e.id < $cursor ";
                } else if ($cursor > 0 && $sortOrder == 'asc') {
                    $querypart_cursor = " and e.id > $cursor ";
                }
                break;
            case 'datum':
                $querypart_orderBy_sortOrder = " ORDER BY d.val $sortOrder , e.id $sortOrder ";
                if (!empty($cursor)) {
                    $cursorParts = explode("|", $cursor);
                    $cursorDatum = $cursorParts[0];
                    $cursorId = abs((int)$cursorParts[1]);
                    if ($sortOrder == 'desc') {
                        $querypart_cursor = " and ( d.val < \"$cursorDatum\" OR (d.val <= \"$cursorDatum\" and e.id < $cursorId) ) ";
                    } else if ($sortOrder == 'asc') {
                        $querypart_cursor = " and ( d.val > \"$cursorDatum\" OR (d.val >= \"$cursorDatum\" and e.id > $cursorId) ) ";
                    }
                } else {
                    $cursor = 0;
                }
                break;
            case 'plz':
                $querypart_orderBy_sortOrder = " ORDER BY plz.val $sortOrder , e.id $sortOrder ";
                if (!empty($cursor)) {
                    $cursorParts = explode("|", $cursor);
                    $cursorPlz = $cursorParts[0];
                    $cursorId = abs((int)$cursorParts[1]);
                    if ($sortOrder == 'desc') {
                        if ($cursorPlz == "") {
                            $querypart_cursor = " and (ep.val is null and e.id < $cursorId) ";
                        }
                        else  {
                            $querypart_cursor = " and ( (ep.val < \"$cursorPlz\" or ep.val is null) OR ((ep.val <= \"$cursorPlz\" or ep.val is null) and e.id < $cursorId) ) ";
                        }
                    } else if ($sortOrder == 'asc') {
                        if ($cursorPlz == "") {
                            $querypart_cursor = " and ( (ep.val is not null) OR (ep.val is null and e.id > $cursorId) ) ";
                        }
                        else {
                            $querypart_cursor = " and ( (ep.val > \"$cursorPlz\") OR (ep.val >= \"$cursorPlz\" and e.id > $cursorId) ) ";
                        }
                    }
                } else {
                    $cursor = 0;
                }
                break;
            case 'ort':
                $querypart_orderBy_sortOrder = " ORDER BY ort.val $sortOrder , e.id $sortOrder ";
                if (!empty($cursor)) {
                    $cursorParts = explode("|", $cursor);
                    $cursorOrt = $cursorParts[0];
                    $cursorId = abs((int)$cursorParts[1]);
                    if ($sortOrder == 'desc') {
                        if ($cursorOrt == "") {
                            $querypart_cursor = " and (eo.val is null and e.id < $cursorId) ";
                        }
                        else  {
                            $querypart_cursor = " and ( (eo.val < \"$cursorOrt\" or eo.val is null) OR ((eo.val <= \"$cursorOrt\" or eo.val is null) and e.id < $cursorId) ) ";
                        }
                    } else if ($sortOrder == 'asc') {
                        if ($cursorOrt == "") {
                            $querypart_cursor = " and ( (eo.val is not null) OR (eo.val is null and e.id > $cursorId) ) ";
                        }
                        else {
                            $querypart_cursor = " and ( (eo.val > \"$cursorOrt\") OR (eo.val >= \"$cursorOrt\" and e.id > $cursorId) ) ";
                        }
                    }
                } else {
                    $cursor = 0;
                }
                break;
            default:
                exit("orderBy $orderBy not supported");
                break;
        }

        $pageSize = abs((int)$pageSize);

        if ($year && $year != 'all' && $month != 'all') {
            $year = (int)$year;
            $month = (int)$month;
            $numberOfDaysInThisMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
            $querypart_year_month = " AND d.val BETWEEN '" . $year . "-" . $month . "-01' AND '" . $year . "-" . $month . "-" . $numberOfDaysInThisMonth . "' ";
        }
        if ($year && $year != 'all' && $month == 'all') {
            $year = (int)$year;
            $querypart_year_month = " AND d.val BETWEEN '" . $year . "-01-01' AND '" . $year . "-12-31' ";
        }

        $params_filter = [];
        if (!empty($optMarketingkanal)) {
            $placeholders = implode(',', array_fill(0, count($optMarketingkanal), '?'));
            $querypart_marketingkanal = " AND w.val IN ($placeholders) ";
            $params_filter = array_merge($params_filter, array_values($optMarketingkanal));
        }
        if (!empty($optAngebotsstatus)) {
            $placeholders = implode(',', array_fill(0, count($optAngebotsstatus), '?'));
            $querypart_angebotsstatus = " AND s.val IN ($placeholders) ";
            $params_filter = array_merge($params_filter, array_values($optAngebotsstatus));
        }
        if (!empty($optAuftrag)) {
            $placeholders = implode(',', array_fill(0, count($optAuftrag), '?'));
            $querypart_auftrag = " AND a.val IN ($placeholders) ";
            $params_filter = array_merge($params_filter, array_values($optAuftrag));
        }
        if (!empty($vermittler)) {
            $placeholders = implode(',', array_fill(0, count($vermittler), '?'));
            $querypart_vermittler = " AND efe.val IN ($placeholders) ";
            $params_filter = array_merge($params_filter, array_values($vermittler));
        }
        $querypart_limit = " LIMIT ? ";

        if (!empty($searchTerm)) {
            $querypart_searchTerm = "WHERE ( a2.val like ? OR n.val like ? OR v.val like ? OR em.val like ? OR t.val like ? OR nv.val like ? OR nr.val like ? OR b.val like ? OR ort.val like ? OR plz.val like ? OR strh.val like ? )";
            $searchParams = array_fill(0, 11, "%" . $searchTerm . "%");
        }

        $sql_common_cte_without_querypart_cursor = "
        WITH latest_datum AS (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_datum GROUP BY id_eintrag),
             latest_marketingkanal AS (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_marketingkanal GROUP BY id_eintrag),
             latest_angebotsstatus AS (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_angebotsstatus GROUP BY id_eintrag),
             latest_auftrag AS (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_auftrag GROUP BY id_eintrag),
             latest_vermittler AS (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_vermittler GROUP BY id_eintrag),
             latest_plz AS (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_plz GROUP BY id_eintrag),             
             latest_ort AS (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_ort GROUP BY id_eintrag),             
             filtered_eintraege AS (
               SELECT e.id
               FROM eintraege e
               JOIN latest_datum ld ON ld.id_eintrag = e.id
               JOIN eintraege_datum d ON d.id = ld.lastId
               $querypart_year_month
               LEFT JOIN latest_marketingkanal lw ON lw.id_eintrag = e.id
               LEFT JOIN eintraege_marketingkanal w ON w.id = lw.lastId
               LEFT JOIN latest_angebotsstatus ls ON ls.id_eintrag = e.id
               LEFT JOIN eintraege_angebotsstatus s ON s.id = ls.lastId
               LEFT JOIN latest_auftrag la ON la.id_eintrag = e.id
               LEFT JOIN eintraege_auftrag a ON a.id = la.lastId
               LEFT JOIN latest_vermittler lf ON lf.id_eintrag = e.id
               LEFT JOIN eintraege_vermittler efe ON efe.id = lf.lastId
               LEFT JOIN latest_plz lp ON lp.id_eintrag = e.id
               LEFT JOIN eintraege_plz ep ON ep.id = lp.lastId
               LEFT JOIN latest_ort lo ON lo.id_eintrag = e.id
               LEFT JOIN eintraege_ort eo ON eo.id = lo.lastId
               WHERE e.deleted = 0
               $querypart_marketingkanal
               $querypart_angebotsstatus
               $querypart_auftrag
               $querypart_vermittler
             )";

        $sql_common_cte_with_querypart_cursor = "
        WITH latest_datum AS (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_datum GROUP BY id_eintrag),
             latest_marketingkanal AS (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_marketingkanal GROUP BY id_eintrag),
             latest_angebotsstatus AS (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_angebotsstatus GROUP BY id_eintrag),
             latest_auftrag AS (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_auftrag GROUP BY id_eintrag),
             latest_vermittler AS (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_vermittler GROUP BY id_eintrag),
             latest_plz AS (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_plz GROUP BY id_eintrag),             
             latest_ort AS (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_ort GROUP BY id_eintrag),             
             filtered_eintraege AS (
               SELECT e.id
               FROM eintraege e
               JOIN latest_datum ld ON ld.id_eintrag = e.id
               JOIN eintraege_datum d ON d.id = ld.lastId
               $querypart_year_month
               LEFT JOIN latest_marketingkanal lw ON lw.id_eintrag = e.id
               LEFT JOIN eintraege_marketingkanal w ON w.id = lw.lastId
               LEFT JOIN latest_angebotsstatus ls ON ls.id_eintrag = e.id
               LEFT JOIN eintraege_angebotsstatus s ON s.id = ls.lastId
               LEFT JOIN latest_auftrag la ON la.id_eintrag = e.id
               LEFT JOIN eintraege_auftrag a ON a.id = la.lastId
               LEFT JOIN latest_vermittler lf ON lf.id_eintrag = e.id
               LEFT JOIN eintraege_vermittler efe ON efe.id = lf.lastId
               WHERE e.deleted = 0
               $querypart_marketingkanal
               $querypart_angebotsstatus
               $querypart_auftrag
               $querypart_vermittler
               $querypart_cursor
             )";

        $sql = $sql_common_cte_with_querypart_cursor . "
        SELECT
          e.id, e.date_created, u.loginname AS created_by, d.val AS datum, k.val AS uhrzeitAnfrage,
          uhrzeitBeantwortung.val AS uhrzeitBeantwortung, r.val AS raus, a2.val AS anmerkung, kv.val AS kaeufer_vorh,
          wopt.id AS marketingkanal, wopt.bezeichnung AS marketingkanal_bezeichnung,
          f.val AS vermittler, mf.val as vermittler_firma, mv.val as vermittler_vorname, mn.val as vermittler_nachname,
          n.val AS nachname, v.val AS vorname, ort.val AS ort, plz.val AS plz, strh.val AS strasse_hausnr,
          p.val AS PREIS, ansopt.id AS angebotsstatus, ansopt.bezeichnung AS angebotsstatus_bezeichnung,
          em.val AS email, t.val AS telefon, DATE_FORMAT(ter.val, '%Y-%m-%d %H:%i') AS termin,
          auopt.id AS auftrag, auopt.bezeichnung AS auftrag_bezeichnung,
          nv.val AS notizVermerk, nr.val AS nachruf, b.val AS bfvb
        FROM filtered_eintraege fe
        JOIN eintraege e ON e.id = fe.id
        JOIN frontend_users u ON u.id = e.created_by
        LEFT JOIN latest_datum l_d ON l_d.id_eintrag = e.id
        LEFT JOIN eintraege_datum d ON d.id = l_d.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_uhrzeitAnfrage GROUP BY id_eintrag) l_k ON l_k.id_eintrag = e.id
        LEFT JOIN eintraege_uhrzeitAnfrage k ON k.id = l_k.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_uhrzeitBeantwortung GROUP BY id_eintrag) l_uhrzeitBeantwortung ON l_uhrzeitBeantwortung.id_eintrag = e.id
        LEFT JOIN eintraege_uhrzeitBeantwortung uhrzeitBeantwortung ON uhrzeitBeantwortung.id = l_uhrzeitBeantwortung.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_raus GROUP BY id_eintrag) l_r ON l_r.id_eintrag = e.id
        LEFT JOIN eintraege_raus r ON r.id = l_r.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_anmerkung GROUP BY id_eintrag) l_a2 ON l_a2.id_eintrag = e.id
        LEFT JOIN eintraege_anmerkung a2 ON a2.id = l_a2.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_kaeufer_vorh GROUP BY id_eintrag) l_kv ON l_kv.id_eintrag = e.id
        LEFT JOIN eintraege_kaeufer_vorh kv ON kv.id = l_kv.lastId
        LEFT JOIN latest_marketingkanal l_w ON l_w.id_eintrag = e.id
        LEFT JOIN eintraege_marketingkanal w ON w.id = l_w.lastId
        LEFT JOIN opt_marketingkanal wopt ON w.val = wopt.id
        LEFT JOIN latest_vermittler l_f ON l_f.id_eintrag = e.id
        LEFT JOIN eintraege_vermittler f ON f.id = l_f.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_nachname GROUP BY id_eintrag) l_n ON l_n.id_eintrag = e.id
        LEFT JOIN eintraege_nachname n ON n.id = l_n.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_vorname GROUP BY id_eintrag) l_v ON l_v.id_eintrag = e.id
        LEFT JOIN eintraege_vorname v ON v.id = l_v.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_ort GROUP BY id_eintrag) l_ort ON l_ort.id_eintrag = e.id
        LEFT JOIN eintraege_ort ort ON ort.id = l_ort.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_plz GROUP BY id_eintrag) l_plz ON l_plz.id_eintrag = e.id
        LEFT JOIN eintraege_plz plz ON plz.id = l_plz.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_strasse_hausnr GROUP BY id_eintrag) l_strh ON l_strh.id_eintrag = e.id
        LEFT JOIN eintraege_strasse_hausnr strh ON strh.id = l_strh.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_PREIS GROUP BY id_eintrag) l_p ON l_p.id_eintrag = e.id
        LEFT JOIN eintraege_PREIS p ON p.id = l_p.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_email GROUP BY id_eintrag) l_em ON l_em.id_eintrag = e.id
        LEFT JOIN eintraege_email em ON em.id = l_em.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_telefon GROUP BY id_eintrag) l_t ON l_t.id_eintrag = e.id
        LEFT JOIN eintraege_telefon t ON t.id = l_t.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_termin GROUP BY id_eintrag) l_ter ON l_ter.id_eintrag = e.id
        LEFT JOIN eintraege_termin ter ON ter.id = l_ter.lastId
        LEFT JOIN latest_auftrag l_au ON l_au.id_eintrag = e.id
        LEFT JOIN eintraege_auftrag au ON au.id = l_au.lastId
        LEFT JOIN opt_auftrag auopt ON au.val = auopt.id
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_notizVermerk GROUP BY id_eintrag) l_nv ON l_nv.id_eintrag = e.id
        LEFT JOIN eintraege_notizVermerk nv ON nv.id = l_nv.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_nachruf GROUP BY id_eintrag) l_nr ON l_nr.id_eintrag = e.id
        LEFT JOIN eintraege_nachruf nr ON nr.id = l_nr.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_bfvb GROUP BY id_eintrag) l_b ON l_b.id_eintrag = e.id
        LEFT JOIN eintraege_bfvb b ON b.id = l_b.lastId
        LEFT JOIN latest_angebotsstatus l_ans ON l_ans.id_eintrag = e.id
        LEFT JOIN eintraege_angebotsstatus ans ON ans.id = l_ans.lastId
        LEFT JOIN opt_angebotsstatus ansopt ON ans.val = ansopt.id
        LEFT JOIN (SELECT val, MAX(id) as lastId FROM vertriebspartner_kundennr GROUP BY val) l_mkdnr ON l_mkdnr.val = f.val
        LEFT JOIN vertriebspartner_kundennr mkdnr ON mkdnr.id = l_mkdnr.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM vertriebspartner_firma GROUP BY id_eintrag) l_mf ON l_mf.id_eintrag = mkdnr.id_eintrag
        LEFT JOIN vertriebspartner_firma mf ON mf.id = l_mf.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM vertriebspartner_vorname GROUP BY id_eintrag) l_mv ON l_mv.id_eintrag = mkdnr.id_eintrag
        LEFT JOIN vertriebspartner_vorname mv ON mv.id = l_mv.lastId
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM vertriebspartner_nachname GROUP BY id_eintrag) l_mn ON l_mn.id_eintrag = mkdnr.id_eintrag
        LEFT JOIN vertriebspartner_nachname mn ON mn.id = l_mn.lastId
        $querypart_searchTerm 
        $querypart_orderBy_sortOrder
        $querypart_limit
        ";

        $sql_total_number_of_records = $sql_common_cte_without_querypart_cursor . "
        SELECT COUNT(e.id) AS count, MIN(e.id) AS min_id, MAX(e.id) AS max_id, 
        MIN(d.val) AS min_datum, MAX(d.val) AS max_datum, 
        MIN(p.val) AS min_plz, MAX(p.val) AS max_plz, 
        MIN(o.val) AS min_ort, MAX(o.val) AS max_ort
        FROM filtered_eintraege fe
        JOIN eintraege e ON e.id = fe.id
        LEFT JOIN latest_datum l_d ON l_d.id_eintrag = e.id
        LEFT JOIN eintraege_datum d ON d.id = l_d.lastId
        LEFT JOIN latest_plz l_p ON l_p.id_eintrag = e.id
        LEFT JOIN eintraege_plz p ON p.id = l_p.lastId
        LEFT JOIN latest_ort l_o ON l_o.id_eintrag = e.id
        LEFT JOIN eintraege_ort o ON o.id = l_o.lastId
        ";

        $sql_summen = $sql_common_cte_without_querypart_cursor . "
        SELECT ansopt.id, sum(p.val) as summe
        FROM filtered_eintraege fe
        JOIN eintraege e ON e.id = fe.id
        LEFT JOIN (SELECT id_eintrag, MAX(id) as lastId FROM eintraege_PREIS GROUP BY id_eintrag) l_p ON l_p.id_eintrag = e.id
        LEFT JOIN eintraege_PREIS p ON p.id = l_p.lastId
        LEFT JOIN latest_angebotsstatus l_ans ON l_ans.id_eintrag = e.id
        LEFT JOIN eintraege_angebotsstatus ans ON ans.id = l_ans.lastId
        LEFT JOIN opt_angebotsstatus ansopt ON ans.val = ansopt.id
        GROUP BY ansopt.id
        ORDER BY ansopt.id
        ";

        $db = db_connect();
        $res = $db->query($sql, array_merge($params_filter, $searchParams, [$pageSize]));
        $res_count = $db->query($sql_total_number_of_records, $params_filter);
        $countRow = $res_count->getRowArray();
        $total_number_of_records = (int)$countRow['count'];
        $min_id = (int)$countRow['min_id'];
        $max_id = (int)$countRow['max_id'];
        $min_datum = $countRow['min_datum'];
        $max_datum = $countRow['max_datum'];
        $min_plz = $countRow['min_plz'];
        $max_plz = $countRow['max_plz'];
        $min_ort = $countRow['min_ort'];
        $max_ort = $countRow['max_ort'];
        $res_summen = $db->query($sql_summen, $params_filter);

        $result_array = $res->getResultArray();
        foreach ($result_array as &$row) {
            $row['weekOfYear'] = $this->getWeekOfYear($row['datum']);
        }
        $numberOfResults = count($result_array);
        //$idOfFirstElement = (int)$result_array[0]['id'];
        if ($numberOfResults > 0) {
            $idOfLastElement = (int)$result_array[$numberOfResults - 1]['id'];
            $datumOfLastElement = $result_array[$numberOfResults - 1]['datum'];
            $plzOfLastElement = $result_array[$numberOfResults - 1]['plz'];
            $ortOfLastElement = $result_array[$numberOfResults - 1]['ort'];
        } else {
            $idOfLastElement = 0;
            $datumOfLastElement = "";
            $plzOfLastElement = "";
            $ortOfLastElement = "";
        }


        if ($cursor == 0 && $numberOfResults == $total_number_of_records) {
            $next_cursor = null;
        } else {
            switch ($orderBy) {
                case 'id':
                    switch ($sortOrder) {
                        case 'desc':
                            $next_cursor = $idOfLastElement == $min_id ? null : $idOfLastElement;
                            break;
                        case 'asc':
                            $next_cursor = $idOfLastElement == $max_id ? null : $idOfLastElement;
                            break;
                        default:
                            break;
                    }
                    break;
                case 'datum':
                    switch ($sortOrder) {
                        case 'desc':
                            if ($datumOfLastElement == $min_datum && $numberOfResults < $pageSize) {
                                $next_cursor = null;
                            } else {
                                $next_cursor = $datumOfLastElement . "|" . $idOfLastElement;
                            }
                            break;
                        case 'asc':
                            if ($datumOfLastElement == $max_datum && $numberOfResults < $pageSize) {
                                $next_cursor = null;
                            } else {
                                $next_cursor = $datumOfLastElement . "|" . $idOfLastElement;
                            }
                            break;
                        default:
                            break;
                    }
                    break;
                case 'plz':
                    switch ($sortOrder) {
                        case 'desc':
                            if ($plzOfLastElement == $min_plz && $numberOfResults < $pageSize) {
                                $next_cursor = null;
                            } else {
                                $next_cursor = $plzOfLastElement . "|" . $idOfLastElement;
                            }
                            break;
                        case 'asc':
                            if ($plzOfLastElement == $max_plz && $numberOfResults < $pageSize) {
                                $next_cursor = null;
                            } else {
                                $next_cursor = $plzOfLastElement . "|" . $idOfLastElement;
                            }
                            break;
                        default:
                            break;
                    }
                    break;
                case 'ort':
                    switch ($sortOrder) {
                        case 'desc':
                            if ($ortOfLastElement == $min_ort && $numberOfResults < $pageSize) {
                                $next_cursor = null;
                            } else {
                                $next_cursor = $ortOfLastElement . "|" . $idOfLastElement;
                            }
                            break;
                        case 'asc':
                            if ($ortOfLastElement == $max_ort && $numberOfResults < $pageSize) {
                                $next_cursor = null;
                            } else {
                                $next_cursor = $ortOfLastElement . "|" . $idOfLastElement;
                            }
                            break;
                        default:
                            break;
                    }
                    break;
                default:
                    break;
            }
        }

        return [
            'eintraege' => $result_array,
            'next_cursor' => $next_cursor,
            'total_number_of_records' => $total_number_of_records,
            'summen' => $res_summen->getResultArray(),
        ];
    }

    public function getOptionsAngebotsstatus()
    {
        $sql = "select id, bezeichnung from opt_angebotsstatus 
where deleted = 0
order by sortorder";

        $db = db_connect();
        $res = $db->query($sql);
        return $res->getResultArray();
    }

    public function getOptionsAuftrag()
    {
        $sql = "select id, bezeichnung from opt_auftrag 
where deleted = 0
order by sortorder";

        $db = db_connect();
        $res = $db->query($sql);
        return $res->getResultArray();
    }

    public function getOptionsMarketingkanal()
    {
        $sql = "select id, bezeichnung from opt_marketingkanal  
where deleted = 0
order by sortorder";

        $db = db_connect();
        $res = $db->query($sql);
        return $res->getResultArray();
    }

    public function getOptions()
    {
        $sql_optAngebotsstatus = "select id, bezeichnung from opt_angebotsstatus 
where deleted = 0
order by sortorder";

        $sql_optAuftrag = "select id, bezeichnung from opt_auftrag 
where deleted = 0
order by sortorder";

        $sql_optMarketingkanal = "select id, bezeichnung from opt_marketingkanal  
where deleted = 0
order by sortorder";

        $db = db_connect();
        $res_optAngebotsstatus = $db->query($sql_optAngebotsstatus);
        $res_optAuftrag = $db->query($sql_optAuftrag);
        $res_optMarketingkanal = $db->query($sql_optMarketingkanal);
        $res = array();
        $res['optAngebotsstatus'] = $res_optAngebotsstatus->getResultArray();
        $res['optAuftrag'] = $res_optAuftrag->getResultArray();
        $res['optMarketingkanal'] = $res_optMarketingkanal->getResultArray();
        return $res;
    }

    public function getColById($id, $colName)
    {
        if (!in_array($colName, $this->columnNamesOfTableEintraege)) {
            return [];
        }
        $tableName = "eintraege_" . $colName;
        $sql = "SELECT ek.val  FROM " . $tableName . " ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM " . $tableName . " sq
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?";

        $db = db_connect();
        $res = $db->query($sql, [(int)$id]);
        return $res->getResultArray();
    }

    public function getById($id)
    {
        $id = (int)$id;
        $db = db_connect();
        $sql_date_created = "select date_created from eintraege where id = $id";
        $date_created = $db->query($sql_date_created)->getResultArray()[0]['date_created'];

        $sql_select_row = "select e.id, e.date_created, frontend_users.loginname as created_by, 
e_datum_latest.val as datum, 
e_uhrzeitAnfrage_latest.val as uhrzeitAnfrage, 
e_uhrzeitBeantwortung_latest.val as uhrzeitBeantwortung, 
e_raus_latest.val as raus, 
e_kaeufer_vorh_latest.val as kaeufer_vorh, 
e_anmerkung_latest.val as anmerkung, 
e_marketingkanal_latest.val as marketingkanal, 
e_vermittler_latest.val as vermittler, 
e_nachname_latest.val as nachname,
e_vorname_latest.val as vorname, 
e_ort_latest.val as ort, 
e_plz_latest.val as plz, 
e_strasse_hausnr_latest.val as strasse_hausnr, 
e_PREIS_latest.val as PREIS, 
e_email_latest.val as email, 
e_telefon_latest.val as telefon, 
DATE_FORMAT(e_termin_latest.val, '%Y-%m-%d %H:%i:%s') AS termin,
e_auftrag_latest.val as auftrag,
e_notizVermerk_latest.val as notizVermerk, 
e_nachruf_latest.val as nachruf, 
e_bfvb_latest.val as bfvb, 
e_angebotsstatus_latest.val as angebotsstatus
from eintraege e 
join frontend_users on frontend_users.id = e.created_by
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) as e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ek.id_eintrag, ek.val, ek.date_created, ek.created_by  FROM eintraege_uhrzeitAnfrage ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitAnfrage sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
) as e_uhrzeitAnfrage_latest on e.id = e_uhrzeitAnfrage_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_uhrzeitBeantwortung et 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitBeantwortung sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) as e_uhrzeitBeantwortung_latest on e.id = e_uhrzeitBeantwortung_latest.id_eintrag
LEFT join (
SELECT er.id_eintrag, er.val, er.date_created, er.created_by  FROM eintraege_raus er 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_raus sq 
    GROUP BY sq.id_eintrag) latest
ON er.id = latest.lastId
) as e_raus_latest on e.id = e_raus_latest.id_eintrag
LEFT join (
SELECT er.id_eintrag, er.val, er.date_created, er.created_by  FROM eintraege_kaeufer_vorh er 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_kaeufer_vorh sq 
    GROUP BY sq.id_eintrag) latest
ON er.id = latest.lastId
) as e_kaeufer_vorh_latest on e.id = e_kaeufer_vorh_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ea.val, ea.date_created, ea.created_by  FROM eintraege_anmerkung ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId
) as e_anmerkung_latest on e.id = e_anmerkung_latest.id_eintrag
LEFT join (
SELECT ew.id_eintrag, ew.val , ew.date_created, ew.created_by FROM eintraege_marketingkanal ew
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_marketingkanal sq 
    GROUP BY sq.id_eintrag) latest
ON ew.id = latest.lastId
) as e_marketingkanal_latest on e.id = e_marketingkanal_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) as e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachname en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) as e_nachname_latest on e.id = e_nachname_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_vorname ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) as e_vorname_latest on e.id = e_vorname_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_ort ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_ort sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) as e_ort_latest on e.id = e_ort_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_plz ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_plz sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) as e_plz_latest on e.id = e_plz_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_strasse_hausnr ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_strasse_hausnr sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) as e_strasse_hausnr_latest on e.id = e_strasse_hausnr_latest.id_eintrag
LEFT join (
SELECT ep.id_eintrag, ep.val, ep.date_created, ep.created_by  FROM eintraege_PREIS ep
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_PREIS sq 
    GROUP BY sq.id_eintrag) latest
ON ep.id = latest.lastId
) as e_PREIS_latest on e.id = e_PREIS_latest.id_eintrag
LEFT join (
SELECT ee.id_eintrag, ee.val, ee.date_created, ee.created_by  FROM eintraege_email ee
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_email sq 
    GROUP BY sq.id_eintrag) latest
ON ee.id = latest.lastId
) as e_email_latest on e.id = e_email_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_telefon et
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) as e_telefon_latest on e.id = e_telefon_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_termin et
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_termin sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) as e_termin_latest on e.id = e_termin_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ea.val , ea.date_created, ea.created_by FROM eintraege_auftrag ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_auftrag sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
) as e_auftrag_latest on e.id = e_auftrag_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_notizVermerk en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_notizVermerk sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) as e_notizVermerk_latest on e.id = e_notizVermerk_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachruf en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachruf sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) as e_nachruf_latest on e.id = e_nachruf_latest.id_eintrag
LEFT join (
SELECT eb.id_eintrag, eb.val, eb.date_created, eb.created_by  FROM eintraege_bfvb eb
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_bfvb sq 
    GROUP BY sq.id_eintrag) latest
ON eb.id = latest.lastId
) as e_bfvb_latest on e.id = e_bfvb_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ea.val, ea.date_created, ea.created_by FROM eintraege_angebotsstatus ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_angebotsstatus sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
) as e_angebotsstatus_latest on e.id = e_angebotsstatus_latest.id_eintrag
where e.deleted = 0 and e.id= $id";
        $res_row = $db->query($sql_select_row);
        $resultRow = count($res_row->getResultArray()) > 0 ? $res_row->getResultArray()[0] : null;

        $sql_latest_changes = "select * from 
(select u.date_created, frontend_users.loginname as created_by, u.table_name from 
(SELECT ek.date_created, ek.created_by, 'datum' as table_name  FROM eintraege_datum ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'uhrzeitAnfrage' as table_name  FROM eintraege_uhrzeitAnfrage ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitAnfrage sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'uhrzeitBeantwortung' as table_name  FROM eintraege_uhrzeitBeantwortung ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitBeantwortung sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'CLraus' as table_name  FROM eintraege_raus ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_raus sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'anmerkung' as table_name  FROM eintraege_anmerkung ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'marketingkanal' as table_name  FROM eintraege_marketingkanal ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_marketingkanal sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'vermittler' as table_name  FROM eintraege_vermittler ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'nachname' as table_name  FROM eintraege_nachname ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'vorname' as table_name  FROM eintraege_vorname ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'PREIS' as table_name  FROM eintraege_PREIS ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_PREIS sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'email' as table_name  FROM eintraege_email ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_email sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'telefon' as table_name  FROM eintraege_telefon ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'auftrag' as table_name  FROM eintraege_auftrag ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_auftrag sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'notizVermerk' as table_name  FROM eintraege_notizVermerk ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_notizVermerk sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'nachruf' as table_name  FROM eintraege_nachruf ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachruf sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'bfvb' as table_name  FROM eintraege_bfvb ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_bfvb sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'angebotsstatus' as table_name  FROM eintraege_angebotsstatus ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_angebotsstatus sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'plz' as table_name  FROM eintraege_plz ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_plz sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'ort' as table_name  FROM eintraege_ort ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_ort sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'strasse_hausnr' as table_name  FROM eintraege_strasse_hausnr ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_strasse_hausnr sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'kaeufer_vorh' as table_name  FROM eintraege_kaeufer_vorh ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_kaeufer_vorh sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'termin' as table_name  FROM eintraege_termin ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_termin sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id) u 
join frontend_users on frontend_users.id = u.created_by) as jo
where jo.date_created = (
select max(jo.date_created) from (select u.date_created, frontend_users.loginname as created_by, u.table_name from 
(SELECT ek.date_created, ek.created_by, 'datum' as table_name  FROM eintraege_datum ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'uhrzeitAnfrage' as table_name  FROM eintraege_uhrzeitAnfrage ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitAnfrage sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'uhrzeitBeantwortung' as table_name  FROM eintraege_uhrzeitBeantwortung ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitBeantwortung sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'raus' as table_name  FROM eintraege_raus ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_raus sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'anmerkung' as table_name  FROM eintraege_anmerkung ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'marketingkanal' as table_name  FROM eintraege_marketingkanal ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_marketingkanal sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'vermittler' as table_name  FROM eintraege_vermittler ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'nachname' as table_name  FROM eintraege_nachname ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'vorname' as table_name  FROM eintraege_vorname ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'PREIS' as table_name  FROM eintraege_PREIS ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_PREIS sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'email' as table_name  FROM eintraege_email ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_email sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'telefon' as table_name  FROM eintraege_telefon ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'auftrag' as table_name  FROM eintraege_auftrag ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_auftrag sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'notizVermerk' as table_name  FROM eintraege_notizVermerk ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_notizVermerk sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'nachruf' as table_name  FROM eintraege_nachruf ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachruf sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'bfvb' as table_name  FROM eintraege_bfvb ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_bfvb sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'angebotsstatus' as table_name  FROM eintraege_angebotsstatus ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_angebotsstatus sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'plz' as table_name  FROM eintraege_plz ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_plz sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'ort' as table_name  FROM eintraege_ort ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_ort sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'strasse_hausnr' as table_name  FROM eintraege_strasse_hausnr ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_strasse_hausnr sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'kaeufer_vorh' as table_name  FROM eintraege_kaeufer_vorh ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_kaeufer_vorh sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id
UNION
SELECT ek.date_created, ek.created_by, 'termin' as table_name  FROM eintraege_termin ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_termin sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = $id) u
join frontend_users on frontend_users.id = u.created_by) as jo
)";
        $res_latest_changes = $db->query($sql_latest_changes);
        $latest_changes = $res_latest_changes->getResultArray();

        $dateOfLastChange = $latest_changes[0]['date_created'];
        $userOfLastChange = $latest_changes[0]['created_by'];
        $tablesOfLastChange = array_map(function ($o) {
            return $o['table_name'];
        }, $latest_changes);
        if ($dateOfLastChange == $date_created) {
            $lastChanges = null;
        } else {
            $lastChanges = new ArrayObject([
                'dateOfLastChange' => $dateOfLastChange,
                'userOfLastChange' => $userOfLastChange,
                'tablesOfLastChange' => $tablesOfLastChange
            ]);
        }

        return new ArrayObject([
            'resultRow' => $resultRow,
            'lastChanges' => $lastChanges
        ]);
    }

    /*public function getByIdDetailed($id)
    {
        $id = (int)$id;
        $sql_select_row = "select e.id, e.date_created, e.created_by,
e_datum_latest.val as datum, 
e_datum_latest.date_created as datum_date_created, e_datum_latest.created_by as datum_created_by, 
e_uhrzeitAnfrage_latest.val as uhrzeitAnfrage, 
e_uhrzeitAnfrage_latest.date_created as uhrzeitAnfrage_date_created ,e_uhrzeitAnfrage_latest.created_by as uhrzeitAnfrage_created_by, 
e_uhrzeitBeantwortung_latest.val as uhrzeitBeantwortung, 
e_uhrzeitBeantwortung_latest.date_created as uhrzeitBeantwortung_date_created, e_uhrzeitBeantwortung_latest.created_by as uhrzeitBeantwortung_created_by, 
e_raus_latest.val as raus, 
e_raus_latest.date_created as raus_date_created, e_raus_latest.created_by as raus_created_by, 
e_anmerkung_latest.val as anmerkung, 
e_anmerkung_latest.date_created as anmerkung_date_created, 
e_anmerkung_latest.created_by as anmerkung_created_by, 
e_marketingkanal_latest.val as marketingkanal, 
e_marketingkanal_latest.date_created as marketingkanal_date_created, 
e_marketingkanal_latest.created_by as marketingkanal_created_by,
e_vermittler_latest.val as vermittler, 
e_vermittler_latest.date_created as vermittler_date_created, 
e_vermittler_latest.created_by as vermittler_created_by, 
e_nachname_latest.val as nachname, 
e_nachname_latest.date_created as nachname_date_created, 
e_nachname_latest.created_by as nachname_created_by, 
e_vorname_latest.val as vorname, 
e_vorname_latest.date_created as vorname_date_created, 
e_vorname_latest.created_by as vorname_created_by, 
e_ort_latest.val as ort, 
e_ort_latest.date_created as ort_date_created, 
e_ort_latest.created_by as ort_created_by, 
e_plz_latest.val as plz, 
e_plz_latest.date_created as plz_date_created, 
e_plz_latest.created_by as plz_created_by, 
e_strasse_hausnr_latest.val as strasse_hausnr, 
e_strasse_hausnr_latest.date_created as strasse_hausnr_date_created, 
e_strasse_hausnr_latest.created_by as strasse_hausnr_created_by,
e_PREIS_latest.val as PREIS, 
e_PREIS_latest.date_created as PREIS_date_created, 
e_PREIS_latest.created_by as PREIS_created_by, 
e_email_latest.val as email, 
e_email_latest.date_created as email_date_created, e_email_latest.created_by as email_created_by, 
e_telefon_latest.val as telefon, 
e_telefon_latest.date_created as telefon_date_created, 
e_telefon_latest.created_by as telefon_created_by, 
DATE_FORMAT(e_termin_latest.val, '%Y-%m-%d %H:%i') AS termin,
e_termin_latest.date_created as termin_date_created, 
e_termin_latest.created_by as termin_created_by, 
e_auftrag_latest.val as auftrag, 
e_auftrag_latest.date_created as auftrag_date_created, 
e_auftrag_latest.created_by as auftrag_created_by, 
e_notizVermerk_latest.val as notizVermerk, 
e_notizVermerk_latest.date_created as notizVermerk_date_created, 
e_notizVermerk_latest.created_by as notizVermerk_created_by, 
e_nachruf_latest.val as nachruf, 
e_nachruf_latest.date_created as nachruf_date_created, 
e_nachruf_latest.created_by as nachruf_created_by, 
e_bfvb_latest.val as bfvb, 
e_bfvb_latest.date_created as bfvb_date_created, 
e_bfvb_latest.created_by as bfvb_created_by,
e_angebotsstatus_latest.val as angebotsstatus, 
e_angebotsstatus_latest.date_created as angebotsstatus_date_created, 
e_angebotsstatus_latest.created_by as angebotsstatus_created_by
from eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) as e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ek.id_eintrag, ek.val, ek.date_created, ek.created_by  FROM eintraege_uhrzeitAnfrage ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitAnfrage sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
) as e_uhrzeitAnfrage_latest on e.id = e_uhrzeitAnfrage_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_uhrzeitBeantwortung et 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitBeantwortung sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) as e_uhrzeitBeantwortung_latest on e.id = e_uhrzeitBeantwortung_latest.id_eintrag
LEFT join (
SELECT er.id_eintrag, er.val, er.date_created, er.created_by  FROM eintraege_raus er 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_raus sq 
    GROUP BY sq.id_eintrag) latest
ON er.id = latest.lastId
) as e_raus_latest on e.id = e_raus_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ea.val, ea.date_created, ea.created_by  FROM eintraege_anmerkung ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId
) as e_anmerkung_latest on e.id = e_anmerkung_latest.id_eintrag
LEFT join (
SELECT ew.id_eintrag, ew.val , ew.date_created, ew.created_by FROM eintraege_marketingkanal ew
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_marketingkanal sq 
    GROUP BY sq.id_eintrag) latest
ON ew.id = latest.lastId 
) as e_marketingkanal_latest on e.id = e_marketingkanal_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) as e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachname en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) as e_nachname_latest on e.id = e_nachname_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_vorname ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) as e_vorname_latest on e.id = e_vorname_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_ort ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_ort sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) as e_ort_latest on e.id = e_ort_latest.id_eintrag 
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_plz ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_plz sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) as e_plz_latest on e.id = e_plz_latest.id_eintrag 
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_strasse_hausnr ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_strasse_hausnr sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) as e_strasse_hausnr_latest on e.id = e_strasse_hausnr_latest.id_eintrag 
LEFT join (
SELECT ep.id_eintrag, ep.val, ep.date_created, ep.created_by  FROM eintraege_PREIS ep
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_PREIS sq 
    GROUP BY sq.id_eintrag) latest
ON ep.id = latest.lastId
) as e_PREIS_latest on e.id = e_PREIS_latest.id_eintrag
LEFT join (
SELECT ee.id_eintrag, ee.val, ee.date_created, ee.created_by  FROM eintraege_email ee
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_email sq 
    GROUP BY sq.id_eintrag) latest
ON ee.id = latest.lastId
) as e_email_latest on e.id = e_email_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_telefon et
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) as e_telefon_latest on e.id = e_telefon_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_termin et
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_termin sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) as e_termin_latest on e.id = e_termin_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ea.val , ea.date_created, ea.created_by FROM eintraege_auftrag ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_auftrag sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
) as e_auftrag_latest on e.id = e_auftrag_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_notizVermerk en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_notizVermerk sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) as e_notizVermerk_latest on e.id = e_notizVermerk_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachruf en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachruf sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) as e_nachruf_latest on e.id = e_nachruf_latest.id_eintrag
LEFT join (
SELECT eb.id_eintrag, eb.val, eb.date_created, eb.created_by  FROM eintraege_bfvb eb
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_bfvb sq 
    GROUP BY sq.id_eintrag) latest
ON eb.id = latest.lastId
) as e_bfvb_latest on e.id = e_bfvb_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ea.val, ea.date_created, ea.created_by FROM eintraege_angebotsstatus ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_angebotsstatus sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
) as e_angebotsstatus_latest on e.id = e_angebotsstatus_latest.id_eintrag
where e.deleted = 0 and e.id= $id";

        $db = db_connect();
        $res_row = $db->query($sql_select_row);
        $res_row_first_entry = $res_row->getResultArray()[0];

        $sql_latest_changes = "SELECT ek.date_created, ek.created_by, 'datum' as table_name  FROM eintraege_datum ek 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'uhrzeitAnfrage' as table_name  FROM eintraege_uhrzeitAnfrage ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitAnfrage sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'uhrzeitBeantwortung' as table_name  FROM eintraege_uhrzeitBeantwortung ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitBeantwortung sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'raus' as table_name  FROM eintraege_raus ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_raus sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'anmerkung' as table_name  FROM eintraege_anmerkung ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'marketingkanal' as table_name  FROM eintraege_marketingkanal ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_marketingkanal sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'vermittler' as table_name  FROM eintraege_vermittler ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'nachname' as table_name  FROM eintraege_nachname ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'vorname' as table_name  FROM eintraege_vorname ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'PREIS' as table_name  FROM eintraege_PREIS ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_PREIS sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'email' as table_name  FROM eintraege_email ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_email sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'telefon' as table_name  FROM eintraege_telefon ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'auftrag' as table_name  FROM eintraege_auftrag ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_auftrag sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'notizVermerk' as table_name  FROM eintraege_notizVermerk ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_notizVermerk sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'nachruf' as table_name  FROM eintraege_nachruf ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachruf sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
UNION
SELECT ek.date_created, ek.created_by, 'bfvb' as table_name  FROM eintraege_bfvb ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_bfvb sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag  = $id
order by date_created desc limit 1";
        $res_latest_changes = $db->query($sql_latest_changes);

        $res_row_first_entry["last_changed"] = $res_latest_changes->getResultArray()[0]["date_created"];
        $res_row_first_entry["last_changed_by"] = $res_latest_changes->getResultArray()[0]["created_by"];
        $res_row_first_entry["last_changed_column"] = $res_latest_changes->getResultArray()[0]["table_name"];

        return $res_row_first_entry;
    }*/

    public function editEintag($table, $id_eintrag, $newValue, $timestamp, $userId)
    {
        $allowedTables = array_map(fn($col) => 'eintraege_' . $col, $this->columnNamesOfTableEintraege);
        if (!in_array($table, $allowedTables)) {
            return false;
        }
        $sql = 'insert into ' . $table . ' (id_eintrag, val, date_created, created_by) values (?, ?, ?, ?)';
        $db = db_connect();
        $res = $db->query($sql, array($id_eintrag, $newValue, $timestamp, $userId));
        return $res;
    }

    public function addEntry($timestamp, $userId): int|string
    {
        $sql = 'insert into eintraege (date_created, created_by)
values (?, ?)';

        $db = db_connect();
        $res = $db->query($sql, array($timestamp, $userId));
        if ($res) {
            return $db->insertID();
        } else return "false";
    }

    public function getUserId($username): array
    {
        $sql = "select id from frontend_users where loginname = ? and disabled = 0";
        $db = db_connect();
        $res = $db->query($sql, [$username]);
        return $res->getResultArray();
    }

    public function getTotalNumberOfEntries(): array
    {
        $sql = "select max(id) as totalNumberOfEntries from eintraege";
        $db = db_connect();
        $res = $db->query($sql);
        return $res->getResultArray();
    }

    public function deleteEntry($id, $loginname): Query|bool|BaseResult
    {
        $timestamp = gmdate("Y-m-d H:i:s");
        $sql = "update eintraege
set deleted = 1, date_deleted = ?, deleted_by = (select id from frontend_users where loginname = ?) where id = ? and deleted = 0";
        $db = db_connect();
        $res = $db->query($sql, [$timestamp, $loginname, (int)$id]);
        return $res;
    }

    public function getSales1(): array
    {
        $sql = "select ROW_NUMBER() OVER () AS id, 
YEAR(all_entries.datum) as year, 
MONTH(all_entries.datum) as month, 
all_entries.id_angebotsstatus as id_angebotsstatus,
all_entries.bezeichnung_angebotsstatus as bezeichnung_angebotsstatus,  
SUM(all_entries.PREIS) as sum from
(
select e.id, e.date_created, e.created_by, 
e_datum_latest.val as datum, 
e_uhrzeitAnfrage_latest.val as uhrzeitAnfrage, 
e_uhrzeitBeantwortung_latest.val as uhrzeitBeantwortung, 
e_raus_latest.val as raus, 
e_anmerkung_latest.val as anmerkung, 
e_marketingkanal_latest.bezeichnung as marketingkanal, 
e_vermittler_latest.val as vermittler, 
e_nachname_latest.val as nachname,
e_vorname_latest.val as vorname, 
e_PREIS_latest.val as PREIS, 
e_email_latest.val as email, 
e_telefon_latest.val as telefon, 
e_auftrag_latest.bezeichnung as auftrag,
e_notizVermerk_latest.val as notizVermerk, 
e_nachruf_latest.val as nachruf, 
e_bfvb_latest.val as bfvb, 
e_angebotsstatus_latest.id as id_angebotsstatus, 
e_angebotsstatus_latest.bezeichnung as bezeichnung_angebotsstatus
from (
eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ek.id_eintrag, ek.val, ek.date_created, ek.created_by  FROM eintraege_uhrzeitAnfrage ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitAnfrage sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
) e_uhrzeitAnfrage_latest on e.id = e_uhrzeitAnfrage_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_uhrzeitBeantwortung et 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitBeantwortung sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_uhrzeitBeantwortung_latest on e.id = e_uhrzeitBeantwortung_latest.id_eintrag
LEFT join (
SELECT er.id_eintrag, er.val, er.date_created, er.created_by  FROM eintraege_raus er 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_raus sq 
    GROUP BY sq.id_eintrag) latest
ON er.id = latest.lastId
) e_raus_latest on e.id = e_raus_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ea.val, ea.date_created, ea.created_by  FROM eintraege_anmerkung ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId
) e_anmerkung_latest on e.id = e_anmerkung_latest.id_eintrag
LEFT join (
SELECT ew.id_eintrag, owzt.bezeichnung , ew.date_created, ew.created_by FROM eintraege_marketingkanal ew
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_marketingkanal sq 
    GROUP BY sq.id_eintrag) latest
ON ew.id = latest.lastId 
JOIN opt_marketingkanal owzt 
ON ew.val = owzt.id 
) e_marketingkanal_latest on e.id = e_marketingkanal_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachname en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_nachname_latest on e.id = e_nachname_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_vorname ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) e_vorname_latest on e.id = e_vorname_latest.id_eintrag
LEFT join (
SELECT ep.id_eintrag, ep.val, ep.date_created, ep.created_by  FROM eintraege_PREIS ep
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_PREIS sq 
    GROUP BY sq.id_eintrag) latest
ON ep.id = latest.lastId
) e_PREIS_latest on e.id = e_PREIS_latest.id_eintrag
LEFT join (
SELECT ee.id_eintrag, ee.val, ee.date_created, ee.created_by  FROM eintraege_email ee
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_email sq 
    GROUP BY sq.id_eintrag) latest
ON ee.id = latest.lastId
) e_email_latest on e.id = e_email_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_telefon et
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_telefon_latest on e.id = e_telefon_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, oa.bezeichnung , ea.date_created, ea.created_by FROM eintraege_auftrag ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_auftrag sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
JOIN opt_auftrag oa
ON ea.val = oa.id 
) e_auftrag_latest on e.id = e_auftrag_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_notizVermerk en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_notizVermerk sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_notizVermerk_latest on e.id = e_notizVermerk_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachruf en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachruf sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_nachruf_latest on e.id = e_nachruf_latest.id_eintrag
LEFT join (
SELECT eb.id_eintrag, eb.val, eb.date_created, eb.created_by  FROM eintraege_bfvb eb
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_bfvb sq 
    GROUP BY sq.id_eintrag) latest
ON eb.id = latest.lastId
) e_bfvb_latest on e.id = e_bfvb_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ans.bezeichnung, ans.id, ea.date_created, ea.created_by FROM eintraege_angebotsstatus ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_angebotsstatus sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
JOIN opt_angebotsstatus ans
ON ea.val = ans.id 
) e_angebotsstatus_latest on e.id = e_angebotsstatus_latest.id_eintrag
) 
where e.deleted = 0
) 
as all_entries
group by YEAR(all_entries.datum), MONTH(all_entries.datum), all_entries.id_angebotsstatus
order by YEAR(all_entries.datum), MONTH(all_entries.datum), all_entries.id_angebotsstatus";

        $db = db_connect();
        $res = $db->query($sql);
        return $res->getResultArray();
    }

    public function getSales2(): array
    {
        $sql = "select ROW_NUMBER() OVER () AS id, 
YEAR(all_entries.datum) as year, 
MONTH(all_entries.datum) as month, 
all_entries.id_angebotsstatus as id_angebotsstatus,
all_entries.bezeichnung_angebotsstatus as bezeichnung_angebotsstatus,  
SUM(all_entries.PREIS) as sum from
(
select e.id, e.date_created, e.created_by, 
e_datum_latest.val as datum, 
e_uhrzeitAnfrage_latest.val as uhrzeitAnfrage, 
e_uhrzeitBeantwortung_latest.val as uhrzeitBeantwortung, 
e_raus_latest.val as raus, 
e_anmerkung_latest.val as anmerkung, 
e_marketingkanal_latest.bezeichnung as marketingkanal, 
e_vermittler_latest.val as vermittler, 
e_nachname_latest.val as nachname,
e_vorname_latest.val as vorname, 
e_PREIS_latest.val as PREIS, 
e_email_latest.val as email, 
e_telefon_latest.val as telefon, 
e_auftrag_latest.bezeichnung as auftrag,
e_notizVermerk_latest.val as notizVermerk, 
e_nachruf_latest.val as nachruf, 
e_bfvb_latest.val as bfvb, 
e_angebotsstatus_latest.id as id_angebotsstatus, 
e_angebotsstatus_latest.bezeichnung as bezeichnung_angebotsstatus
from (
eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ek.id_eintrag, ek.val, ek.date_created, ek.created_by  FROM eintraege_uhrzeitAnfrage ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitAnfrage sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
) e_uhrzeitAnfrage_latest on e.id = e_uhrzeitAnfrage_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_uhrzeitBeantwortung et 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitBeantwortung sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_uhrzeitBeantwortung_latest on e.id = e_uhrzeitBeantwortung_latest.id_eintrag
LEFT join (
SELECT er.id_eintrag, er.val, er.date_created, er.created_by  FROM eintraege_raus er 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_raus sq 
    GROUP BY sq.id_eintrag) latest
ON er.id = latest.lastId
) e_raus_latest on e.id = e_raus_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ea.val, ea.date_created, ea.created_by  FROM eintraege_anmerkung ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId
) e_anmerkung_latest on e.id = e_anmerkung_latest.id_eintrag
LEFT join (
SELECT ew.id_eintrag, owzt.bezeichnung , ew.date_created, ew.created_by FROM eintraege_marketingkanal ew
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_marketingkanal sq 
    GROUP BY sq.id_eintrag) latest
ON ew.id = latest.lastId 
JOIN opt_marketingkanal owzt 
ON ew.val = owzt.id 
) e_marketingkanal_latest on e.id = e_marketingkanal_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachname en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_nachname_latest on e.id = e_nachname_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_vorname ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) e_vorname_latest on e.id = e_vorname_latest.id_eintrag
LEFT join (
SELECT ep.id_eintrag, ep.val, ep.date_created, ep.created_by  FROM eintraege_PREIS ep
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_PREIS sq 
    GROUP BY sq.id_eintrag) latest
ON ep.id = latest.lastId
) e_PREIS_latest on e.id = e_PREIS_latest.id_eintrag
LEFT join (
SELECT ee.id_eintrag, ee.val, ee.date_created, ee.created_by  FROM eintraege_email ee
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_email sq 
    GROUP BY sq.id_eintrag) latest
ON ee.id = latest.lastId
) e_email_latest on e.id = e_email_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_telefon et
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_telefon_latest on e.id = e_telefon_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, oa.bezeichnung , ea.date_created, ea.created_by FROM eintraege_auftrag ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_auftrag sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
JOIN opt_auftrag oa
ON ea.val = oa.id 
) e_auftrag_latest on e.id = e_auftrag_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_notizVermerk en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_notizVermerk sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_notizVermerk_latest on e.id = e_notizVermerk_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachruf en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachruf sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_nachruf_latest on e.id = e_nachruf_latest.id_eintrag
LEFT join (
SELECT eb.id_eintrag, eb.val, eb.date_created, eb.created_by  FROM eintraege_bfvb eb
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_bfvb sq 
    GROUP BY sq.id_eintrag) latest
ON eb.id = latest.lastId
) e_bfvb_latest on e.id = e_bfvb_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ans.bezeichnung, ans.id, ea.date_created, ea.created_by FROM eintraege_angebotsstatus ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_angebotsstatus sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
JOIN opt_angebotsstatus ans
ON ea.val = ans.id 
) e_angebotsstatus_latest on e.id = e_angebotsstatus_latest.id_eintrag
) 
where e.deleted = 0
) 
as all_entries
group by YEAR(all_entries.datum), MONTH(all_entries.datum), all_entries.id_angebotsstatus
order by YEAR(all_entries.datum), MONTH(all_entries.datum), all_entries.id_angebotsstatus";

        $db = db_connect();
        $res = $db->query($sql)->getResultArray();

        $jahre_und_monate = array_map(function ($item) {
            $strtotime = strtotime($item['year'] . "-" . $item['month']);
            return date('Y-m', $strtotime);
        }, $res);
        $min_date_year = date_format(date_create(min($jahre_und_monate)), "Y");
        $min_date_month = date_format(date_create(min($jahre_und_monate)), "n");
        $max_date_year = date_format(date_create(max($jahre_und_monate)), "Y");
        $max_date_month = date_format(date_create(max($jahre_und_monate)), "n");

        $ka_ges = 0.00;
        $angebot_ges = 0.00;
        $auftrag_ges = 0.00;
        $absage_ges = 0.00;
        $vertriebspartnerGutschein_ges = 0.00;
        $insgesamt_ges = 0.00;
        $id = 0;

        for ($y = $min_date_year; $y <= $max_date_year; $y++) {
            $start_month = ($y == $min_date_year) ? $min_date_month : "1";
            $end_month = ($y == $max_date_year) ? $max_date_month : "12";
            for ($m = $start_month; $m <= $end_month; $m++) {
                $id++;
                $jahr_monat = $y . "-" . $m;
                $jahr_monat_yyyy_mm = date('Y-m', strtotime($y . "-" . $m));
                $data = array_filter($res, function ($item) use ($jahr_monat) {
                    return $item['year'] . "-" . $item['month'] == $jahr_monat;
                });
                $data1 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "1";
                });
                $data2 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "2";
                });
                $data3 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "3";
                });
                $data4 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "4";
                });
                $data5 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "5";
                });
                reset($data1);

                $ka = (float)((count($data1) > 0) ? current($data1)['sum'] : 0);
                $angebot = (float)((count($data2) > 0) ? current($data2)['sum'] : 0);
                $auftrag = (float)((count($data3) > 0) ? current($data3)['sum'] : 0);
                $absage = (float)((count($data4) > 0) ? current($data4)['sum'] : 0);
                $vertriebspartnerGutschein = (float)((count($data5) > 0) ? current($data5)['sum'] : 0);
                $insgesamt = $ka + $angebot + $auftrag + $absage + $vertriebspartnerGutschein;
                $ka_ges = (float)$ka_ges + $ka;
                $angebot_ges = (float)$angebot_ges + $angebot;
                $auftrag_ges = (float)$auftrag_ges + $auftrag;
                $absage_ges = (float)$absage_ges + $absage;
                $vertriebspartnerGutschein_ges = (float)$vertriebspartnerGutschein_ges + $vertriebspartnerGutschein;
                $insgesamt_ges = (float)$insgesamt_ges + $insgesamt;

                $ka = number_format($ka, 2, ',', '.');
                $angebot = number_format($angebot, 2, ',', '.');
                $auftrag = number_format($auftrag, 2, ',', '.');
                $absage = number_format($absage, 2, ',', '.');
                $vertriebspartnerGutschein = number_format($vertriebspartnerGutschein, 2, ',', '.');
                $insgesamt = number_format($insgesamt, 2, ',', '.');

                $output[] = [
                    "id" => $id,
                    "jahr-monat" => $jahr_monat_yyyy_mm,
                    "ka" => $ka,
                    "angebot" => $angebot,
                    "auftrag" => $auftrag,
                    "absage" => $absage,
                    "vertriebspartner_gutschein" => $vertriebspartnerGutschein,
                    "insgesamt" => $insgesamt,
                ];
            }
        }
        $ka_ges = number_format($ka_ges, 2, ',', '.');
        $angebot_ges = number_format($angebot_ges, 2, ',', '.');
        $auftrag_ges = number_format($auftrag_ges, 2, ',', '.');
        $absage_ges = number_format($absage_ges, 2, ',', '.');
        $vertriebspartnerGutschein_ges = number_format($vertriebspartnerGutschein_ges, 2, ',', '.');
        $insgesamt_ges = number_format($insgesamt_ges, 2, ',', '.');
        $output[] = [
            "id" => $id + 1,
            "jahr-monat" => "Summen",
            "ka" => $ka_ges,
            "angebot" => $angebot_ges,
            "auftrag" => $auftrag_ges,
            "absage" => $absage_ges,
            "vertriebspartner_gutschein" => $vertriebspartnerGutschein_ges,
            "insgesamt" => $insgesamt_ges,
        ];

        return $output;
    }

    public function getSalesByOptionsAuftrag($optionsAuftrag = []): array
    {
        $querypart_abgefragte_auftraege = "";
        $params_filter = [];
        if (!empty($optionsAuftrag)) {
            $placeholders = implode(',', array_fill(0, count($optionsAuftrag), '?'));
            $querypart_abgefragte_auftraege = " and e_auftrag_latest.id IN ($placeholders)  ";
            $params_filter = array_merge($params_filter, array_values($optionsAuftrag));
        }
        $sql = "select ROW_NUMBER() OVER () AS id, 
YEAR(all_entries.datum) as year, 
MONTH(all_entries.datum) as month, 
all_entries.id_angebotsstatus as id_angebotsstatus,
all_entries.bezeichnung_angebotsstatus as bezeichnung_angebotsstatus,  
SUM(all_entries.PREIS) as sum from
(
select e.id, e.date_created, e.created_by, 
e_datum_latest.val as datum, 
e_uhrzeitAnfrage_latest.val as uhrzeitAnfrage, 
e_uhrzeitBeantwortung_latest.val as uhrzeitBeantwortung, 
e_raus_latest.val as raus, 
e_anmerkung_latest.val as anmerkung, 
e_marketingkanal_latest.bezeichnung as marketingkanal, 
e_vermittler_latest.val as vermittler, 
e_nachname_latest.val as nachname,
e_vorname_latest.val as vorname, 
e_PREIS_latest.val as PREIS, 
e_email_latest.val as email, 
e_telefon_latest.val as telefon,
e_notizVermerk_latest.val as notizVermerk, 
e_nachruf_latest.val as nachruf, 
e_bfvb_latest.val as bfvb, 
e_angebotsstatus_latest.id as id_angebotsstatus, 
e_angebotsstatus_latest.bezeichnung as bezeichnung_angebotsstatus, 
e_auftrag_latest.id as id_auftrag, 
e_auftrag_latest.bezeichnung as auftrag
from (
eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ek.id_eintrag, ek.val, ek.date_created, ek.created_by  FROM eintraege_uhrzeitAnfrage ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitAnfrage sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
) e_uhrzeitAnfrage_latest on e.id = e_uhrzeitAnfrage_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_uhrzeitBeantwortung et 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitBeantwortung sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_uhrzeitBeantwortung_latest on e.id = e_uhrzeitBeantwortung_latest.id_eintrag
LEFT join (
SELECT er.id_eintrag, er.val, er.date_created, er.created_by  FROM eintraege_raus er 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_raus sq 
    GROUP BY sq.id_eintrag) latest
ON er.id = latest.lastId
) e_raus_latest on e.id = e_raus_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ea.val, ea.date_created, ea.created_by  FROM eintraege_anmerkung ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId
) e_anmerkung_latest on e.id = e_anmerkung_latest.id_eintrag
LEFT join (
SELECT ew.id_eintrag, owzt.bezeichnung , ew.date_created, ew.created_by FROM eintraege_marketingkanal ew
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_marketingkanal sq 
    GROUP BY sq.id_eintrag) latest
ON ew.id = latest.lastId 
JOIN opt_marketingkanal owzt 
ON ew.val = owzt.id 
) e_marketingkanal_latest on e.id = e_marketingkanal_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachname en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_nachname_latest on e.id = e_nachname_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_vorname ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) e_vorname_latest on e.id = e_vorname_latest.id_eintrag
LEFT join (
SELECT ep.id_eintrag, ep.val, ep.date_created, ep.created_by  FROM eintraege_PREIS ep
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_PREIS sq 
    GROUP BY sq.id_eintrag) latest
ON ep.id = latest.lastId
) e_PREIS_latest on e.id = e_PREIS_latest.id_eintrag
LEFT join (
SELECT ee.id_eintrag, ee.val, ee.date_created, ee.created_by  FROM eintraege_email ee
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_email sq 
    GROUP BY sq.id_eintrag) latest
ON ee.id = latest.lastId
) e_email_latest on e.id = e_email_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_telefon et
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_telefon_latest on e.id = e_telefon_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_notizVermerk en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_notizVermerk sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_notizVermerk_latest on e.id = e_notizVermerk_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachruf en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachruf sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_nachruf_latest on e.id = e_nachruf_latest.id_eintrag
LEFT join (
SELECT eb.id_eintrag, eb.val, eb.date_created, eb.created_by  FROM eintraege_bfvb eb
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_bfvb sq 
    GROUP BY sq.id_eintrag) latest
ON eb.id = latest.lastId
) e_bfvb_latest on e.id = e_bfvb_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ans.bezeichnung, ans.id, ea.date_created, ea.created_by FROM eintraege_angebotsstatus ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_angebotsstatus sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
JOIN opt_angebotsstatus ans
ON ea.val = ans.id 
) e_angebotsstatus_latest on e.id = e_angebotsstatus_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, auf.bezeichnung, auf.id, ea.date_created, ea.created_by FROM eintraege_auftrag ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_auftrag sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
JOIN opt_auftrag auf
ON ea.val = auf.id 
) e_auftrag_latest on e.id = e_auftrag_latest.id_eintrag
) 
where e.deleted = 0
$querypart_abgefragte_auftraege
) 
as all_entries
group by YEAR(all_entries.datum), MONTH(all_entries.datum), all_entries.id_angebotsstatus
order by YEAR(all_entries.datum), MONTH(all_entries.datum), all_entries.id_angebotsstatus";

        $db = db_connect();
        $res = $db->query($sql, $params_filter)->getResultArray();

        $jahre_und_monate = array_map(function ($item) {
            $strtotime = strtotime($item['year'] . "-" . $item['month']);
            return date('Y-m', $strtotime);
        }, $res);
        $min_date_year = date_format(date_create(min($jahre_und_monate)), "Y");
        $min_date_month = date_format(date_create(min($jahre_und_monate)), "n");
        $max_date_year = date_format(date_create(max($jahre_und_monate)), "Y");
        $max_date_month = date_format(date_create(max($jahre_und_monate)), "n");

        $ka_ges = 0.00;
        $angebot_ges = 0.00;
        $auftrag_ges = 0.00;
        $absage_ges = 0.00;
        $vertriebspartnerGutschein_ges = 0.00;
        $insgesamt_ges = 0.00;
        $id = 0;

        for ($y = $min_date_year; $y <= $max_date_year; $y++) {
            $start_month = ($y == $min_date_year) ? $min_date_month : "1";
            $end_month = ($y == $max_date_year) ? $max_date_month : "12";
            for ($m = $start_month; $m <= $end_month; $m++) {
                $id++;
                $jahr_monat = $y . "-" . $m;
                $jahr_monat_yyyy_mm = date('Y-m', strtotime($y . "-" . $m));
                $data = array_filter($res, function ($item) use ($jahr_monat) {
                    return $item['year'] . "-" . $item['month'] == $jahr_monat;
                });
                $data1 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "1";
                });
                $data2 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "2";
                });
                $data3 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "3";
                });
                $data4 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "4";
                });
                $data5 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "5";
                });
                reset($data1);

                $ka = (float)((count($data1) > 0) ? current($data1)['sum'] : 0);
                $angebot = (float)((count($data2) > 0) ? current($data2)['sum'] : 0);
                $auftrag = (float)((count($data3) > 0) ? current($data3)['sum'] : 0);
                $absage = (float)((count($data4) > 0) ? current($data4)['sum'] : 0);
                $vertriebspartnerGutschein = (float)((count($data5) > 0) ? current($data5)['sum'] : 0);
                $insgesamt = $ka + $angebot + $auftrag + $absage + $vertriebspartnerGutschein;
                $ka_ges = (float)$ka_ges + $ka;
                $angebot_ges = (float)$angebot_ges + $angebot;
                $auftrag_ges = (float)$auftrag_ges + $auftrag;
                $absage_ges = (float)$absage_ges + $absage;
                $vertriebspartnerGutschein_ges = (float)$vertriebspartnerGutschein_ges + $vertriebspartnerGutschein;
                $insgesamt_ges = (float)$insgesamt_ges + $insgesamt;

                $ka = number_format($ka, 2, ',', '.');
                $angebot = number_format($angebot, 2, ',', '.');
                $auftrag = number_format($auftrag, 2, ',', '.');
                $absage = number_format($absage, 2, ',', '.');
                $vertriebspartnerGutschein = number_format($vertriebspartnerGutschein, 2, ',', '.');
                $insgesamt = number_format($insgesamt, 2, ',', '.');

                $output[] = [
                    "id" => $id,
                    "jahr-monat" => $jahr_monat_yyyy_mm,
                    "ka" => $ka,
                    "angebot" => $angebot,
                    "auftrag" => $auftrag,
                    "absage" => $absage,
                    "vertriebspartner_gutschein" => $vertriebspartnerGutschein,
                    "insgesamt" => $insgesamt,
                ];
            }
        }
        $ka_ges = number_format($ka_ges, 2, ',', '.');
        $angebot_ges = number_format($angebot_ges, 2, ',', '.');
        $auftrag_ges = number_format($auftrag_ges, 2, ',', '.');
        $absage_ges = number_format($absage_ges, 2, ',', '.');
        $vertriebspartnerGutschein_ges = number_format($vertriebspartnerGutschein_ges, 2, ',', '.');
        $insgesamt_ges = number_format($insgesamt_ges, 2, ',', '.');
        $output[] = [
            "id" => $id + 1,
            "jahr-monat" => "Summen",
            "ka" => $ka_ges,
            "angebot" => $angebot_ges,
            "auftrag" => $auftrag_ges,
            "absage" => $absage_ges,
            "vertriebspartner_gutschein" => $vertriebspartnerGutschein_ges,
            "insgesamt" => $insgesamt_ges,
        ];

        return $output;
    }

    public function getSalesByADMitarbeiter1($idADMitarbeiter): array
    {
        $idADMitarbeiter = (int)$idADMitarbeiter;
        $sql = "select 
        ROW_NUMBER() OVER () AS id, 
        YEAR(all_entries.datum) as year, 
        MONTH(all_entries.datum) as month, 
        all_entries.id_angebotsstatus as id_angebotsstatus,
        all_entries.bezeichnung_angebotsstatus as bezeichnung_angebotsstatus, 
        SUM(all_entries.PREIS) as sum from
(
select e.id, e.date_created, e.created_by, 
e_datum_latest.val as datum, 
e_uhrzeitAnfrage_latest.val as uhrzeitAnfrage, 
e_uhrzeitBeantwortung_latest.val as uhrzeitBeantwortung, 
e_raus_latest.val as raus, 
e_anmerkung_latest.val as anmerkung, 
e_marketingkanal_latest.bezeichnung as marketingkanal, 
e_vermittler_latest.val as vermittler, 
e_nachname_latest.val as nachname,
e_vorname_latest.val as vorname, 
e_PREIS_latest.val as PREIS, 
e_email_latest.val as email, 
e_telefon_latest.val as telefon, 
e_auftrag_latest.bezeichnung as auftrag,
e_notizVermerk_latest.val as notizVermerk, 
e_nachruf_latest.val as nachruf, 
e_bfvb_latest.val as bfvb, 
e_angebotsstatus_latest.id as id_angebotsstatus, 
e_angebotsstatus_latest.bezeichnung as bezeichnung_angebotsstatus
from (
eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ek.id_eintrag, ek.val, ek.date_created, ek.created_by  FROM eintraege_uhrzeitAnfrage ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitAnfrage sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
) e_uhrzeitAnfrage_latest on e.id = e_uhrzeitAnfrage_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_uhrzeitBeantwortung et 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitBeantwortung sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_uhrzeitBeantwortung_latest on e.id = e_uhrzeitBeantwortung_latest.id_eintrag
LEFT join (
SELECT er.id_eintrag, er.val, er.date_created, er.created_by  FROM eintraege_raus er 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_raus sq 
    GROUP BY sq.id_eintrag) latest
ON er.id = latest.lastId
) e_raus_latest on e.id = e_raus_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ea.val, ea.date_created, ea.created_by  FROM eintraege_anmerkung ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId
) e_anmerkung_latest on e.id = e_anmerkung_latest.id_eintrag
LEFT join (
SELECT ew.id_eintrag, owzt.bezeichnung , ew.date_created, ew.created_by FROM eintraege_marketingkanal ew
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_marketingkanal sq 
    GROUP BY sq.id_eintrag) latest
ON ew.id = latest.lastId 
JOIN opt_marketingkanal owzt 
ON ew.val = owzt.id 
) e_marketingkanal_latest on e.id = e_marketingkanal_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachname en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_nachname_latest on e.id = e_nachname_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_vorname ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) e_vorname_latest on e.id = e_vorname_latest.id_eintrag
LEFT join (
SELECT ep.id_eintrag, ep.val, ep.date_created, ep.created_by  FROM eintraege_PREIS ep
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_PREIS sq 
    GROUP BY sq.id_eintrag) latest
ON ep.id = latest.lastId
) e_PREIS_latest on e.id = e_PREIS_latest.id_eintrag
LEFT join (
SELECT ee.id_eintrag, ee.val, ee.date_created, ee.created_by  FROM eintraege_email ee
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_email sq 
    GROUP BY sq.id_eintrag) latest
ON ee.id = latest.lastId
) e_email_latest on e.id = e_email_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_telefon et
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_telefon_latest on e.id = e_telefon_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, oa.bezeichnung , ea.date_created, ea.created_by FROM eintraege_auftrag ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_auftrag sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
JOIN opt_auftrag oa
ON ea.val = oa.id 
) e_auftrag_latest on e.id = e_auftrag_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_notizVermerk en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_notizVermerk sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_notizVermerk_latest on e.id = e_notizVermerk_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachruf en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachruf sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_nachruf_latest on e.id = e_nachruf_latest.id_eintrag
LEFT join (
SELECT eb.id_eintrag, eb.val, eb.date_created, eb.created_by  FROM eintraege_bfvb eb
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_bfvb sq 
    GROUP BY sq.id_eintrag) latest
ON eb.id = latest.lastId
) e_bfvb_latest on e.id = e_bfvb_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ans.bezeichnung, ans.id, ea.date_created, ea.created_by FROM eintraege_angebotsstatus ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_angebotsstatus sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
JOIN opt_angebotsstatus ans
ON ea.val = ans.id 
) e_angebotsstatus_latest on e.id = e_angebotsstatus_latest.id_eintrag
) 
where e.deleted = 0
and e_vermittler_latest.val in 
(
select m_kundennr_latest.val as kundennr
from vertriebspartner m 
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_kundennr mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_kundennr sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_kundennr_latest on m.id = m_kundennr_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_firma mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_firma sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_firma_latest on m.id = m_firma_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_anrede mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_anrede sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_anrede_latest on m.id = m_anrede_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_titel_vor mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_titel_vor sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_titel_vor_latest on m.id = m_titel_vor_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_vorname mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_vorname_latest on m.id = m_vorname_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_nachname mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_nachname_latest on m.id = m_nachname_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_titel_nach mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_titel_nach sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_titel_nach_latest on m.id = m_titel_nach_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_strasse_hausnr mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_strasse_hausnr sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_strasse_hausnr_latest on m.id = m_strasse_hausnr_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_plz mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_plz sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_plz_latest on m.id = m_plz_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_ort mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_ort sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_ort_latest on m.id = m_ort_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_telefon mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_telefon_latest on m.id = m_telefon_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_email mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_email sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_email_latest on m.id = m_email_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_anmerkung mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_anmerkung_latest on m.id = m_anmerkung_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_vermittelt_von mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_vermittelt_von sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_vermittelt_von_latest on m.id = m_vermittelt_von_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_keine_werbung mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_keine_werbung sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_keine_werbung_latest on m.id = m_keine_werbung_latest.id_eintrag
where m.deleted = 0
and m_vermittelt_von_latest.val = $idADMitarbeiter
)
) 
as all_entries
group by YEAR(all_entries.datum), MONTH(all_entries.datum), all_entries.id_angebotsstatus
order by YEAR(all_entries.datum), MONTH(all_entries.datum), all_entries.id_angebotsstatus";

        $db = db_connect();
        $res = $db->query($sql)->getResultArray();
        return $res;
    }

    public function getSalesByADMitarbeiter2($idADMitarbeiter): array
    {
        $idADMitarbeiter = (int)$idADMitarbeiter;
        $sql = "select 
        ROW_NUMBER() OVER () AS id, 
        YEAR(all_entries.datum) as year, 
        MONTH(all_entries.datum) as month, 
        all_entries.id_angebotsstatus as id_angebotsstatus,
        all_entries.bezeichnung_angebotsstatus as bezeichnung_angebotsstatus, 
        SUM(all_entries.PREIS) as sum from
(
select e.id, e.date_created, e.created_by, 
e_datum_latest.val as datum, 
e_uhrzeitAnfrage_latest.val as uhrzeitAnfrage, 
e_uhrzeitBeantwortung_latest.val as uhrzeitBeantwortung, 
e_raus_latest.val as raus, 
e_anmerkung_latest.val as anmerkung, 
e_marketingkanal_latest.bezeichnung as marketingkanal, 
e_vermittler_latest.val as vermittler, 
e_nachname_latest.val as nachname,
e_vorname_latest.val as vorname, 
e_PREIS_latest.val as PREIS, 
e_email_latest.val as email, 
e_telefon_latest.val as telefon, 
e_auftrag_latest.bezeichnung as auftrag,
e_notizVermerk_latest.val as notizVermerk, 
e_nachruf_latest.val as nachruf, 
e_bfvb_latest.val as bfvb, 
e_angebotsstatus_latest.id as id_angebotsstatus, 
e_angebotsstatus_latest.bezeichnung as bezeichnung_angebotsstatus
from (
eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ek.id_eintrag, ek.val, ek.date_created, ek.created_by  FROM eintraege_uhrzeitAnfrage ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitAnfrage sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
) e_uhrzeitAnfrage_latest on e.id = e_uhrzeitAnfrage_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_uhrzeitBeantwortung et 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_uhrzeitBeantwortung sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_uhrzeitBeantwortung_latest on e.id = e_uhrzeitBeantwortung_latest.id_eintrag
LEFT join (
SELECT er.id_eintrag, er.val, er.date_created, er.created_by  FROM eintraege_raus er 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_raus sq 
    GROUP BY sq.id_eintrag) latest
ON er.id = latest.lastId
) e_raus_latest on e.id = e_raus_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ea.val, ea.date_created, ea.created_by  FROM eintraege_anmerkung ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId
) e_anmerkung_latest on e.id = e_anmerkung_latest.id_eintrag
LEFT join (
SELECT ew.id_eintrag, owzt.bezeichnung , ew.date_created, ew.created_by FROM eintraege_marketingkanal ew
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_marketingkanal sq 
    GROUP BY sq.id_eintrag) latest
ON ew.id = latest.lastId 
JOIN opt_marketingkanal owzt 
ON ew.val = owzt.id 
) e_marketingkanal_latest on e.id = e_marketingkanal_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachname en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_nachname_latest on e.id = e_nachname_latest.id_eintrag
LEFT join (
SELECT ev.id_eintrag, ev.val, ev.date_created, ev.created_by  FROM eintraege_vorname ev
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON ev.id = latest.lastId
) e_vorname_latest on e.id = e_vorname_latest.id_eintrag
LEFT join (
SELECT ep.id_eintrag, ep.val, ep.date_created, ep.created_by  FROM eintraege_PREIS ep
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_PREIS sq 
    GROUP BY sq.id_eintrag) latest
ON ep.id = latest.lastId
) e_PREIS_latest on e.id = e_PREIS_latest.id_eintrag
LEFT join (
SELECT ee.id_eintrag, ee.val, ee.date_created, ee.created_by  FROM eintraege_email ee
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_email sq 
    GROUP BY sq.id_eintrag) latest
ON ee.id = latest.lastId
) e_email_latest on e.id = e_email_latest.id_eintrag
LEFT join (
SELECT et.id_eintrag, et.val, et.date_created, et.created_by  FROM eintraege_telefon et
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON et.id = latest.lastId
) e_telefon_latest on e.id = e_telefon_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, oa.bezeichnung , ea.date_created, ea.created_by FROM eintraege_auftrag ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_auftrag sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
JOIN opt_auftrag oa
ON ea.val = oa.id 
) e_auftrag_latest on e.id = e_auftrag_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_notizVermerk en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_notizVermerk sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_notizVermerk_latest on e.id = e_notizVermerk_latest.id_eintrag
LEFT join (
SELECT en.id_eintrag, en.val, en.date_created, en.created_by  FROM eintraege_nachruf en
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_nachruf sq 
    GROUP BY sq.id_eintrag) latest
ON en.id = latest.lastId
) e_nachruf_latest on e.id = e_nachruf_latest.id_eintrag
LEFT join (
SELECT eb.id_eintrag, eb.val, eb.date_created, eb.created_by  FROM eintraege_bfvb eb
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_bfvb sq 
    GROUP BY sq.id_eintrag) latest
ON eb.id = latest.lastId
) e_bfvb_latest on e.id = e_bfvb_latest.id_eintrag
LEFT join (
SELECT ea.id_eintrag, ans.bezeichnung, ans.id, ea.date_created, ea.created_by FROM eintraege_angebotsstatus ea
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_angebotsstatus sq 
    GROUP BY sq.id_eintrag) latest
ON ea.id = latest.lastId 
JOIN opt_angebotsstatus ans
ON ea.val = ans.id 
) e_angebotsstatus_latest on e.id = e_angebotsstatus_latest.id_eintrag
) 
where e.deleted = 0
and e_vermittler_latest.val in 
(
select m_kundennr_latest.val as kundennr
from vertriebspartner m 
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_kundennr mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_kundennr sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_kundennr_latest on m.id = m_kundennr_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_firma mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_firma sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_firma_latest on m.id = m_firma_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_anrede mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_anrede sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_anrede_latest on m.id = m_anrede_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_titel_vor mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_titel_vor sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_titel_vor_latest on m.id = m_titel_vor_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_vorname mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_vorname_latest on m.id = m_vorname_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_nachname mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_nachname_latest on m.id = m_nachname_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_titel_nach mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_titel_nach sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_titel_nach_latest on m.id = m_titel_nach_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_strasse_hausnr mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_strasse_hausnr sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_strasse_hausnr_latest on m.id = m_strasse_hausnr_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_plz mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_plz sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_plz_latest on m.id = m_plz_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_ort mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_ort sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_ort_latest on m.id = m_ort_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_telefon mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_telefon_latest on m.id = m_telefon_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_email mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_email sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_email_latest on m.id = m_email_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_anmerkung mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_anmerkung_latest on m.id = m_anmerkung_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_vermittelt_von mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_vermittelt_von sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_vermittelt_von_latest on m.id = m_vermittelt_von_latest.id_eintrag
LEFT join (
SELECT mk.id_eintrag, mk.val, mk.date_created, mk.created_by  FROM vertriebspartner_keine_werbung mk 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_keine_werbung sq 
    GROUP BY sq.id_eintrag) latest
ON mk.id = latest.lastId
) m_keine_werbung_latest on m.id = m_keine_werbung_latest.id_eintrag
where m.deleted = 0
and m_vermittelt_von_latest.val = $idADMitarbeiter
)
) 
as all_entries
group by YEAR(all_entries.datum), MONTH(all_entries.datum), all_entries.id_angebotsstatus
order by YEAR(all_entries.datum), MONTH(all_entries.datum), all_entries.id_angebotsstatus";

        $db = db_connect();
        $res = $db->query($sql)->getResultArray();

        $jahre_und_monate = array_map(function ($item) {
            $strtotime = strtotime($item['year'] . "-" . $item['month']);
            return date('Y-m', $strtotime);
        }, $res);
        $min_date_year = date_format(date_create(min($jahre_und_monate)), "Y");
        $min_date_month = date_format(date_create(min($jahre_und_monate)), "n");
        $max_date_year = date_format(date_create(max($jahre_und_monate)), "Y");
        $max_date_month = date_format(date_create(max($jahre_und_monate)), "n");

        $ka_ges = 0.00;
        $angebot_ges = 0.00;
        $auftrag_ges = 0.00;
        $absage_ges = 0.00;
        $vertriebspartnerGutschein_ges = 0.00;
        $insgesamt_ges = 0.00;
        $id = 0;

        for ($y = $min_date_year; $y <= $max_date_year; $y++) {
            $start_month = ($y == $min_date_year) ? $min_date_month : "1";
            $end_month = ($y == $max_date_year) ? $max_date_month : "12";
            for ($m = $start_month; $m <= $end_month; $m++) {
                $id++;
                $jahr_monat = $y . "-" . $m;
                $jahr_monat_yyyy_mm = date('Y-m', strtotime($y . "-" . $m));
                $data = array_filter($res, function ($item) use ($jahr_monat) {
                    return $item['year'] . "-" . $item['month'] == $jahr_monat;
                });
                $data1 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "1";
                });
                $data2 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "2";
                });
                $data3 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "3";
                });
                $data4 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "4";
                });
                $data5 = array_filter($data, function ($item) {
                    return $item['id_angebotsstatus'] == "5";
                });
                reset($data1);

                $ka = (float)((count($data1) > 0) ? current($data1)['sum'] : 0);
                $angebot = (float)((count($data2) > 0) ? current($data2)['sum'] : 0);
                $auftrag = (float)((count($data3) > 0) ? current($data3)['sum'] : 0);
                $absage = (float)((count($data4) > 0) ? current($data4)['sum'] : 0);
                $vertriebspartnerGutschein = (float)((count($data5) > 0) ? current($data5)['sum'] : 0);
                $insgesamt = $ka + $angebot + $auftrag + $absage + $vertriebspartnerGutschein;
                $ka_ges = (float)$ka_ges + $ka;
                $angebot_ges = (float)$angebot_ges + $angebot;
                $auftrag_ges = (float)$auftrag_ges + $auftrag;
                $absage_ges = (float)$absage_ges + $absage;
                $vertriebspartnerGutschein_ges = (float)$vertriebspartnerGutschein_ges + $vertriebspartnerGutschein;
                $insgesamt_ges = (float)$insgesamt_ges + $insgesamt;

                $ka = number_format($ka, 2, ',', '.');
                $angebot = number_format($angebot, 2, ',', '.');
                $auftrag = number_format($auftrag, 2, ',', '.');
                $absage = number_format($absage, 2, ',', '.');
                $vertriebspartnerGutschein = number_format($vertriebspartnerGutschein, 2, ',', '.');
                $insgesamt = number_format($insgesamt, 2, ',', '.');

                $output[] = [
                    "id" => $id,
                    "jahr-monat" => $jahr_monat_yyyy_mm,
                    "ka" => $ka,
                    "angebot" => $angebot,
                    "auftrag" => $auftrag,
                    "absage" => $absage,
                    "vertriebspartner_gutschein" => $vertriebspartnerGutschein,
                    "insgesamt" => $insgesamt,
                ];
            }
        }
        $ka_ges = number_format($ka_ges, 2, ',', '.');
        $angebot_ges = number_format($angebot_ges, 2, ',', '.');
        $auftrag_ges = number_format($auftrag_ges, 2, ',', '.');
        $absage_ges = number_format($absage_ges, 2, ',', '.');
        $vertriebspartnerGutschein_ges = number_format($vertriebspartnerGutschein_ges, 2, ',', '.');
        $insgesamt_ges = number_format($insgesamt_ges, 2, ',', '.');
        $output[] = [
            "id" => $id + 1,
            "jahr-monat" => "Summen",
            "ka" => $ka_ges,
            "angebot" => $angebot_ges,
            "auftrag" => $auftrag_ges,
            "absage" => $absage_ges,
            "vertriebspartner_gutschein" => $vertriebspartnerGutschein_ges,
            "insgesamt" => $insgesamt_ges,
        ];

        return $output;
    }

    public function getDateRange(): array
    {
        $db = db_connect();
        $years = $db->query(
            'SELECT MIN(YEAR(datum)) AS min_year, MAX(YEAR(datum)) AS max_year '
                . 'FROM eintraege_current WHERE deleted = 0 AND datum IS NOT NULL'
        )->getRowArray();

        if ($years['min_year'] === null || $years['max_year'] === null) {
            return [
                'min_year' => 0,
                'max_year' => 0,
                'min_month_of_min_year' => 0,
                'max_month_of_max_year' => 0,
            ];
        }

        $months = $db->query(
            'SELECT '
                . '(SELECT MIN(MONTH(datum)) FROM eintraege_current WHERE deleted = 0 AND YEAR(datum) = ?) AS min_month, '
                . '(SELECT MAX(MONTH(datum)) FROM eintraege_current WHERE deleted = 0 AND YEAR(datum) = ?) AS max_month',
            [(int)$years['min_year'], (int)$years['max_year']]
        )->getRowArray();

        return [
            'min_year' => (int)$years['min_year'],
            'max_year' => (int)$years['max_year'],
            'min_month_of_min_year' => (int)$months['min_month'],
            'max_month_of_max_year' => (int)$months['max_month'],
        ];
    }

    private function getDateRangeLegacy(): array
    {
        $sql_max_year = "select MAX(YEAR(e_datum_latest.val)) as max_year
from (eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag)
where e.deleted = 0";
        $sql_min_year = "select MIN(YEAR(e_datum_latest.val)) as min_year
from (eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag)
where e.deleted = 0";

        $db = db_connect();
        $max_year = (int)$db->query($sql_max_year)->getResultArray()[0]["max_year"];
        $min_year = (int)$db->query($sql_min_year)->getResultArray()[0]["min_year"];

        $sql_min_month_of_min_year = "select MIN(MONTH(e_datum_latest.val)) as min_month_of_min_year
from (eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag)
where e.deleted = 0
and YEAR(e_datum_latest.val) = $min_year";
        $sql_max_month_of_max_year = "select MAX(MONTH(e_datum_latest.val)) as max_month_of_max_year
from (eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag)
where e.deleted = 0
and YEAR(e_datum_latest.val) = $max_year";

        $min_month_of_min_year = $db->query($sql_min_month_of_min_year)->getResultArray()[0]["min_month_of_min_year"];
        $max_month_of_max_year = $db->query($sql_max_month_of_max_year)->getResultArray()[0]["max_month_of_max_year"];

        return [
            "min_year" => $min_year,
            "max_year" => $max_year,
            "min_month_of_min_year" => $min_month_of_min_year,
            "max_month_of_max_year" => $max_month_of_max_year];
    }

    public function getWeekOfYear($dateString)
    {
        // This parses your MySQL string automatically
        $time = Time::parse($dateString);
        // Returns the week of year (1-53)
        return $time->getWeekOfYear();
    }


}