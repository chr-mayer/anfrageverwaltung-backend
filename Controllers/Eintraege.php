<?php

namespace App\Controllers;

use App\Models\EintraegeModel;
use CodeIgniter\API\ResponseTrait;

class Eintraege extends BaseController
{
    use ResponseTrait;

    /*public function getAll()
    {
        $eintraegeModel = new EintraegeModel;
        //echo $eintraegeModel->getAll()[77]['vorname'];
        return $this->respond(['eintraege' => $eintraegeModel->getAll()], 200);
    }*/

    public function getEntries()
    {
        $eintraegeModel = new EintraegeModel;
        $plzInput = $this->request->getVar('plz');
        $ortInput = $this->request->getVar('ort');
        $invalidTextFilters = [];
        if ($plzInput !== null && !is_scalar($plzInput)) {
            $invalidTextFilters['plz'] = 'The PLZ filter must be a string.';
        }
        if ($ortInput !== null && !is_scalar($ortInput)) {
            $invalidTextFilters['ort'] = 'The Ort filter must be a string.';
        }

        $postedColumnValues = array(
            "year" => trim((string)$this->request->getVar('year')),
            "month" => trim((string)$this->request->getVar('month')),
            "searchTerm" => trim((string)$this->request->getVar('searchTerm')),
            "plz" => is_scalar($plzInput) ? trim((string)$plzInput) : '',
            "ort" => is_scalar($ortInput) ? trim((string)$ortInput) : '',
            "optMarketingkanal" => $this->request->getVar('optMarketingkanal'),
            "optAngebotsstatus" => $this->request->getVar('optAngebotsstatus'),
            "optAuftrag" => $this->request->getVar('optAuftrag'),
            "vermittler" => $this->request->getVar('vermittler'),
            "orderBy" => trim($this->request->getVar('orderBy')),
            "sortOrder" => trim($this->request->getVar('sortOrder')),
            "pageSize" => trim((string)$this->request->getVar('pageSize')),
            "cursor" => trim((string)$this->request->getVar('cursor'))
        );

        $dateRange = null;
        if (empty($postedColumnValues['year']) || empty($postedColumnValues['month'])) {
            $dateRange = $eintraegeModel->getDateRange();
        }
        $max_year = $dateRange['max_year'] ?? 'all';
        $max_month_of_max_year = $dateRange['max_month_of_max_year'] ?? 'all';

        $rules = [
            'year' => ['rules' => 'permit_empty|max_length[4]'],
            'month' => ['rules' => 'permit_empty|max_length[3]'],
            'searchTerm' => ['rules' => 'permit_empty|max_length[64]'],
            'plz' => ['rules' => 'permit_empty|max_length[64]'],
            'ort' => ['rules' => 'permit_empty|max_length[64]'],
            'optMarketingkanal' => ['rules' => 'permit_empty'],
            'optAngebotsstatus' => ['rules' => 'permit_empty'],
            'optAuftrag' => ['rules' => 'permit_empty'],
            'vermittler' => ['rules' => 'permit_empty'],
            'orderBy' => ['rules' => 'permit_empty'],
            'sortOrder' => ['rules' => 'permit_empty'],
            'pageSize' => ['rules' => 'permit_empty|max_length[4]'],
            'cursor' => ['rules' => 'permit_empty|max_length[256]']
        ];

        if ($invalidTextFilters === [] && $this->validate($rules)) {
            $year = empty($postedColumnValues['year']) ? $max_year : $postedColumnValues['year'];
            $month = empty($postedColumnValues['month']) ? $max_month_of_max_year : $postedColumnValues['month'];
            $searchTerm = empty($postedColumnValues['searchTerm']) ? '' : $postedColumnValues['searchTerm'];
            $plz = $postedColumnValues['plz'];
            $ort = $postedColumnValues['ort'];
            $optMarketingkanal = empty($postedColumnValues['optMarketingkanal']) ? [] : $postedColumnValues['optMarketingkanal'];
            $optAngebotsstatus = empty($postedColumnValues['optAngebotsstatus']) ? [] : $postedColumnValues['optAngebotsstatus'];
            $optAuftrag = empty($postedColumnValues['optAuftrag']) ? [] : $postedColumnValues['optAuftrag'];
            $vermittler = empty($postedColumnValues['vermittler']) ? [] : $postedColumnValues['vermittler'];
            $orderBy = empty($postedColumnValues['orderBy']) ? 'id' : $postedColumnValues['orderBy'];
            $sortOrder = empty($postedColumnValues['sortOrder']) || ($postedColumnValues['sortOrder'] != 'asc') ? 'desc' : $postedColumnValues['sortOrder'];
            $pageSize = empty($postedColumnValues['pageSize']) ? 100 : $postedColumnValues['pageSize'];
            $cursor = $postedColumnValues['cursor'];
            return $this->respond($eintraegeModel->getEntries($year, $month, $searchTerm, $plz, $ort, $optMarketingkanal, $optAngebotsstatus, $optAuftrag, $vermittler, $orderBy, $sortOrder, $pageSize, $cursor), 200);
        } else {
            $validationErrors = $invalidTextFilters !== []
                ? $invalidTextFilters
                : $this->validator->getErrors();
            $response = [
                "status" => 406,
                "error" => $validationErrors
            ];
            return $this->respond($response, 406);
        }
    }

