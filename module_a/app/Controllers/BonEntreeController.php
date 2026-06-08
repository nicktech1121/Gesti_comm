<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\BonEntree;

class BonEntreeController extends Controller
{
    private BonEntree $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new BonEntree();
    }

    public function index(): void
    {
        $page   = (int)$this->get('page', 1);
        $result = $this->model->liste($page);

        $this->render('approvisionnement/be/index', [
            'title'      => "Bons d'entrée stock",
            'bons'       => $result['data'],
            'pagination' => $result,
        ]);
    }

    public function detail(): void
    {
        $id = (int)$this->get('id');
        $be = $this->model->detail($id);
        if (!$be) {
            $this->flash('danger', 'Introuvable.');
            $this->redirect(url('bonentree', 'index'));
        }

        $this->render('approvisionnement/be/detail', [
            'title' => "Bon d'entrée – " . $be['numero'],
            'be'    => $be,
        ]);
    }

    public function imprimer(): void
    {
        $this->requireDroit('APPRO_BE_PRINT');
        $be = $this->model->detail((int)$this->get('id'));
        if (!$be) {
            $this->flash('danger', 'Introuvable.');
            $this->redirect(url('bonentree', 'index'));
        }
        $this->render('approvisionnement/be/print', ['be' => $be], 'print');
    }
}
