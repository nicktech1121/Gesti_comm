<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Banque;

class BanqueController extends Controller
{
    private Banque $model;
    public function __construct() { parent::__construct(); $this->model = new Banque(); }

    public function index(): void
    {
        $this->requireDroit('STRUCT_LISTES');
        $page   = (int)$this->get('page', 1);
        $result = $this->model->liste($page);
        $this->render('structure/banque/index', [
            'title' => 'Banques', 'banques' => $result['data'], 'pagination' => $result,
        ]);
    }

    public function creer(): void
    {
        $this->requireDroit('STRUCT_BANQUE_CRE');
        if ($this->isPost()) {
            try {
                $this->model->creer($_POST, $this->currentUserId());
                $this->flash('success', 'Banque créée.');
                $this->redirect(url('banque', 'index'));
            } catch (\Throwable $e) { $this->flash('danger', $e->getMessage()); }
        }
        $this->render('structure/banque/form', ['title' => 'Nouvelle banque', 'banque' => null]);
    }

    public function modifier(): void
    {
        $this->requireDroit('STRUCT_BANQUE_CRE');
        $id     = (int)$this->get('id');
        $banque = $this->model->findById($id);
        if (!$banque) { $this->flash('danger', 'Introuvable.'); $this->redirect(url('banque', 'index')); }
        if ($this->isPost()) {
            try {
                $this->model->modifier($id, $_POST);
                $this->flash('success', 'Banque modifiée.');
                $this->redirect(url('banque', 'index'));
            } catch (\Throwable $e) { $this->flash('danger', $e->getMessage()); }
        }
        $this->render('structure/banque/form', [
            'title' => 'Modifier – ' . $banque['nom'], 'banque' => $banque,
        ]);
    }

    public function supprimer(): void
    {
        $this->requireDroit('AUDIT_DELETE');
        try {
            $this->model->softDelete((int)$this->get('id'), $this->currentUserId());
            $this->flash('success', 'Banque supprimée.');
        } catch (\Throwable $e) { $this->flash('danger', $e->getMessage()); }
        $this->redirect(url('banque', 'index'));
    }

    public function imprimer(): void
    {
        $this->requireDroit('STRUCT_LISTES');
        $banques = $this->model->findAll('nom');
        $this->render('structure/banque/print', ['banques' => $banques], 'print');
    }
}