    public function getAllSingle($id)
    {
        $eintraegeModel = new EintraegeModel;
        //echo $eintraegeModel->getAll()[77]['vorname'];
        return $this->respond(['eintrag' => $eintraegeModel->getAllSingle($id)], 200);
    }

    public function getOptionsAngebotsstatus()
    {
        $eintraegeModel = new EintraegeModel;
        return $this->respond(['optionsAngebotsstatus' => $eintraegeModel->getOptionsAngebotsstatus()], 200);
    }

    public function getOptionsAuftrag()
    {
        $eintraegeModel = new EintraegeModel;
        return $this->respond(['optionsAuftrag' => $eintraegeModel->getOptionsAuftrag()], 200);
    }

    public function getOptionsMarketingkanal()
    {
        $eintraegeModel = new EintraegeModel;
        return $this->respond(['optionsMarketingkanal' => $eintraegeModel->getOptionsMarketingkanal()], 200);
    }

    public function getOptions()
    {
        $eintraegeModel = new EintraegeModel;
        return $this->respond(['options' => $eintraegeModel->getOptions()], 200);
    }

    public function getById($id)
    {
        $eintraegeModel = new EintraegeModel;
        return $this->respond($eintraegeModel->getById($id), 200);
    }

    /*public function getByIdDetailed($id)
    {
        $eintraegeModel = new EintraegeModel;
        return $this->respond(['eintrag' => $eintraegeModel->getByIdDetailed($id)], 200);
    }*/

    public function getColById($id, $colName)
    {
        $eintraegeModel = new EintraegeModel;
        return $this->respond(['col' => $eintraegeModel->getColById($id, $colName)]['col'][0]['val'], 200);
    }

