<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\EtatAchat;

class EtatAchatController extends Controller
{
    private EtatAchat $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new EtatAchat();
    }

    /** État des achats par jour */
    public function parJour(): void
    {
        $this->requireDroit('APPRO_ETAT_JOUR');

        $dateDebut = $this->get('date_debut', date('Y-m-d'));
        $dateFin   = $this->get('date_fin',   date('Y-m-d'));
        $lignes    = $this->model->parJour($dateDebut, $dateFin);
        $totaux    = $this->model->totalParJour($dateDebut);
        $total     = array_sum(array_column($lignes, 'montant_ht'));

        $this->render('approvisionnement/etat/par_jour', [
            'title'     => 'État des achats par jour',
            'lignes'    => $lignes,
            'totaux'    => $totaux,
            'total'     => $total,
            'dateDebut' => $dateDebut,
            'dateFin'   => $dateFin,
        ]);
    }

    /** État des achats annuel */
    public function annuel(): void
    {
        $this->requireDroit('APPRO_ETAT_ANNUEL');

        $annee  = (int)$this->get('annee', date('Y'));
        $lignes = $this->model->annuel($annee);
        $total  = array_sum(array_column($lignes, 'montant_ht'));

        $this->render('approvisionnement/etat/annuel', [
            'title'  => 'État des achats annuel ' . $annee,
            'lignes' => $lignes,
            'total'  => $total,
            'annee'  => $annee,
        ]);
    }

    public function imprimerJour(): void
    {
        $this->requireDroit('APPRO_ETAT_JOUR');
        $dateDebut = $this->get('date_debut', date('Y-m-d'));
        $dateFin   = $this->get('date_fin',   date('Y-m-d'));
        $lignes    = $this->model->parJour($dateDebut, $dateFin);
        $total     = array_sum(array_column($lignes, 'montant_ht'));

        $this->render('approvisionnement/etat/print_jour', [
            'lignes'    => $lignes,
            'total'     => $total,
            'dateDebut' => $dateDebut,
            'dateFin'   => $dateFin,
        ], 'print');
    }

    public function imprimerAnnuel(): void
    {
        $this->requireDroit('APPRO_ETAT_ANNUEL');
        $annee  = (int)$this->get('annee', date('Y'));
        $lignes = $this->model->annuel($annee);
        $total  = array_sum(array_column($lignes, 'montant_ht'));

        $this->render('approvisionnement/etat/print_annuel', [
            'lignes' => $lignes,
            'total'  => $total,
            'annee'  => $annee,
        ], 'print');
    }
}
