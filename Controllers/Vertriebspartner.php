<?php

namespace App\Controllers;

use App\Models\EintraegeModel;
use App\Models\VertriebspartnerModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\RequestInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Vertriebspartner extends BaseController
{
    use ResponseTrait;

    public function getAll()
    {
        $vertriebspartnerModel = new VertriebspartnerModel;
        return $this->respond(['eintraege' => $vertriebspartnerModel->getAll()], 200);
    }

    public function getBySearchTerm()
    {
        $vertriebspartnerModel = new VertriebspartnerModel;
        $searchTerm = trim((string)$this->request->getVar('searchTerm'));

        return $this->respond($vertriebspartnerModel->getBySearchTerm($searchTerm), 200);
    }

    public function getEntries()
    {
        $vertriebspartnerModel = new VertriebspartnerModel;
        $postedColumnValues = array(
            "searchTerm" => trim((string)$this->request->getVar('searchTerm')),
            "orderBy" => trim((string)$this->request->getVar('orderBy')),
            "sortOrder" => trim((string)$this->request->getVar('sortOrder')),
            "pageSize" => trim((string)$this->request->getVar('pageSize')),
            "cursor" => trim((string)$this->request->getVar('cursor'))
        );

        $rules = [
            'searchTerm' => ['rules' => 'permit_empty|max_length[64]'],
            'orderBy' => ['rules' => 'permit_empty'],
            'sortOrder' => ['rules' => 'permit_empty'],
            'pageSize' => ['rules' => 'permit_empty|max_length[4]'],
            'cursor' => ['rules' => 'permit_empty|max_length[32]']
        ];

        if ($this->validate($rules)) {
            $searchTerm = empty($postedColumnValues['searchTerm']) ? '' : $postedColumnValues['searchTerm'];
            $orderBy = empty($postedColumnValues['orderBy']) ? 'id' : $postedColumnValues['orderBy'];
            $sortOrder = empty($postedColumnValues['sortOrder']) || ($postedColumnValues['sortOrder'] != 'asc') ? 'desc' : $postedColumnValues['sortOrder'];
            $pageSize = empty($postedColumnValues['pageSize']) ? 100 : $postedColumnValues['pageSize'];
            $cursor = $postedColumnValues['cursor'];
            return $this->respond($vertriebspartnerModel->getEntries($searchTerm, $orderBy, $sortOrder, $pageSize, $cursor), 200);
        } else {
            $response = [
                "status" => 406,
                "error" => $this->validator->getErrors()
            ];
            return $this->respond($response, 406);
        }

    }

    public function getEntriesDPD()
    {
        $vertriebspartnerModel = new VertriebspartnerModel;
        $postedColumnValues = array(
            "searchTerm" => trim((string)$this->request->getVar('searchTerm')),
            "orderBy" => trim((string)$this->request->getVar('orderBy')),
            "sortOrder" => trim((string)$this->request->getVar('sortOrder')),
            "pageSize" => trim((string)$this->request->getVar('pageSize')),
            "cursor" => trim((string)$this->request->getVar('cursor'))
        );

        $rules = [
            'searchTerm' => ['rules' => 'permit_empty|max_length[64]'],
            'orderBy' => ['rules' => 'permit_empty'],
            'sortOrder' => ['rules' => 'permit_empty'],
            'pageSize' => ['rules' => 'permit_empty|max_length[4]'],
            'cursor' => ['rules' => 'permit_empty|max_length[32]']
        ];

        if ($this->validate($rules)) {
            $searchTerm = empty($postedColumnValues['searchTerm']) ? '' : $postedColumnValues['searchTerm'];
            $orderBy = empty($postedColumnValues['orderBy']) ? 'id' : $postedColumnValues['orderBy'];
            $sortOrder = empty($postedColumnValues['sortOrder']) || ($postedColumnValues['sortOrder'] != 'asc') ? 'desc' : $postedColumnValues['sortOrder'];
            $pageSize = empty($postedColumnValues['pageSize']) ? 100 : $postedColumnValues['pageSize'];
            $cursor = $postedColumnValues['cursor'];
            return $this->respond($vertriebspartnerModel->getEntriesDPD($searchTerm, $orderBy, $sortOrder, $pageSize, $cursor), 200);
        } else {
            $response = [
                "status" => 406,
                "error" => $this->validator->getErrors()
            ];
            return $this->respond($response, 406);
        }

    }

    public function getById($id)
    {
        $vertriebspartnerModel = new VertriebspartnerModel;
        return $this->respond($vertriebspartnerModel->getById($id), 200);
    }

    public function getAllSingle($id)
    {
        $vertriebspartnerModel = new VertriebspartnerModel;
        return $this->respond(['eintrag' => $vertriebspartnerModel->getAllSingle($id)], 200);
    }

    public function getOptionsVermittler() {
        $vertriebspartnerModel = new VertriebspartnerModel;
        return $this->respond(['options' => $vertriebspartnerModel->getOptionsVermittler()], 200);
    }

    public function editEntry($id_eintrag)
    {
        $vertriebspartnerModel = new VertriebspartnerModel;
        $eintraegeModel = new EintraegeModel;
        $timestamp = gmdate("Y-m-d H:i:s");
        $userName = trim((string)$this->request->getVar('username'));
        if (!count($eintraegeModel->getUserId($userName))) {
            return $this->respond("User $userName does not exist.", 200);
        } else {
            $userId = (int)$eintraegeModel->getUserId($userName)[0]['id'];
        }
        $postedColumnValues = array(
            "firma" => trim((string)$this->request->getVar('firma')),
            "anrede" => trim((string)$this->request->getVar('anrede')),
            "titel_vor" => trim((string)$this->request->getVar('titel_vor')),
            "vorname" => trim((string)$this->request->getVar('vorname')),
            "nachname" => trim((string)$this->request->getVar('nachname')),
            "titel_nach" => trim((string)$this->request->getVar('titel_nach')),
            "strasse_hausnr" => trim((string)$this->request->getVar('strasse_hausnr')),
            "plz" => trim((string)$this->request->getVar('plz')),
            "ort" => trim((string)$this->request->getVar('ort')),
            "telefon" => trim((string)$this->request->getVar('telefon')),
            "email" => trim((string)$this->request->getVar('email')),
            "anmerkung" => trim((string)$this->request->getVar('anmerkung')),
            "keine_werbung" => trim((string)$this->request->getVar('keine_werbung')),
            "vermittelt_von" => trim((string)$this->request->getVar('vermittelt_von'))
        );

        $rules = [
            'firma' => ['rules' => 'permit_empty|max_length[64]'],
            'anrede' => ['rules' => 'permit_empty|max_length[16]'],
            'titel_vor' => ['rules' => 'permit_empty|max_length[16]'],
            'vorname' => ['rules' => 'permit_empty|max_length[32]'],
            'nachname' => ['rules' => 'permit_empty|max_length[32]'],
            'titel_nach' => ['rules' => 'permit_empty|max_length[16]'],
            'strasse_hausnr' => ['rules' => 'permit_empty|max_length[64]'],
            'plz' => ['rules' => 'permit_empty|max_length[16]'],
            'ort' => ['rules' => 'permit_empty|max_length[64]'],
            'telefon' => ['rules' => 'permit_empty|max_length[64]'],
            'email' => ['rules' => 'permit_empty|max_length[64]|valid_email'],
            'anmerkung' => ['rules' => 'permit_empty|max_length[2048]'],
            'keine_werbung' => ['rules' => 'permit_empty|max_length[2]'],
            'vermittelt_von' => ['rules' => 'permit_empty|max_length[2]']
        ];

        if (!$vertriebspartnerModel->idEintragExists($id_eintrag)) {
            return $this->respond(['eintrag' => 'Entry ' . $id_eintrag . ' does not exist'], 200);
        }

        if ($this->validate($rules)) {
            $writePostedValuesToDB = $this->writePostedValuesToDB($postedColumnValues, $id_eintrag, $timestamp, $userId);
            return $this->respond(['timestamp' => $timestamp, 'updated' => $writePostedValuesToDB, 'eintrag' => $vertriebspartnerModel->getAllSingle($id_eintrag)], 200);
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
        $vertriebspartnerModel = new VertriebspartnerModel;
        $eintraegeModel = new EintraegeModel;
        $timestamp = gmdate("Y-m-d H:i:s");
        $userName = trim((string)$this->request->getVar('username'));
        if (!count($eintraegeModel->getUserId($userName))) {
            return $this->respond("User $userName does not exist.", 200);
        } else {
            $userId = (int)$eintraegeModel->getUserId($userName)[0]['id'];
        }
        $maxKundennr = $vertriebspartnerModel->getMaxKundennr()[0]['maxKundennr'];
        $maxKundennr++;

        $postedColumnValues = array(
            "kundennr" => $maxKundennr,
            "firma" => trim((string)$this->request->getVar('firma')),
            "anrede" => trim((string)$this->request->getVar('anrede')),
            "titel_vor" => trim((string)$this->request->getVar('titel_vor')),
            "vorname" => trim((string)$this->request->getVar('vorname')),
            "nachname" => trim((string)$this->request->getVar('nachname')),
            "titel_nach" => trim((string)$this->request->getVar('titel_nach')),
            "strasse_hausnr" => trim((string)$this->request->getVar('strasse_hausnr')),
            "plz" => trim((string)$this->request->getVar('plz')),
            "ort" => trim((string)$this->request->getVar('ort')),
            "telefon" => trim((string)$this->request->getVar('telefon')),
            "email" => trim((string)$this->request->getVar('email')),
            "anmerkung" => trim((string)$this->request->getVar('anmerkung')),
            "keine_werbung" => trim((string)$this->request->getVar('keine_werbung')),
            "vermittelt_von" => trim((string)$this->request->getVar('vermittelt_von'))
        );

        $rules = [
            'firma' => ['rules' => 'permit_empty|max_length[64]'],
            'anrede' => ['rules' => 'permit_empty|max_length[16]'],
            'titel_vor' => ['rules' => 'permit_empty|max_length[16]'],
            'vorname' => ['rules' => 'permit_empty|max_length[32]'],
            'nachname' => ['rules' => 'permit_empty|max_length[32]'],
            'titel_nach' => ['rules' => 'permit_empty|max_length[16]'],
            'strasse_hausnr' => ['rules' => 'permit_empty|max_length[64]'],
            'plz' => ['rules' => 'permit_empty|max_length[16]'],
            'ort' => ['rules' => 'permit_empty|max_length[64]'],
            'telefon' => ['rules' => 'permit_empty|max_length[64]'],
            'email' => ['rules' => 'permit_empty|max_length[64]|valid_email'],
            'anmerkung' => ['rules' => 'permit_empty|max_length[255]'],
            'keine_werbung' => ['rules' => 'permit_empty|max_length[255]'],
            'vermittelt_von' => ['rules' => 'permit_empty|max_length[255]']
        ];

        if ($this->validate($rules)) {
            $idOfNewEntry = $vertriebspartnerModel->addEntry($timestamp, $userId);
            if ($idOfNewEntry == "false") {
                return $this->respond('Entry could not be added.', 200);
            }
            $writePostedValuesToDB = $this->writePostedValuesToDB($postedColumnValues, $idOfNewEntry, $timestamp, $userId);
            return $this->respond(['timestamp' => $timestamp, 'updated' => $writePostedValuesToDB, 'eintrag' => $vertriebspartnerModel->getAllSingle($idOfNewEntry)], 200);
        } else {
            $response = [
                "status" => 406,
                "error" => $this->validator->getErrors()
            ];
            return $this->respond($response, 406);
        }

    }

    public function deleteEntry()
    {
        $id = trim((string)$this->request->getVar('id'));
        $loginname = trim((string)$this->request->getVar('username'));
        $vertriebspartnerModel = new VertriebspartnerModel;
        return $this->respond($vertriebspartnerModel->deleteEntry($id, $loginname), 200);
    }

    public function getTotalNumberOfEntries()
    {
        $vertriebspartnerModel = new VertriebspartnerModel;
        return $this->respond($vertriebspartnerModel->getTotalNumberOfEntries()[0]['totalNumberOfEntries'], 200);
    }

    public function getMaxKundennr()
    {
        $vertriebspartnerModel = new VertriebspartnerModel;
        return $this->respond($vertriebspartnerModel->getMaxKundennr()[0]['maxKundennr'], 200);
    }

    private function writePostedValuesToDB($postedColumnValues, $id_eintrag, $timestamp, $userId)
    {
        $vertriebspartnerModel = new VertriebspartnerModel();
        $updatetEntries = array();
        foreach ($postedColumnValues as $colName => $newValue) {
            $table = "vertriebspartner_" . $colName;
            $queryCurrentVal = $vertriebspartnerModel->getColById($id_eintrag, $colName);
            sizeof($queryCurrentVal) == 0 ? $currentVal = "" : $currentVal = trim((string)$queryCurrentVal[0]['val']);
            if ($newValue != $currentVal) {
                $editEintag = $vertriebspartnerModel->editEintag($table, $id_eintrag, $newValue, $timestamp, $userId);
                $updatetEntries[$colName] = $editEintag;
            } else {
                $updatetEntries[$colName] = false;
            }
        }
        return $updatetEntries;
    }

}