    public function editEntry($id_eintrag)
    {
        $eintraegeModel = new EintraegeModel;
        $timestamp = gmdate("Y-m-d H:i:s");
        $userName = trim((string)$this->request->getVar('username'));
        if (!count($eintraegeModel->getUserId($userName))) {
            return $this->respond("User $userName does not exist.", 200);
        } else {
            $userId = (int)$eintraegeModel->getUserId($userName)[0]['id'];
        }
        $postedColumnValues = array(
            "datum" => trim((string)$this->request->getVar('datum')),
            "uhrzeitAnfrage" => trim((string)$this->request->getVar('uhrzeitAnfrage')),
            "uhrzeitBeantwortung" => trim((string)$this->request->getVar('uhrzeitBeantwortung')),
            "raus" => trim((string)$this->request->getVar('raus')),
            "anmerkung" => trim((string)$this->request->getVar('anmerkung')),
            "kaeufer_vorh" => trim((string)$this->request->getVar('kaeufer_vorh')),
            "marketingkanal" => trim((string)$this->request->getVar('marketingkanal')),
            "vermittler" => trim((string)$this->request->getVar('vermittler')),
            "nachname" => trim((string)$this->request->getVar('nachname')),
            "vorname" => trim((string)$this->request->getVar('vorname')),
            "ort" => trim((string)$this->request->getVar('ort')),
            "plz" => trim((string)$this->request->getVar('plz')),
            "strasse_hausnr" => trim((string)$this->request->getVar('strasse_hausnr')),
            "PREIS" => trim((string)$this->request->getVar('PREIS')),
            "email" => trim((string)$this->request->getVar('email')),
            "telefon" => trim((string)$this->request->getVar('telefon')),
            "termin" => trim((string)$this->request->getVar('termin')),
            "auftrag" => trim((string)$this->request->getVar('auftrag')),
            "notizVermerk" => trim((string)$this->request->getVar('notizVermerk')),
            "nachruf" => trim((string)$this->request->getVar('nachruf')),
            "bfvb" => trim((string)$this->request->getVar('bfvb')),
            "angebotsstatus" => trim((string)$this->request->getVar('angebotsstatus'))
        );

        $rules = [
            'datum' => ['rules' => 'required|valid_date[Y-m-d]'],
            'uhrzeitAnfrage' => ['rules' => 'permit_empty|max_length[64]'],
            'uhrzeitBeantwortung' => ['rules' => 'permit_empty|max_length[64]'],
            'raus' => ['rules' => 'permit_empty|max_length[64]'],
            'anmerkung' => ['rules' => 'permit_empty|max_length[2048]'],
            'kaeufer_vorh' => ['rules' => 'permit_empty|max_length[64]'],
            'marketingkanal' => ['rules' => 'permit_empty|integer|max_length[2]|greater_than[0]|less_than[99]'],
            'vermittler' => ['rules' => 'permit_empty|max_length[32]'],
            'nachname' => ['rules' => 'permit_empty|max_length[64]'],
            'vorname' => ['rules' => 'permit_empty|max_length[64]'],
            'ort' => ['rules' => 'permit_empty|max_length[64]'],
            'plz' => ['rules' => 'permit_empty|max_length[16]'],
            'strasse_hausnr' => ['rules' => 'permit_empty|max_length[64]'],
            'PREIS' => ['rules' => 'permit_empty|decimal'],
            /*'email' => ['rules' => 'permit_empty|max_length[64]|valid_email'],*/
            'email' => ['rules' => 'permit_empty|max_length[64]|max_length[64]'],
            'telefon' => ['rules' => 'permit_empty|max_length[64]'],
            'termin' => ['rules' => 'permit_empty|valid_date[Y-m-d H:i:s]'],
            'auftrag' => ['rules' => 'permit_empty|integer|max_length[2]|greater_than[0]|less_than[21]'],
            'notizVermerk' => ['rules' => 'permit_empty|max_length[2048]'],
            'nachruf' => ['rules' => 'permit_empty|max_length[2048]'],
            'bfvb' => ['rules' => 'permit_empty|max_length[2048]'],
            'angebotsstatus' => ['rules' => 'permit_empty|integer|max_length[1]|greater_than[0]|less_than[6]']
        ];

        if (!$eintraegeModel->idEintragExists($id_eintrag)) {
            return $this->respond(['eintrag' => 'Entry does not exist'], 404);
        }

        if ($this->validate($rules)) {
            $db = db_connect();
            $db->transBegin();
            $writePostedValuesToDB = $this->writePostedValuesToDB($postedColumnValues, $id_eintrag, $timestamp, $userId);
            if ($db->transStatus() === false) {
                $db->transRollback();
                return $this->respond(['error' => 'Entry could not be updated.'], 409);
            }
            $db->transCommit();
            return $this->respond(['timestamp' => $timestamp, 'updated' => $writePostedValuesToDB, 'eintrag' => $eintraegeModel->getAllSingle($id_eintrag)], 200);
        } else {
            $response = [
                "status" => 406,
                "error" => $this->validator->getErrors()
            ];
            return $this->respond($response, 406);
        }

    }

