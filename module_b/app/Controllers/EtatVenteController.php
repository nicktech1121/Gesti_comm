<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\EtatVente;

class EtatVenteController extends Controller
{
    private EtatVente $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new EtatVente();
    }

    public function parJour(): void
    {
        $this->requireDroit('VENTE_ETAT_JOUR');
        $dateDebut = $this->get('date_debut', date('Y-m-d'));
        $dateFin   = $this->get('date_fin',   date('Y-m-d'));
        $lignes    = $this->model->parJour($dateDebut, $dateFin);
        $total     = array_sum(array_column($lignes, 'montant_ht'));
        $totalTva  = array_sum(array_column($lignes, 'montant_tva'));

        $this->render('ventes/etat/par_jour', [
            'title'     => 'État des ventes par jour',
            'lignes'    => $lignes,
            'total'     => $total,
            'totalTva'  => $totalTva,
            'dateDebut' => $dateDebut,
            'dateFin'   => $dateFin,
        ]);
    }

    public function annuel(): void
    {
        $this->requireDroit('VENTE_ETAT_ANNUEL');
        $annee  = (int)$this->get('annee', date('Y'));
        $lignes = $this->model->annuel($annee);
        $total  = array_sum(array_column($lignes, 'ca_ht'));

        $this->render('ventes/etat/annuel', [
            'title'  => 'État des ventes annuel ' . $annee,
            'lignes' => $lignes,
            'total'  => $total,
            'annee'  => $annee,
        ]);
    }

    public function imprimerJour(): void
    {
        $this->requireDroit('VENTE_ETAT_JOUR');
        $dateDebut = $this->get('date_debut', date('Y-m-d'));
        $dateFin   = $this->get('date_fin',   date('Y-m-d'));
        $lignes    = $this->model->parJour($dateDebut, $dateFin);
        $total     = array_sum(array_column($lignes, 'montant_ht'));
        $totalTva  = array_sum(array_column($lignes, 'montant_tva'));

        $this->render('ventes/etat/print_jour', [
            'lignes'    => $lignes,
            'total'     => $total,
            'totalTva'  => $totalTva,
            'dateDebut' => $dateDebut,
            'dateFin'   => $dateFin,
        ], 'print');
    }

    public function imprimerAnnuel(): void
    {
        $this->requireDroit('VENTE_ETAT_ANNUEL');
        $annee  = (int)$this->get('annee', date('Y'));
        $lignes = $this->model->annuel($annee);
        $total  = array_sum(array_column($lignes, 'ca_ht'));

        $this->render('ventes/etat/print_annuel', [
            'lignes' => $lignes,
            'total'  => $total,
            'annee'  => $annee,
        ], 'print');
    }
}
