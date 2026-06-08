<?php

namespace Controllers;

use Core\Controller;
use Models\Utilisateur;
use Models\Groupe;

/**
 * Tableau de bord Module D
 */
class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $utilisateurModel = new Utilisateur();
        $groupeModel      = new Groupe();

        $stats        = $utilisateurModel->getStats();
        $journal      = $utilisateurModel->getJournal(10);
        $nbGroupes    = count($groupeModel->tousActifs());

        $this->render('utilisateurs/dashboard', [
            'stats'     => $stats,
            'journal'   => $journal,
            'nbGroupes' => $nbGroupes,
            'pageTitle' => 'Tableau de bord',
        ]);
    }
}
