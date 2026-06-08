<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\{VenteComptant, Client, Produit};

class VenteComptantController extends Controller
{
    private VenteComptant $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new VenteComptant();
    }

    public function index(): void
    {
        $this->requireDroit('VENTE_COMPTANT');
        $page    = (int)$this->get('page', 1);
        $filtres = [
            'date_debut' => $this->get('date_debut', date('Y-m-d')),
            'date_fin'   => $this->get('date_fin',   date('Y-m-d')),
        ];
        $result = $this->model->liste($page, 20, $filtres);

        $totalJour = $this->db->fetchOne("
            SELECT COALESCE(SUM(montant_ttc),0) AS total
            FROM ventes.ventes_comptant
            WHERE DATE(date_vente) = CURRENT_DATE AND supprime_le IS NULL
        ")['total'];

        $this->render('ventes/comptant/index', [
            'title'      => 'Ventes comptant',
            'ventes'     => $result['data'],
            'pagination' => $result,
            'filtres'    => $filtres,
            'totalJour'  => $totalJour,
        ]);
    }

    public function creer(): void
    {
        $this->requireDroit('VENTE_COMPTANT');

        if ($this->isPost()) {
            try {
                $data   = $this->buildFormData();
                $id     = $this->model->creer($data, $this->currentUserId());
                $this->flash('success', 'Vente enregistrée.');
                $this->redirect(url('ventecomptant', 'ticket', ['id' => $id]));
            } catch (\Throwable $e) {
                $this->flash('danger', 'Erreur : ' . $e->getMessage());
            }
        }

        $this->render('ventes/comptant/form', [
            'title'    => 'Nouvelle vente comptant',
            'clients'  => (new Client())->actifs(),
            'produits' => (new Produit())->actifs(),
        ]);
    }

    public function ticket(): void
    {
        $id = (int)$this->get('id');
        $vc = $this->model->detail($id);
        if (!$vc) { $this->flash('danger', 'Vente introuvable.'); $this->redirect(url('ventecomptant', 'index')); }
        $this->render('ventes/comptant/ticket', [
            'title' => 'Ticket – ' . $vc['numero'],
            'vc'    => $vc,
        ]);
    }

    public function imprimerTicket(): void
    {
        $id = (int)$this->get('id');
        $vc = $this->model->detail($id);
        if (!$vc) { $this->flash('danger', 'Vente introuvable.'); $this->redirect(url('ventecomptant', 'index')); }
        $this->render('ventes/comptant/print', ['vc' => $vc], 'print');
    }

    private function buildFormData(): array
    {
        $lignes  = [];
        $pids    = $_POST['produit_id']    ?? [];
        $qtes    = $_POST['quantite']      ?? [];
        $prix    = $_POST['prix_unitaire'] ?? [];
        $tvas    = $_POST['tva_taux']      ?? [];
        $remises = $_POST['remise_taux']   ?? [];
        foreach ($pids as $i => $pid) {
            if (empty($pid)) continue;
            $lignes[] = [
                'produit_id'   => (int)$pid,
                'quantite'     => (float)($qtes[$i]    ?? 0),
                'prix_unitaire'=> (float)($prix[$i]    ?? 0),
                'tva_taux'     => (float)($tvas[$i]    ?? 0),
                'remise_taux'  => (float)($remises[$i] ?? 0),
            ];
        }
        return [
            'client_id'      => (int)$this->post('client_id') ?: null,
            'mode_paiement'  => $this->post('mode_paiement', 'ESPECES'),
            'montant_percu'  => (float)$this->post('montant_percu'),
            'notes'          => $this->post('notes'),
            'lignes'         => $lignes,
        ];
    }
}