    public function addEntry()
    {
        $eintraegeModel = new EintraegeModel;
        $timestamp = gmdate("Y-m-d H:i:s");
        $userName = trim((string)$this->request->getVar('username'));
        if (!count($eintraegeModel->getUserId($userName))) {
            return $this->respond("User $userName does not exist.", 401);
        } else {
            $userId = (int)$eintraegeModel->getUserId($userName)[0]['id'];
        }
        $postedColumnValues = array(
            "datum" => trim((string)$this->request->getVar('datum')),
            "uhrzeitAnfrage" => trim((string)$this->request->getVar('uhrzeitAnfrage')),
            "uhrzeitBeantwortung" => trim((string)$this->request->getVar('uhrzeitBeantwortung')),
            "raus" => trim((string)$this->request->getVar('raus')),
            "anmerkung" => trim((string)$this->request->getVar('anmerkung')),
            "kaeufer_vorh" => trim((string)$this->request->getVar('kaeufer_vorh')),
            "marketingkanal" => trim((string)$this->request->getVar('marketingkanal')),
            "vermittler" => trim((string)$this->request->getVar('vermittler')),
            "nachname" => trim((string)$this->request->getVar('nachname')),
            "vorname" => trim((string)$this->request->getVar('vorname')),
            "ort" => trim((string)$this->request->getVar('ort')),
            "plz" => trim((string)$this->request->getVar('plz')),
            "strasse_hausnr" => trim((string)$this->request->getVar('strasse_hausnr')),
            "PREIS" => trim((string)$this->request->getVar('PREIS')),
            "email" => trim((string)$this->request->getVar('email')),
            "telefon" => trim((string)$this->request->getVar('telefon')),
            "termin" => trim((string)$this->request->getVar('termin')),
            "auftrag" => trim((string)$this->request->getVar('auftrag')),
            "notizVermerk" => trim((string)$this->request->getVar('notizVermerk')),
            "nachruf" => trim((string)$this->request->getVar('nachruf')),
            "bfvb" => trim((string)$this->request->getVar('bfvb')),
            "angebotsstatus" => trim((string)$this->request->getVar('angebotsstatus'))
        );

        $rules = [
            'datum' => ['rules' => 'required|valid_date[Y-m-d]'],
            'uhrzeitAnfrage' => ['rules' => 'permit_empty|max_length[64]'],
            'uhrzeitBeantwortung' => ['rules' => 'permit_empty|max_length[64]'],
            'raus' => ['rules' => 'permit_empty|max_length[64]'],
            'anmerkung' => ['rules' => 'permit_empty|max_length[2048]'],
            'marketingkanal' => ['rules' => 'permit_empty|integer|max_length[2]|greater_than[0]|less_than[99]'],
            'kaeufer_vorh' => ['rules' => 'permit_empty|max_length[64]'],
            'vermittler' => ['rules' => 'permit_empty|max_length[32]'],
            'nachname' => ['rules' => 'permit_empty|max_length[64]'],
            'vorname' => ['rules' => 'permit_empty|max_length[64]'],
            'ort' => ['rules' => 'permit_empty|max_length[64]'],
            'plz' => ['rules' => 'permit_empty|max_length[16]'],
            'strasse_hausnr' => ['rules' => 'permit_empty|max_length[64]'],
            'PREIS' => ['rules' => 'permit_empty|decimal'],
            /*'email' => ['rules' => 'permit_empty|max_length[64]|valid_email'],*/
            'email' => ['rules' => 'permit_empty|max_length[64]|max_length[64]'],
            'telefon' => ['rules' => 'permit_empty|max_length[64]'],
            'termin' => ['rules' => 'permit_empty|valid_date[Y-m-d H:i:s]'],
            'auftrag' => ['rules' => 'permit_empty|integer|max_length[2]|greater_than[0]|less_than[21]'],
            'notizVermerk' => ['rules' => 'permit_empty|max_length[2048]'],
            'nachruf' => ['rules' => 'permit_empty|max_length[2048]'],
            'bfvb' => ['rules' => 'permit_empty|max_length[2048]'],
            'angebotsstatus' => ['rules' => 'permit_empty|integer|max_length[1]|greater_than[0]|less_than[6]']
        ];


        if ($this->validate($rules)) {
            $db = db_connect();
            $db->transBegin();
            $idOfNewEntry = $eintraegeModel->addEntry($timestamp, $userId);
            if ($idOfNewEntry == "false") {
                $db->transRollback();
                return $this->respond('Entry could not be added.', 409);
            }
            $writePostedValuesToDB = $this->writePostedValuesToDB($postedColumnValues, $idOfNewEntry, $timestamp, $userId);
            if ($db->transStatus() === false) {
                $db->transRollback();
                return $this->respond('Entry could not be added.', 409);
            }
            $db->transCommit();
            return $this->respond(['timestamp' => $timestamp, 'updated' => $writePostedValuesToDB, 'eintrag' => $eintraegeModel->getAllSingle($idOfNewEntry)], 200);
        } else {
            $response = [
                "status" => 406,
                "error" => $this->validator->getErrors()
            ];
            return $this->respond($response, 406);
        }

    }

    public function getTotalNumberOfEntries()
    {
        $eintraegeModel = new EintraegeModel;
        return $this->respond($eintraegeModel->getTotalNumberOfEntries()[0]['totalNumberOfEntries'], 200);
    }

