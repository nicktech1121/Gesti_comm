<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\VersementBanque;

class VersementController extends Controller
{
    private VersementBanque $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new VersementBanque();
    }

    public function index(): void
    {
        $this->requireDroit('STRUCT_LISTES');
        $page    = (int)$this->get('page', 1);
        $filtres = [
            'banque_id'  => $this->get('banque_id', ''),
            'date_debut' => $this->get('date_debut', date('Y-m-01')),
            'date_fin'   => $this->get('date_fin',   date('Y-m-d')),
        ];
        $result  = $this->model->liste($page, 20, $filtres);
        $banques = $this->db->fetchAll(
            "SELECT id, code, nom, solde FROM structure.banques
             WHERE est_actif=TRUE AND supprime_le IS NULL ORDER BY nom"
        );
        $totalPeriode = array_sum(array_column($result['data'], 'montant'));

        $this->render('structure/versement/index', [
            'title'        => 'Versements en banque',
            'versements'   => $result['data'],
            'pagination'   => $result,
            'filtres'      => $filtres,
            'banques'      => $banques,
            'totalPeriode' => $totalPeriode,
        ]);
    }

    public function creer(): void
    {
        $this->requireDroit('STRUCT_BANQUE_CRE');
        $banques = $this->db->fetchAll(
            "SELECT id, code, nom FROM structure.banques
             WHERE est_actif=TRUE AND supprime_le IS NULL ORDER BY nom"
        );
        if ($this->isPost()) {
            try {
                $this->model->creer($_POST, $this->currentUserId());
                $this->flash('success', 'Versement enregistré – solde banque mis à jour.');
                $this->redirect(url('versement', 'index'));
            } catch (\Throwable $e) {
                $this->flash('danger', $e->getMessage());
            }
        }
        $this->render('structure/versement/form', [
            'title'  => 'Nouveau versement en banque',
            'banques'=> $banques,
        ]);
    }

    /**
     * Action : etatperiode
     * Route  : ?controller=versement&action=etatperiode
     */
    public function etatperiode(): void
    {
        $this->requireDroit('STRUCT_LISTES');
        $dateDebut = $this->get('date_debut', date('Y-m-01'));
        $dateFin   = $this->get('date_fin',   date('Y-m-d'));
        $lignes    = $this->model->etatParPeriode($dateDebut, $dateFin);
        $total     = array_sum(array_column($lignes, 'montant'));

        $this->render('structure/versement/etat', [
            'title'     => 'État versements par période',
            'lignes'    => $lignes,
            'total'     => $total,
            'dateDebut' => $dateDebut,
            'dateFin'   => $dateFin,
        ]);
    }

    /**
     * Action : imprimeretat
     * Route  : ?controller=versement&action=imprimeretat
     */
    public function imprimeretat(): void
    {
        $this->requireDroit('STRUCT_LISTES');
        $dateDebut = $this->get('date_debut', date('Y-m-01'));
        $dateFin   = $this->get('date_fin',   date('Y-m-d'));
        $lignes    = $this->model->etatParPeriode($dateDebut, $dateFin);
        $total     = array_sum(array_column($lignes, 'montant'));

        $this->render('structure/versement/print', [
            'lignes'    => $lignes,
            'total'     => $total,
            'dateDebut' => $dateDebut,
            'dateFin'   => $dateFin,
        ], 'print');
    }
}
