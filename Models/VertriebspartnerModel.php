<?php

namespace App\Models;

use ArrayObject;
use CodeIgniter\Model;

class VertriebspartnerModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'vertriebspartner';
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


    public function idEintragExists($id)
    {
        $db = db_connect();
        $builder = $db->table('vertriebspartner');
        $builder->select('id');
        $builder->where('id', $id);
        $res = $builder->get();
        return $res->getNumRows() > 0;
    }

    public function getTotalNumberOfEntries()
    {
        $db = db_connect();
        $builder = $db->table('vertriebspartner');
        $builder->selectMax('id', 'totalNumberOfEntries');
        $res = $builder->get();
        return $res->getResultArray();
    }

    public function getMaxKundennr()
    {
        $db = db_connect();
        $builder = $db->table('vertriebspartner_kundennr');
        $builder->selectMax('val', 'maxKundennr');
        $res = $builder->get();
        return $res->getResultArray();
    }

    public function getAll()
    {
        $sql = "select alle_vertriebspartner.id, alle_vertriebspartner.date_created, alle_vertriebspartner.created_by, 
alle_vertriebspartner.kundennr, 
alle_vertriebspartner.firma, 
alle_vertriebspartner.anrede, 
alle_vertriebspartner.titel_vor, 
alle_vertriebspartner.vorname, 
alle_vertriebspartner.nachname, 
alle_vertriebspartner.titel_nach, 
alle_vertriebspartner.strasse_hausnr,
alle_vertriebspartner.plz, 
alle_vertriebspartner.ort, 
alle_vertriebspartner.telefon, 
alle_vertriebspartner.email, 
alle_vertriebspartner.anmerkung, 
alle_vertriebspartner.vermittelt_von, 
alle_vertriebspartner.keine_werbung,
anz_verm_auftr.anz_verm_auftr,
anz_verm_auftr.ids_der_verm_auftr ,
anz_verm_auftr.daten_der_verm_auftr 
from
(
select m.id, m.date_created, frontend_users.loginname as created_by, 
m_kundennr_latest.val as kundennr, 
m_firma_latest.val as firma, 
m_anrede_latest.val as anrede, 
m_titel_vor_latest.val as titel_vor, 
m_vorname_latest.val as vorname, 
m_nachname_latest.val as nachname, 
m_titel_nach_latest.val as titel_nach, 
m_strasse_hausnr_latest.val as strasse_hausnr,
m_plz_latest.val as plz, 
m_ort_latest.val as ort, 
m_telefon_latest.val as telefon, 
m_email_latest.val as email, 
m_anmerkung_latest.val as anmerkung, 
m_vermittelt_von_latest.val as vermittelt_von, 
m_keine_werbung_latest.val as keine_werbung
from vertriebspartner m 
join frontend_users on frontend_users.id = m.created_by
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
order by m.id asc
) as alle_vertriebspartner
left JOIN
(
select vermittler, count(id) as anz_verm_auftr, group_concat(id) as ids_der_verm_auftr, group_concat(datum separator ', ') as daten_der_verm_auftr from
(
select e.id, e.date_created, e.created_by, e_datum_latest.val as datum, e_vermittler_latest.val as vermittler, e_angebotsstatus_latest.id as angebotsstatus 
from (eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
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
) as alle_eintraege
group by alle_eintraege.vermittler
) anz_verm_auftr on alle_vertriebspartner.kundennr = anz_verm_auftr.vermittler";

        $db = db_connect();
        $res = $db->query($sql);
        return $res->getResultArray();
    }

    public function getById($id)
    {
        $db = db_connect();
        $sql_date_created = "select date_created from vertriebspartner where id = ?";
        $res_date = $db->query($sql_date_created, [$id])->getResultArray();
        if (empty($res_date)) {
            return [];
        }
        $date_created = $res_date[0]['date_created'];

        $sql_select_row = "select alle_vertriebspartner.id, alle_vertriebspartner.date_created, alle_vertriebspartner.created_by, 
alle_vertriebspartner.kundennr, 
alle_vertriebspartner.firma, 
alle_vertriebspartner.anrede, 
alle_vertriebspartner.titel_vor, 
alle_vertriebspartner.vorname, 
alle_vertriebspartner.nachname, 
alle_vertriebspartner.titel_nach, 
alle_vertriebspartner.strasse_hausnr,
alle_vertriebspartner.plz, 
alle_vertriebspartner.ort, 
alle_vertriebspartner.telefon, 
alle_vertriebspartner.email, 
alle_vertriebspartner.anmerkung, 
alle_vertriebspartner.vermittelt_von, 
alle_vertriebspartner.keine_werbung,
anz_verm_auftr.anz_verm_auftr,
anz_verm_auftr.ids_der_verm_auftr ,
anz_verm_auftr.daten_der_verm_auftr 
from
(
select m.id, m.date_created, frontend_users.loginname as created_by, 
m_kundennr_latest.val as kundennr, 
m_firma_latest.val as firma, 
m_anrede_latest.val as anrede, 
m_titel_vor_latest.val as titel_vor, 
m_vorname_latest.val as vorname, 
m_nachname_latest.val as nachname, 
m_titel_nach_latest.val as titel_nach, 
m_strasse_hausnr_latest.val as strasse_hausnr,
m_plz_latest.val as plz, 
m_ort_latest.val as ort, 
m_telefon_latest.val as telefon, 
m_email_latest.val as email, 
m_anmerkung_latest.val as anmerkung, 
m_vermittelt_von_latest.val as vermittelt_von, 
m_keine_werbung_latest.val as keine_werbung
from vertriebspartner m 
join frontend_users on frontend_users.id = m.created_by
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
where m.id = ?
and m.deleted = 0
) as alle_vertriebspartner
left JOIN
(
select vermittler, count(id) as anz_verm_auftr, group_concat(id) as ids_der_verm_auftr, group_concat(datum separator ', ') as daten_der_verm_auftr from
(
select e.id, e.date_created, e.created_by, e_datum_latest.val as datum, e_vermittler_latest.val as vermittler, e_angebotsstatus_latest.id as angebotsstatus 
from (eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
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
) as alle_eintraege
group by alle_eintraege.vermittler
) anz_verm_auftr on alle_vertriebspartner.kundennr = anz_verm_auftr.vermittler";
        $res_row = $db->query($sql_select_row, [$id]);
        $resultRowArray = $res_row->getResultArray();
        $resultRow = count($resultRowArray) > 0 ? $resultRowArray[0] : null;

        $sql_latest_changes = "select * from 
(select u.date_created, frontend_users.loginname as created_by, u.table_name from 
(SELECT ek.date_created, ek.created_by, 'kundennr' as table_name  FROM vertriebspartner_kundennr ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_kundennr sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'firma' as table_name  FROM vertriebspartner_firma ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_firma sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'anrede' as table_name  FROM vertriebspartner_anrede ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_anrede sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'titel_vor' as table_name  FROM vertriebspartner_titel_vor ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_titel_vor sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'vorname' as table_name  FROM vertriebspartner_vorname ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'nachname' as table_name  FROM vertriebspartner_nachname ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'titel_nach' as table_name  FROM vertriebspartner_titel_nach ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_titel_nach sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'strasse_hausnr' as table_name  FROM vertriebspartner_strasse_hausnr ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_strasse_hausnr sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'plz' as table_name  FROM vertriebspartner_plz ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_plz sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'ort' as table_name  FROM vertriebspartner_ort ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_ort sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'telefon' as table_name  FROM vertriebspartner_telefon ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'email' as table_name  FROM vertriebspartner_email ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_email sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'anmerkung' as table_name  FROM vertriebspartner_anmerkung ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'vermittelt_von' as table_name  FROM vertriebspartner_vermittelt_von ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_vermittelt_von sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'keine_werbung' as table_name  FROM vertriebspartner_keine_werbung ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_keine_werbung sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?) u
join frontend_users on frontend_users.id = u.created_by) as jo
where jo.date_created = (
select max(jo.date_created) from (select u.date_created, frontend_users.loginname as created_by, u.table_name from 
(SELECT ek.date_created, ek.created_by, 'kundennr' as table_name  FROM vertriebspartner_kundennr ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_kundennr sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'firma' as table_name  FROM vertriebspartner_firma ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_firma sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'anrede' as table_name  FROM vertriebspartner_anrede ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_anrede sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'titel_vor' as table_name  FROM vertriebspartner_titel_vor ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_titel_vor sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'vorname' as table_name  FROM vertriebspartner_vorname ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_vorname sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'nachname' as table_name  FROM vertriebspartner_nachname ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_nachname sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'titel_nach' as table_name  FROM vertriebspartner_titel_nach ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_titel_nach sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'strasse_hausnr' as table_name  FROM vertriebspartner_strasse_hausnr ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_strasse_hausnr sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'plz' as table_name  FROM vertriebspartner_plz ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_plz sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'ort' as table_name  FROM vertriebspartner_ort ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_ort sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'telefon' as table_name  FROM vertriebspartner_telefon ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_telefon sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'email' as table_name  FROM vertriebspartner_email ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_email sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'anmerkung' as table_name  FROM vertriebspartner_anmerkung ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_anmerkung sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'vermittelt_von' as table_name  FROM vertriebspartner_vermittelt_von ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_vermittelt_von sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?
UNION
SELECT ek.date_created, ek.created_by, 'keine_werbung' as table_name  FROM vertriebspartner_keine_werbung ek
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM vertriebspartner_keine_werbung sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
where ek.id_eintrag = ?) u
join frontend_users on frontend_users.id = u.created_by) as jo
)";
        $res_latest_changes = $db->query($sql_latest_changes, array_fill(0, 30, $id));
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

    public function getAllSingle($id)
    {
        $sql = "select alle_vertriebspartner.id, alle_vertriebspartner.date_created, alle_vertriebspartner.created_by, 
alle_vertriebspartner.kundennr, 
alle_vertriebspartner.firma, 
alle_vertriebspartner.anrede, 
alle_vertriebspartner.titel_vor, 
alle_vertriebspartner.vorname, 
alle_vertriebspartner.nachname, 
alle_vertriebspartner.titel_nach, 
alle_vertriebspartner.strasse_hausnr,
alle_vertriebspartner.plz, 
alle_vertriebspartner.ort, 
alle_vertriebspartner.telefon, 
alle_vertriebspartner.email, 
alle_vertriebspartner.anmerkung, 
alle_vertriebspartner.vermittelt_von, 
alle_vertriebspartner.keine_werbung,
anz_verm_auftr.anz_verm_auftr,
anz_verm_auftr.ids_der_verm_auftr ,
anz_verm_auftr.daten_der_verm_auftr 
from
(
select m.id, m.date_created, m.created_by, 
m_kundennr_latest.val as kundennr, 
m_firma_latest.val as firma, 
m_anrede_latest.val as anrede, 
m_titel_vor_latest.val as titel_vor, 
m_vorname_latest.val as vorname, 
m_nachname_latest.val as nachname, 
m_titel_nach_latest.val as titel_nach, 
m_strasse_hausnr_latest.val as strasse_hausnr,
m_plz_latest.val as plz, 
m_ort_latest.val as ort, 
m_telefon_latest.val as telefon, 
m_email_latest.val as email, 
m_anmerkung_latest.val as anmerkung, 
m_vermittelt_von_latest.val as vermittelt_von, 
m_keine_werbung_latest.val as keine_werbung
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
and m.id = $id
) as alle_vertriebspartner
left JOIN
(
select vermittler, count(id) as anz_verm_auftr, group_concat(id) as ids_der_verm_auftr, group_concat(datum separator ', ') as daten_der_verm_auftr from
(
select e.id, e.date_created, e.created_by, e_datum_latest.val as datum, e_vermittler_latest.val as vermittler, e_angebotsstatus_latest.id as angebotsstatus 
from (eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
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
) as alle_eintraege
group by alle_eintraege.vermittler
) anz_verm_auftr on alle_vertriebspartner.kundennr = anz_verm_auftr.vermittler";

        $db = db_connect();
        $res = $db->query($sql);
        return $res->getResultArray()[0];
    }

    public function getEntries($searchTerm, $orderBy, $sortOrder, $pageSize, $cursor)
    {
        $db = db_connect();
        $next_cursor = null;
        $prev_cursor = null;
        $params = [];
        $params2 = [];

        $querypart_searchTerm = '';
        if (!empty($searchTerm)) {
            $querypart_searchTerm = " and (m_firma_latest.val like ? OR 
m_vorname_latest.val like ? OR 
m_nachname_latest.val like ? OR 
m_strasse_hausnr_latest.val like ? OR 
m_plz_latest.val like ? OR 
m_ort_latest.val like ? OR 
m_telefon_latest.val like ? OR 
m_email_latest.val like ? OR 
m_anmerkung_latest.val like ?) ";
            $searchParams = array_fill(0, 9, "%" . $searchTerm . "%");
            $params = array_merge($params, $searchParams);
            $params2 = array_merge($params2, $searchParams);
        }

        $querypart_cursor = '';
        $querypart_orderBy_sortOrder = '';
        switch ($orderBy) {
            case 'id':
                $querypart_orderBy_sortOrder = " ORDER BY gesamttabelle.id $sortOrder ";
                $cursor = abs((int)$cursor);
                if ($cursor > 0 && $sortOrder == 'desc') {
                    $querypart_cursor = " where gesamttabelle.id < $cursor ";
                } else if ($cursor > 0 && $sortOrder == 'asc') {
                    $querypart_cursor = " where gesamttabelle.id > $cursor ";
                }
                break;
            case 'kundennr':
                $querypart_orderBy_sortOrder = " ORDER BY gesamttabelle.kundennr $sortOrder ";
                $cursor = abs((int)$cursor);
                if ($cursor > 0 && $sortOrder == 'desc') {
                    $querypart_cursor = " where gesamttabelle.kundennr < $cursor ";
                } else if ($cursor > 0 && $sortOrder == 'asc') {
                    $querypart_cursor = " where gesamttabelle.kundennr > $cursor ";
                }
                break;
            case 'anz_verm_auftr':
                $querypart_orderBy_sortOrder = " ORDER BY gesamttabelle.anz_verm_auftr $sortOrder , gesamttabelle.id $sortOrder ";
                if (!empty($cursor)) {
                    $cursorParts = explode("|", $cursor);
                    $cursorAnzVermAuftr = abs((int)$cursorParts[0]);
                    $cursorId = abs((int)$cursorParts[1]);
                    if ($sortOrder == 'desc') {
                        $querypart_cursor = " where ( gesamttabelle.anz_verm_auftr < \"$cursorAnzVermAuftr\" OR (gesamttabelle.anz_verm_auftr <= \"$cursorAnzVermAuftr\" and gesamttabelle.id < $cursorId) ) ";
                    } else if ($sortOrder == 'asc') {
                        $querypart_cursor = " where ( gesamttabelle.anz_verm_auftr > \"$cursorAnzVermAuftr\" OR (gesamttabelle.anz_verm_auftr >= \"$cursorAnzVermAuftr\" and gesamttabelle.id > $cursorId) ) ";
                    }
                } else {
                    $cursor = 0;
                }
                break;
            default:
                exit("orderBy $orderBy not supported");
                break;
        }

        $params[] = (int)$pageSize;

        $sql = "select * from
(
select 
alle_vertriebspartner.id, 
alle_vertriebspartner.date_created, 
alle_vertriebspartner.created_by, 
alle_vertriebspartner.kundennr,
COALESCE(anz_verm_auftr.anz_verm_auftr, 0) as anz_verm_auftr,
anz_verm_auftr.ids_der_verm_auftr,
anz_verm_auftr.daten_der_verm_auftr, 
alle_vertriebspartner.firma, 
alle_vertriebspartner.anrede, 
alle_vertriebspartner.titel_vor, 
alle_vertriebspartner.vorname, 
alle_vertriebspartner.nachname, 
alle_vertriebspartner.titel_nach, 
alle_vertriebspartner.strasse_hausnr,
alle_vertriebspartner.plz, 
alle_vertriebspartner.ort, 
alle_vertriebspartner.telefon, 
alle_vertriebspartner.email, 
alle_vertriebspartner.anmerkung, 
COALESCE(alle_vertriebspartner.vermittelt_von, 0) as vermittelt_von, 
COALESCE(alle_vertriebspartner.keine_werbung, 0) as keine_werbung 
from
(
select m.id, 
m.date_created, 
frontend_users.loginname as created_by, 
m_kundennr_latest.val as kundennr, 
m_firma_latest.val as firma, 
m_anrede_latest.val as anrede, 
m_titel_vor_latest.val as titel_vor, 
m_vorname_latest.val as vorname, 
m_nachname_latest.val as nachname, 
m_titel_nach_latest.val as titel_nach, 
m_strasse_hausnr_latest.val as strasse_hausnr,
m_plz_latest.val as plz, 
m_ort_latest.val as ort, 
m_telefon_latest.val as telefon, 
m_email_latest.val as email, 
m_anmerkung_latest.val as anmerkung, 
m_vermittelt_von_latest.val as vermittelt_von, 
m_keine_werbung_latest.val as keine_werbung
from vertriebspartner m 
join frontend_users on frontend_users.id = m.created_by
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
where m.deleted = 0 " .
            $querypart_searchTerm .
            "order by m.id asc
) as alle_vertriebspartner
left JOIN
(
select vermittler, count(id) as anz_verm_auftr, group_concat(id) as ids_der_verm_auftr, group_concat(datum separator ', ') as daten_der_verm_auftr from
(
select e.id, e.date_created, e.created_by, e_datum_latest.val as datum, e_vermittler_latest.val as vermittler, e_angebotsstatus_latest.id as angebotsstatus 
from (eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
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
and e_angebotsstatus_latest.id IN (3,5)
) as alle_eintraege
group by alle_eintraege.vermittler
) anz_verm_auftr on alle_vertriebspartner.kundennr = anz_verm_auftr.vermittler
) gesamttabelle
" . $querypart_cursor . $querypart_orderBy_sortOrder . " limit ?";

        $sql_total_number_of_records = "select count(gesamttabelle.id) as count, 
       MIN(gesamttabelle.id) AS min_id, MAX(gesamttabelle.id) AS max_id,
       MIN(gesamttabelle.kundennr) AS min_kundennr, MAX(gesamttabelle.kundennr) AS max_kundennr,
       MIN(gesamttabelle.anz_verm_auftr) AS min_anz_verm_auftr, MAX(gesamttabelle.anz_verm_auftr) AS max_anz_verm_auftr
from
(
select alle_vertriebspartner.id, alle_vertriebspartner.date_created, alle_vertriebspartner.created_by, 
alle_vertriebspartner.kundennr, 
alle_vertriebspartner.firma, 
alle_vertriebspartner.anrede, 
alle_vertriebspartner.titel_vor, 
alle_vertriebspartner.vorname, 
alle_vertriebspartner.nachname, 
alle_vertriebspartner.titel_nach, 
alle_vertriebspartner.strasse_hausnr,
alle_vertriebspartner.plz, 
alle_vertriebspartner.ort, 
alle_vertriebspartner.telefon, 
alle_vertriebspartner.email, 
alle_vertriebspartner.anmerkung, 
alle_vertriebspartner.vermittelt_von, 
alle_vertriebspartner.keine_werbung,
COALESCE(anz_verm_auftr.anz_verm_auftr, 0) as anz_verm_auftr,
anz_verm_auftr.ids_der_verm_auftr,
anz_verm_auftr.daten_der_verm_auftr 
from
(
select m.id, 
m.date_created, 
frontend_users.loginname as created_by, 
m_kundennr_latest.val as kundennr, 
m_firma_latest.val as firma, 
m_anrede_latest.val as anrede, 
m_titel_vor_latest.val as titel_vor, 
m_vorname_latest.val as vorname, 
m_nachname_latest.val as nachname, 
m_titel_nach_latest.val as titel_nach, 
m_strasse_hausnr_latest.val as strasse_hausnr,
m_plz_latest.val as plz, 
m_ort_latest.val as ort, 
m_telefon_latest.val as telefon, 
m_email_latest.val as email, 
m_anmerkung_latest.val as anmerkung, 
m_vermittelt_von_latest.val as vermittelt_von, 
m_keine_werbung_latest.val as keine_werbung
from vertriebspartner m 
join frontend_users on frontend_users.id = m.created_by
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
where m.deleted = 0 " .
            $querypart_searchTerm .
            "order by m.id asc
) as alle_vertriebspartner
left JOIN
(
select vermittler, count(id) as anz_verm_auftr, group_concat(id) as ids_der_verm_auftr, group_concat(datum separator ', ') as daten_der_verm_auftr from
(
select e.id, e.date_created, e.created_by, e_datum_latest.val as datum, e_vermittler_latest.val as vermittler, e_angebotsstatus_latest.id as angebotsstatus 
from (eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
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
and e_angebotsstatus_latest.id IN (3,5)
) as alle_eintraege
group by alle_eintraege.vermittler
) anz_verm_auftr on alle_vertriebspartner.kundennr = anz_verm_auftr.vermittler
) gesamttabelle
" . $querypart_orderBy_sortOrder;

        $res = $db->query($sql, $params);
        $result_array = $res->getResultArray();

        $res_count = $db->query($sql_total_number_of_records, $params2);
        $result_array2 = $res_count->getResultArray();
        $total_number_of_records = $result_array2[0]['count'];
        $min_id = (int)$result_array2[0]['min_id'];
        $max_id = (int)$result_array2[0]['max_id'];
        $min_kundennr = (int)$result_array2[0]['min_kundennr'];
        $max_kundennr = (int)$result_array2[0]['max_kundennr'];
        $min_anz_verm_auftr = (int)$result_array2[0]['min_anz_verm_auftr'];
        $max_anz_verm_auftr = (int)$result_array2[0]['max_anz_verm_auftr'];

        $numberOfResults = count($result_array);
        if ($numberOfResults > 0) {
            $idOfLastElement = (int)$result_array[$numberOfResults - 1]['id'];
            $kundennrOfLastElement = $result_array[$numberOfResults - 1]['kundennr'];
            $anzVermAuftrOfLastElement = (int)$result_array[$numberOfResults - 1]['anz_verm_auftr'];
        } else {
            $idOfLastElement = 0;
            $kundennrOfLastElement = "";
            $anzVermAuftrOfLastElement = 0;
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
                case 'kundennr':
                    switch ($sortOrder) {
                        case 'desc':
                            $next_cursor = $kundennrOfLastElement == $min_kundennr ? null : $kundennrOfLastElement;
                            break;
                        case 'asc':
                            $next_cursor = $kundennrOfLastElement == $max_kundennr ? null : $kundennrOfLastElement;
                            break;
                        default:
                            break;
                    }
                    break;
                case 'anz_verm_auftr':
                    switch ($sortOrder) {
                        case 'desc':
                            if ($anzVermAuftrOfLastElement == $min_anz_verm_auftr && $numberOfResults < $pageSize) {
                                $next_cursor = null;
                            } else {
                                $next_cursor = $anzVermAuftrOfLastElement . "|" . $idOfLastElement;
                            }
                            break;
                        case 'asc':
                            if ($anzVermAuftrOfLastElement == $max_anz_verm_auftr && $numberOfResults < $pageSize) {
                                $next_cursor = null;
                            } else {
                                $next_cursor = $anzVermAuftrOfLastElement . "|" . $idOfLastElement;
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
            'total_number_of_records' => $total_number_of_records/*,
            'min_anz_verm_auftr' => $min_anz_verm_auftr,
            'max_anz_verm_auftr' => $max_anz_verm_auftr*/];
    }

    public function getEntriesDPD($searchTerm, $orderBy, $sortOrder, $pageSize, $cursor)
    {
        $db = db_connect();
        $next_cursor = null;
        $prev_cursor = null;
        $params = [];
        $params2 = [];

        $querypart_werbung = " and (m_keine_werbung_latest.val is null or m_keine_werbung_latest.val = '0') ";
        $querypart_has_full_address = " and (m_strasse_hausnr_latest.val is not null or m_strasse_hausnr_latest.val != '') 
        and (m_plz_latest.val is not null or m_plz_latest.val != '') 
        and (m_ort_latest.val is not null or m_ort_latest.val != '')";

        $querypart_searchTerm = '';
        /*if (!empty($searchTerm)) {
            $querypart_searchTerm = " and (m_firma_latest.val like ? OR 
m_vorname_latest.val like ? OR 
m_nachname_latest.val like ? OR 
m_strasse_hausnr_latest.val like ? OR 
m_plz_latest.val like ? OR 
m_ort_latest.val like ? OR 
m_telefon_latest.val like ? OR 
m_email_latest.val like ? OR 
m_anmerkung_latest.val like ?) ";
            $searchParams = array_fill(0, 9, "%" . $searchTerm . "%");
            $params = array_merge($params, $searchParams);
            $params2 = array_merge($params2, $searchParams);
        }*/

        $querypart_cursor = '';
        $querypart_orderBy_sortOrder = '';
        switch ($orderBy) {
            case 'id':
                $querypart_orderBy_sortOrder = " ORDER BY gesamttabelle.id $sortOrder ";
                $cursor = abs((int)$cursor);
                if ($cursor > 0 && $sortOrder == 'desc') {
                    $querypart_cursor = " where gesamttabelle.id < $cursor ";
                } else if ($cursor > 0 && $sortOrder == 'asc') {
                    $querypart_cursor = " where gesamttabelle.id > $cursor ";
                }
                break;
            case 'kundennr':
                $querypart_orderBy_sortOrder = " ORDER BY gesamttabelle.kundennr $sortOrder ";
                $cursor = abs((int)$cursor);
                if ($cursor > 0 && $sortOrder == 'desc') {
                    $querypart_cursor = " where gesamttabelle.kundennr < $cursor ";
                } else if ($cursor > 0 && $sortOrder == 'asc') {
                    $querypart_cursor = " where gesamttabelle.kundennr > $cursor ";
                }
                break;
            case 'anz_verm_auftr':
                $querypart_orderBy_sortOrder = " ORDER BY gesamttabelle.anz_verm_auftr $sortOrder , gesamttabelle.id $sortOrder ";
                if (!empty($cursor)) {
                    $cursorParts = explode("|", $cursor);
                    $cursorAnzVermAuftr = abs((int)$cursorParts[0]);
                    $cursorId = abs((int)$cursorParts[1]);
                    if ($sortOrder == 'desc') {
                        $querypart_cursor = " where ( gesamttabelle.anz_verm_auftr < \"$cursorAnzVermAuftr\" OR (gesamttabelle.anz_verm_auftr <= \"$cursorAnzVermAuftr\" and gesamttabelle.id < $cursorId) ) ";
                    } else if ($sortOrder == 'asc') {
                        $querypart_cursor = " where ( gesamttabelle.anz_verm_auftr > \"$cursorAnzVermAuftr\" OR (gesamttabelle.anz_verm_auftr >= \"$cursorAnzVermAuftr\" and gesamttabelle.id > $cursorId) ) ";
                    }
                } else {
                    $cursor = 0;
                }
                break;
            default:
                exit("orderBy $orderBy not supported");
                break;
        }

        $params[] = (int)$pageSize;

        $sql = "select 
gesamttabelle.id, 
gesamttabelle.date_created, 
gesamttabelle.created_by, 
gesamttabelle.kundennr,
COALESCE(gesamttabelle.anz_verm_auftr, 0) as anz_verm_auftr,
gesamttabelle.ids_der_verm_auftr,
gesamttabelle.daten_der_verm_auftr, 
gesamttabelle.firma, 
gesamttabelle.anrede, 
gesamttabelle.titel_vor, 
gesamttabelle.vorname, 
gesamttabelle.nachname, 
gesamttabelle.titel_nach, 
gesamttabelle.strasse_hausnr,
gesamttabelle.plz, 
gesamttabelle.ort, 
gesamttabelle.telefon, 
gesamttabelle.email, 
gesamttabelle.anmerkung, 
gesamttabelle.vermittelt_von, 
gesamttabelle.keine_werbung 
    from
(
select 
alle_vertriebspartner.id, 
alle_vertriebspartner.date_created, 
alle_vertriebspartner.created_by, 
alle_vertriebspartner.kundennr,
COALESCE(anz_verm_auftr.anz_verm_auftr, 0) as anz_verm_auftr,
anz_verm_auftr.ids_der_verm_auftr,
anz_verm_auftr.daten_der_verm_auftr, 
alle_vertriebspartner.firma, 
alle_vertriebspartner.anrede, 
alle_vertriebspartner.titel_vor, 
alle_vertriebspartner.vorname, 
alle_vertriebspartner.nachname, 
alle_vertriebspartner.titel_nach, 
alle_vertriebspartner.strasse_hausnr,
alle_vertriebspartner.plz, 
alle_vertriebspartner.ort, 
alle_vertriebspartner.telefon, 
alle_vertriebspartner.email, 
alle_vertriebspartner.anmerkung, 
alle_vertriebspartner.vermittelt_von, 
alle_vertriebspartner.keine_werbung 
from
(
select m.id, 
m.date_created, 
frontend_users.loginname as created_by, 
m_kundennr_latest.val as kundennr, 
m_firma_latest.val as firma, 
m_anrede_latest.val as anrede, 
m_titel_vor_latest.val as titel_vor, 
m_vorname_latest.val as vorname, 
m_nachname_latest.val as nachname, 
m_titel_nach_latest.val as titel_nach, 
m_strasse_hausnr_latest.val as strasse_hausnr,
m_plz_latest.val as plz, 
m_ort_latest.val as ort, 
m_telefon_latest.val as telefon, 
m_email_latest.val as email, 
m_anmerkung_latest.val as anmerkung, 
m_vermittelt_von_latest.val as vermittelt_von, 
m_keine_werbung_latest.val as keine_werbung
from vertriebspartner m 
join frontend_users on frontend_users.id = m.created_by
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
where m.deleted = 0 " .
            $querypart_searchTerm .
            $querypart_werbung .
            $querypart_has_full_address .
            "order by m.id asc
) as alle_vertriebspartner
left JOIN
(
select vermittler, count(id) as anz_verm_auftr, group_concat(id) as ids_der_verm_auftr, group_concat(datum separator ', ') as daten_der_verm_auftr from
(
select e.id, e.date_created, e.created_by, e_datum_latest.val as datum, e_vermittler_latest.val as vermittler, e_angebotsstatus_latest.id as angebotsstatus 
from (eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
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
) as alle_eintraege
group by alle_eintraege.vermittler
) anz_verm_auftr on alle_vertriebspartner.kundennr = anz_verm_auftr.vermittler
) gesamttabelle
" . $querypart_cursor . $querypart_orderBy_sortOrder . " limit ?";

        $sql_total_number_of_records = "select count(gesamttabelle.id) as count, 
       MIN(gesamttabelle.id) AS min_id, MAX(gesamttabelle.id) AS max_id,
       MIN(gesamttabelle.kundennr) AS min_kundennr, MAX(gesamttabelle.kundennr) AS max_kundennr,
       MIN(gesamttabelle.anz_verm_auftr) AS min_anz_verm_auftr, MAX(gesamttabelle.anz_verm_auftr) AS max_anz_verm_auftr
from
(
select alle_vertriebspartner.id, alle_vertriebspartner.date_created, alle_vertriebspartner.created_by, 
alle_vertriebspartner.kundennr, 
alle_vertriebspartner.firma, 
alle_vertriebspartner.anrede, 
alle_vertriebspartner.titel_vor, 
alle_vertriebspartner.vorname, 
alle_vertriebspartner.nachname, 
alle_vertriebspartner.titel_nach, 
alle_vertriebspartner.strasse_hausnr,
alle_vertriebspartner.plz, 
alle_vertriebspartner.ort, 
alle_vertriebspartner.telefon, 
alle_vertriebspartner.email, 
alle_vertriebspartner.anmerkung, 
alle_vertriebspartner.vermittelt_von, 
alle_vertriebspartner.keine_werbung,
COALESCE(anz_verm_auftr.anz_verm_auftr, 0) as anz_verm_auftr,
anz_verm_auftr.ids_der_verm_auftr,
anz_verm_auftr.daten_der_verm_auftr 
from
(
select m.id, 
m.date_created, 
frontend_users.loginname as created_by, 
m_kundennr_latest.val as kundennr, 
m_firma_latest.val as firma, 
m_anrede_latest.val as anrede, 
m_titel_vor_latest.val as titel_vor, 
m_vorname_latest.val as vorname, 
m_nachname_latest.val as nachname, 
m_titel_nach_latest.val as titel_nach, 
m_strasse_hausnr_latest.val as strasse_hausnr,
m_plz_latest.val as plz, 
m_ort_latest.val as ort, 
m_telefon_latest.val as telefon, 
m_email_latest.val as email, 
m_anmerkung_latest.val as anmerkung, 
m_vermittelt_von_latest.val as vermittelt_von, 
m_keine_werbung_latest.val as keine_werbung
from vertriebspartner m 
join frontend_users on frontend_users.id = m.created_by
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
where m.deleted = 0 " .
            $querypart_searchTerm .
            $querypart_werbung .
            $querypart_has_full_address .
            "order by m.id asc
) as alle_vertriebspartner
left JOIN
(
select vermittler, count(id) as anz_verm_auftr, group_concat(id) as ids_der_verm_auftr, group_concat(datum separator ', ') as daten_der_verm_auftr from
(
select e.id, e.date_created, e.created_by, e_datum_latest.val as datum, e_vermittler_latest.val as vermittler, e_angebotsstatus_latest.id as angebotsstatus 
from (eintraege e 
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed 
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq 
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq 
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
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
) as alle_eintraege
group by alle_eintraege.vermittler
) anz_verm_auftr on alle_vertriebspartner.kundennr = anz_verm_auftr.vermittler
) gesamttabelle
" . $querypart_orderBy_sortOrder;

        $res = $db->query($sql, $params);
        $result_array = $res->getResultArray();

        $res_count = $db->query($sql_total_number_of_records, $params2);
        $result_array2 = $res_count->getResultArray();
        $total_number_of_records = $result_array2[0]['count'];
        $min_id = (int)$result_array2[0]['min_id'];
        $max_id = (int)$result_array2[0]['max_id'];
        $min_kundennr = (int)$result_array2[0]['min_kundennr'];
        $max_kundennr = (int)$result_array2[0]['max_kundennr'];
        $min_anz_verm_auftr = (int)$result_array2[0]['min_anz_verm_auftr'];
        $max_anz_verm_auftr = (int)$result_array2[0]['max_anz_verm_auftr'];


        $numberOfResults = count($result_array);
        if ($numberOfResults > 0) {
            $idOfLastElement = (int)$result_array[$numberOfResults - 1]['id'];
            $kundennrOfLastElement = $result_array[$numberOfResults - 1]['kundennr'];
            $anzVermAuftrOfLastElement = (int)$result_array[$numberOfResults - 1]['anz_verm_auftr'];
        } else {
            $idOfLastElement = 0;
            $kundennrOfLastElement = "";
            $anzVermAuftrOfLastElement = 0;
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
                case 'kundennr':
                    switch ($sortOrder) {
                        case 'desc':
                            $next_cursor = $kundennrOfLastElement == $min_kundennr ? null : $kundennrOfLastElement;
                            break;
                        case 'asc':
                            $next_cursor = $kundennrOfLastElement == $max_kundennr ? null : $kundennrOfLastElement;
                            break;
                        default:
                            break;
                    }
                    break;
                case 'anz_verm_auftr':
                    switch ($sortOrder) {
                        case 'desc':
                            if ($anzVermAuftrOfLastElement == $min_anz_verm_auftr && $numberOfResults < $pageSize) {
                                $next_cursor = null;
                            } else {
                                $next_cursor = $anzVermAuftrOfLastElement . "|" . $idOfLastElement;
                            }
                            break;
                        case 'asc':
                            if ($anzVermAuftrOfLastElement == $max_anz_verm_auftr && $numberOfResults < $pageSize) {
                                $next_cursor = null;
                            } else {
                                $next_cursor = $anzVermAuftrOfLastElement . "|" . $idOfLastElement;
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

        foreach ($result_array as $key => $value) {
            $bezugsperson = "";
            $anrede_serienbrief = "Sehr geehrte Damen und Herren";
            $anrede = trim($value['anrede']);
            $titel_vor = trim($value['titel_vor']);
            $vorname = trim($value['vorname']);
            $nachname = trim($value['nachname']);
            $titel_nach = trim($value['titel_nach']);

            if ($anrede == 'Frau') {
                $anrede_serienbrief = "Sehr geehrte Frau ";
            } elseif ($anrede == 'Herr') {
                $anrede_serienbrief = "Sehr geehrter Herr ";
            }

            if ($anrede) {
                $bezugsperson .= $anrede . ' ';
                if ($titel_vor) {
                    $bezugsperson .= $titel_vor . ' ';
                    $titel_vor = trim(str_replace('(FH)', '', $titel_vor));
                    $titel_vor = trim(str_replace('jur.', '', $titel_vor));
                    $anrede_serienbrief .= $titel_vor . ' ';
                }
                if ($vorname) {
                    $bezugsperson .= $vorname . ' ';
                }
                if ($nachname) {
                    $bezugsperson .= $nachname;
                    $anrede_serienbrief .= $nachname;
                }
                if ($titel_nach) {
                    $bezugsperson .= ', ' . $titel_nach;
                }
            }

            $result_array[$key]['bezugsperson'] = $bezugsperson;
            $result_array[$key]['anrede_sb'] = $anrede_serienbrief;
            /*unset($result_array[$key]['date_created']);
            unset($result_array[$key]['created_by']);
            unset($result_array[$key]['anz_verm_auftr']);
            unset($result_array[$key]['ids_der_verm_auftr']);
            unset($result_array[$key]['daten_der_verm_auftr']);
            unset($result_array[$key]['telefon']);
            unset($result_array[$key]['email']);
            unset($result_array[$key]['anmerkung']);
            unset($result_array[$key]['vermittelt_von']);
            unset($result_array[$key]['keine_werbung']);
            unset($result_array[$key]['created_by']);*/

            $result_array[$key] = [
                'Name (max. 50 Zeichen)' => $result_array[$key]['firma'],
                'Straße (max. 50 Zeichen)' => $result_array[$key]['strasse_hausnr'],
                'Hausnummer (max. 50 Zeichen)' => "",
                'Zusatz 1 (max. 50 Zeichen)' => "",
                'Zusatz 2 (max. 50 Zeichen)' => "",
                'Plz (max. 7 Zeichen)' => $result_array[$key]['plz'],
                'Ort (max. 30 Zeichen)' => $result_array[$key]['ort'],
                'Land (max. 2 Zeichen)' => "",
                'Bezugsperson (max. 50 Zeichen)' => $result_array[$key]['bezugsperson'],
                'Tel (max. 50 Zeichen)' => "",
                'Mail (max. 100 Zeichen)' => "",
                'Lieferschein (max. 20 Zeichen)' => "",
                'Paketanzahl (max. 3 Zeichen)' => "",
                'id' => $result_array[$key]['id'],
                'kundennr' => $result_array[$key]['kundennr'],
                'anrede' => $result_array[$key]['anrede'],
                'titel_vor' => $result_array[$key]['titel_vor'],
                'vorname' => $result_array[$key]['vorname'],
                'nachname' => $result_array[$key]['nachname'],
                'titel_nach' => $result_array[$key]['titel_nach'],
                'anrede_sb' => $result_array[$key]['anrede_sb'],
            ];
        }


        return [
            'eintraege' => $result_array,
            'next_cursor' => $next_cursor,
            'total_number_of_records' => $total_number_of_records/*,
            'min_anz_verm_auftr' => $min_anz_verm_auftr,
            'max_anz_verm_auftr' => $max_anz_verm_auftr*/];
    }

    public function getColById($id, $colName)
    {
        $allowedCols = [
            'kundennr', 'firma', 'anrede', 'titel_vor', 'vorname', 'nachname',
            'titel_nach', 'strasse_hausnr', 'plz', 'ort', 'telefon', 'email',
            'anmerkung', 'vermittelt_von', 'keine_werbung'
        ];
        if (!in_array($colName, $allowedCols)) {
            return [];
        }
        $tableName = "vertriebspartner_" . $colName;
        $db = db_connect();
        $sql = "SELECT ek.val FROM " . $tableName . " ek
JOIN (
    SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM " . $tableName . " sq 
    GROUP BY sq.id_eintrag) latest
ON ek.id = latest.lastId
WHERE ek.id_eintrag = ?";

        $res = $db->query($sql, [$id]);
        return $res->getResultArray();
    }

    public function getOptionsVermittler()
    {
        $sql = "select 
m_kundennr_latest.val as kundennr, 
CONCAT(m_firma_latest.val, ', ', COALESCE(m_vorname_latest.val, ''), ' ', COALESCE(m_nachname_latest.val, ''), ', ', m_kundennr_latest.val) as bezeichnung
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
where m.deleted = 0
order by m.id asc";

        $db = db_connect();
        $res = $db->query($sql);
        return $res->getResultArray();
    }

    public function editEintag($table, $id_eintrag, $newValue, $timestamp, $userId)
    {
        $allowedTables = [
            'vertriebspartner_kundennr', 'vertriebspartner_firma', 'vertriebspartner_anrede', 'vertriebspartner_titel_vor',
            'vertriebspartner_vorname', 'vertriebspartner_nachname', 'vertriebspartner_titel_nach', 'vertriebspartner_strasse_hausnr',
            'vertriebspartner_plz', 'vertriebspartner_ort', 'vertriebspartner_telefon', 'vertriebspartner_email', 'vertriebspartner_anmerkung',
            'vertriebspartner_vermittelt_von', 'vertriebspartner_keine_werbung'
        ];
        if (!in_array($table, $allowedTables)) {
            return false;
        }
        $db = db_connect();
        $builder = $db->table($table);
        $data = [
            'id_eintrag' => $id_eintrag,
            'val' => $newValue,
            'date_created' => $timestamp,
            'created_by' => $userId
        ];
        return $builder->insert($data);
    }

    public function addEntry($timestamp, $userId)
    {
        $db = db_connect();
        $builder = $db->table('vertriebspartner');
        $data = [
            'date_created' => $timestamp,
            'created_by' => $userId
        ];
        if ($builder->insert($data)) {
            return $db->insertID();
        }
        return "false";
    }

    public function deleteEntry($id, $loginname)
    {
        $db = db_connect();
        $timestamp = gmdate("Y-m-d H:i:s");

        // First get user id
        $userBuilder = $db->table('frontend_users');
        $userBuilder->select('id');
        $userBuilder->where('loginname', $loginname);
        $userRow = $userBuilder->get()->getRow();

        if (!$userRow) {
            return false;
        }

        $builder = $db->table('vertriebspartner');
        $builder->where('id', $id);
        $builder->where('deleted', 0);
        $data = [
            'deleted' => 1,
            'date_deleted' => $timestamp,
            'deleted_by' => $userRow->id
        ];
        return $builder->update($data);
    }

    /*public function getBySearchTerm($searchTerm)
    {
        $sql = "select alle_vertriebspartner.id, alle_vertriebspartner.date_created, alle_vertriebspartner.created_by,
alle_vertriebspartner.kundennr,
alle_vertriebspartner.firma,
alle_vertriebspartner.anrede,
alle_vertriebspartner.titel_vor,
alle_vertriebspartner.vorname,
alle_vertriebspartner.nachname,
alle_vertriebspartner.titel_nach,
alle_vertriebspartner.strasse_hausnr,
alle_vertriebspartner.plz,
alle_vertriebspartner.ort,
alle_vertriebspartner.telefon,
alle_vertriebspartner.email,
alle_vertriebspartner.anmerkung,
alle_vertriebspartner.vermittelt_von,
alle_vertriebspartner.keine_werbung,
anz_verm_auftr.anz_verm_auftr,
anz_verm_auftr.ids_der_verm_auftr ,
anz_verm_auftr.daten_der_verm_auftr
from
(
select m.id, m.date_created, frontend_users.loginname as created_by,
m_kundennr_latest.val as kundennr,
m_firma_latest.val as firma,
m_anrede_latest.val as anrede,
m_titel_vor_latest.val as titel_vor,
m_vorname_latest.val as vorname,
m_nachname_latest.val as nachname,
m_titel_nach_latest.val as titel_nach,
m_strasse_hausnr_latest.val as strasse_hausnr,
m_plz_latest.val as plz,
m_ort_latest.val as ort,
m_telefon_latest.val as telefon,
m_email_latest.val as email,
m_anmerkung_latest.val as anmerkung,
m_vermittelt_von_latest.val as vermittelt_von,
m_keine_werbung_latest.val as keine_werbung
from vertriebspartner m
join frontend_users on frontend_users.id = m.created_by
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
and (m_firma_latest.val like ? OR
m_vorname_latest.val like ? OR
m_nachname_latest.val like ? OR
m_strasse_hausnr_latest.val like ? OR
m_plz_latest.val like ? OR
m_ort_latest.val like ? OR
m_telefon_latest.val like ? OR
m_email_latest.val like ? OR
m_anmerkung_latest.val like ?)
order by m.id desc
) as alle_vertriebspartner
left JOIN
(
select vermittler, count(id) as anz_verm_auftr, group_concat(id) as ids_der_verm_auftr, group_concat(datum separator ', ') as daten_der_verm_auftr from
(
select e.id, e.date_created, e.created_by, e_datum_latest.val as datum, e_vermittler_latest.val as vermittler, e_angebotsstatus_latest.id as angebotsstatus
from (eintraege e
LEFT join (
SELECT ed.id_eintrag, ed.val, ed.date_created, ed.created_by  FROM eintraege_datum ed
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_datum sq
    GROUP BY sq.id_eintrag) latest
ON ed.id = latest.lastId
) e_datum_latest on e.id = e_datum_latest.id_eintrag
LEFT join (
SELECT ef.id_eintrag, ef.val, ef.date_created, ef.created_by  FROM eintraege_vermittler ef
JOIN (
SELECT sq.id_eintrag, MAX(sq.id) AS lastId
    FROM eintraege_vermittler sq
    GROUP BY sq.id_eintrag) latest
ON ef.id = latest.lastId
) e_vermittler_latest on e.id = e_vermittler_latest.id_eintrag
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
) as alle_eintraege
group by alle_eintraege.vermittler
) anz_verm_auftr on alle_vertriebspartner.kundennr = anz_verm_auftr.vermittler";

        $db = db_connect();
        $searchTermParam = "%" . $searchTerm . "%";
        $params = array_fill(0, 9, $searchTermParam);
        $res = $db->query($sql, $params);
        $result_array = $res->getResultArray();

        return ['searchResult' => $result_array];
    }*/

}