    public function sendCustomerInfo()
    {
        $eintraegeModel = new EintraegeModel;
        $attachment = '';
        $bccRecipient = "technik7@test.at";

        $recipient = trim((string)$this->request->getVar('recipient'));
        $betreff = "Ihre angefragten Unterlagen";
        $anrede = trim((string)$this->request->getVar('anrede'));
        $body = trim((string)$this->request->getVar('body'));
        $telefonbezug = trim((string)$this->request->getVar('telefonbezug'));
        $signatur = trim((string)$this->request->getVar('signatur'));
        $username = trim((string)$this->request->getVar('username'));
        $userVorname = '';
        $userNachname = '';
        $userEmail = '';

        if (!empty($eintraegeModel->getUserInfo($username))) {
            $userInfo = $eintraegeModel->getUserInfo($username)[0];
            $userVorname = $userInfo['vorname'];
            $userNachname = $userInfo['nachname'];
            $userEmail = $userInfo['email'];
        } else {
            return $this->respond('Invalid username', 401);
        }

        if ($signatur == "pers") {
            $signaturText = $userVorname . ' ' . $userNachname;
        } else if ($signatur == "team") {
            $signaturText = 'Ihr Office Team';
        }

        $msgBodyOhneTelefonbezug = '<!DOCTYPE html><body>
<html><head>
<meta http-equiv="content-type" content="text/html; ">
	</head>
	<body><div class="moz-text-html" lang="x-unicode">' . $anrede . ',<br><br>Herzlichen Dank für Ihre Anfrage.<br><br>

Gerne übermitteln wir die gewünschte Info.<br>
<br>
Für allfällige Rückfragen können Sie uns jederzeit gerne kontaktieren.<br>
<br>
<br>
Mit freundlichen Grüßen<br>
' . $signaturText . '<br><br>

<table style="font-size:10pt">
	<tbody><tr>
		<td>
			<span style="color:#FF9900;font-weight:bold">Office GmbH</span><br>
			Office GmbH<br>
			Teststrasse 3<br>
			4711 Musterstadt<br>
			M +43 699 123 45 678<br>
			T +43 4711 12 345		
		</td>
		<td>
			<img style="float:right; width:150px" src="https://www.test.at/checklistenversand/officelogo.png" alt="Office-Logo">
		</td>
	</tr>
	<t
		<td>
			<a href="mailto:office@test.at">office@test.at</a><br>
			<a href="www.test.at">www.test.at</a>
		</td>
		<td>
			<img style="float:right; width: 80px" src="https://www.test.at/checklistenversand/ingbuero.png" alt="Ing-Büro-Logo">
		</td>
	</tr>
</tbody></table></div></body></html>';
        $msgBodyMitTelefonbezug = '<!DOCTYPE html><body>
<html><head>
<meta http-equiv="content-type" content="text/html; ">
	</head>
	<body><div class="moz-text-html" lang="x-unicode">' . $anrede . ',<br><br>Herzlichen Dank für Ihre Anfrage.<br><br>

<br>
Für allfällige Rückfragen können Sie uns jederzeit gerne kontaktieren.<br>
<br>
<br>
Mit freundlichen Grüßen<br>
' . $signaturText . '<br><br>

<table style="font-size:10pt">
	<tbody><tr>
		<td>
			<span style="color:#FF9900;font-weight:bold">Office GmbH</span><br>
			Office GmbH<br>
			Teststrasse 3<br>
			4711 Musterstadt<br>
			M +43 699 123 45 678<br>
			T +43 4711 12 345		
		</td>
		<td>
			<img style="float:right; width:150px" src="https://www.test.at/checklistenversand/offficelogo.png" alt="Office-Logo">
		</td>
	</tr>
	<tr>
		<td>
			<a href="mailto:office@test.at">office@test.at</a><br>
			<a href="www.test.at">www.test.at</a>
		</td>
		<td>
			<img style="float:right; width: 80px" src="https://www.test.at/checklistenversand/ingbuero.png" alt="Ing-Büro-Logo">
		</td>
	</tr>
</tbody></table></div></body></html>';

        $msgBody = $msgBodyOhneTelefonbezug;
        if ($telefonbezug == "mit") {
            $msgBody = $msgBodyMitTelefonbezug;
        }

        $email = service('email');
        $email->setFrom('office@test.at', 'Office GmbH');
        //$email->setTo($recipient);
        $email->setTo('technik7@test.at');
        $email->setBCC($bccRecipient);
        $email->setSubject($betreff);
        //$email->setMessage(base64_decode($body));
        $email->setMessage($msgBody);
        $email->attach($attachment);
        $send = $email->send();

        //return base64_decode($body);
        return $this->respond($send, 200);


    }

    public function deleteEntry()
    {
        $id = trim((string)$this->request->getVar('id'));
        $loginname = trim((string)$this->request->getVar('username'));
        $eintraegeModel = new EintraegeModel;
        return $this->respond($eintraegeModel->deleteEntry($id, $loginname), 200);
    }

    public function getSales1()
    {
        $eintraegeModel = new EintraegeModel;
        return $this->respond(['eintraege' => $eintraegeModel->getSales1()], 200);
    }

    public function getSales2()
    {
        $eintraegeModel = new EintraegeModel;
        return $this->respond(['eintraege' => $eintraegeModel->getSales2()], 200);
    }

    public function getSalesByADMitarbeiter1($idADMitarbeiter)
    {
        $eintraegeModel = new EintraegeModel;
        return $this->respond(['eintraege' => $eintraegeModel->getSalesByADMitarbeiter1($idADMitarbeiter)], 200);
    }

    public function getSalesByADMitarbeiter2($idADMitarbeiter)
    {
        $eintraegeModel = new EintraegeModel;
        return $this->respond(['eintraege' => $eintraegeModel->getSalesByADMitarbeiter2($idADMitarbeiter)], 200);
    }

    public function getSales12()
    {
        $eintraegeModel = new EintraegeModel;
        $optionsAuftrag = trim((string)$this->request->getVar('optionsAuftrag'));
        return $this->respond(['eintraege' => $eintraegeModel->getSalesByOptionsAuftrag([1,2])], 200);
    }
    public function getSales345978910111214()
    {
        $eintraegeModel = new EintraegeModel;
        $optionsAuftrag = trim((string)$this->request->getVar('optionsAuftrag'));
        return $this->respond(['eintraege' => $eintraegeModel->getSalesByOptionsAuftrag([3,4,5,6,7,8,9,10,11,12,14])], 200);
    }
    public function getSales13()
    {
        $eintraegeModel = new EintraegeModel;
        $optionsAuftrag = trim((string)$this->request->getVar('optionsAuftrag'));
        return $this->respond(['eintraege' => $eintraegeModel->getSalesByOptionsAuftrag([13])], 200);
    }
    public function getSales15()
    {
        $eintraegeModel = new EintraegeModel;
        $optionsAuftrag = trim((string)$this->request->getVar('optionsAuftrag'));
        return $this->respond(['eintraege' => $eintraegeModel->getSalesByOptionsAuftrag([15])], 200);
    }
    public function getSales161718()
    {
        $eintraegeModel = new EintraegeModel;
        $optionsAuftrag = trim((string)$this->request->getVar('optionsAuftrag'));
        return $this->respond(['eintraege' => $eintraegeModel->getSalesByOptionsAuftrag([16,17,18])], 200);
    }
    public function getSales19()
    {
        $eintraegeModel = new EintraegeModel;
        $optionsAuftrag = trim((string)$this->request->getVar('optionsAuftrag'));
        return $this->respond(['eintraege' => $eintraegeModel->getSalesByOptionsAuftrag([19])], 200);
    }
    public function getSales20()
    {
        $eintraegeModel = new EintraegeModel;
        $optionsAuftrag = trim((string)$this->request->getVar('optionsAuftrag'));
        return $this->respond(['eintraege' => $eintraegeModel->getSalesByOptionsAuftrag([20])], 200);
    }

    public function getDateRange()
    {
        $eintraegeModel = new EintraegeModel;
        return $this->respond(['dateRange' => $eintraegeModel->getDateRange()], 200);
    }


    private function writePostedValuesToDB($postedColumnValues, $id_eintrag, $timestamp, $userId)
    {
        $eintraegeModel = new EintraegeModel;
        $updatetEntries = array();
        foreach ($postedColumnValues as $colName => $newValue) {
            $table = "eintraege_" . $colName;
            $queryCurrentVal = $eintraegeModel->getColById($id_eintrag, $colName);
            sizeof($queryCurrentVal) == 0 ? $currentVal = "" : $currentVal = trim((string)$queryCurrentVal[0]['val']);
            if ($newValue != $currentVal) {
                $editEintrag = $eintraegeModel->editEintag($table, $id_eintrag, $newValue, $timestamp, $userId);
                $updatetEntries[$colName] = $editEintrag;
            } else {
                $updatetEntries[$colName] = false;
            }
        }
        return $updatetEntries;
    }

}
