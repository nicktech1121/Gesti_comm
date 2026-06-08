<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\{Produit, FamilleProduit, UniteMesure};

class ProduitController extends Controller
{
    private Produit $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new Produit();
    }

    public function index(): void
    {
        $this->requireDroit('STRUCT_LISTES');
        $page    = (int)$this->get('page', 1);
        $filtres = [
            'famille_id'   => $this->get('famille_id', ''),
            'type_produit' => $this->get('type_produit', ''),
            'search'       => $this->get('search', ''),
            'alerte_stock' => (bool)$this->get('alerte_stock', ''),
        ];
        $result   = $this->model->liste($page, 20, $filtres);
        $familles = (new FamilleProduit())->findAll('libelle');

        $this->render('structure/produit/index', [
            'title'      => 'Produits',
            'produits'   => $result['data'],
            'pagination' => $result,
            'filtres'    => $filtres,
            'familles'   => $familles,
        ]);
    }

    public function creer(): void
    {
        $this->requireDroit('STRUCT_PRODUIT_CRE');
        $pereId = (int)$this->get('pere_id', 0);
        $pere   = $pereId ? $this->model->findById($pereId) : null;

        if ($this->isPost()) {
            try {
                $id = $this->model->creer($_POST, $this->currentUserId());
                $this->flash('success', 'Produit créé avec succès.');
                $this->redirect(url('produit', 'detail', ['id' => $id]));
            } catch (\Throwable $e) {
                $this->flash('danger', $e->getMessage());
            }
        }
        $this->render('structure/produit/form', [
            'title'    => 'Nouveau produit',
            'produit'  => null,
            'pere'     => $pere,
            'familles' => (new FamilleProduit())->findAll('libelle'),
            'unites'   => (new UniteMesure())->toutes(),
            'peres'    => $this->db->fetchAll(
                "SELECT id, code, designation FROM structure.produits
                 WHERE type_produit='FRACTIONNE' AND supprime_le IS NULL AND produit_pere_id IS NULL
                 ORDER BY designation"
            ),
        ]);
    }

    public function modifier(): void
    {
        $this->requireDroit('STRUCT_PRODUIT_CRE');
        $id      = (int)$this->get('id');
        $produit = $this->model->detail($id);
        if (!$produit) { $this->flash('danger', 'Produit introuvable.'); $this->redirect(url('produit', 'index')); }

        if ($this->isPost()) {
            try {
                $this->model->modifier($id, $_POST);
                $this->flash('success', 'Produit modifié.');
                $this->redirect(url('produit', 'detail', ['id' => $id]));
            } catch (\Throwable $e) {
                $this->flash('danger', $e->getMessage());
            }
        }
        $this->render('structure/produit/form', [
            'title'    => 'Modifier – ' . $produit['designation'],
            'produit'  => $produit,
            'pere'     => null,
            'familles' => (new FamilleProduit())->findAll('libelle'),
            'unites'   => (new UniteMesure())->toutes(),
            'peres'    => $this->db->fetchAll(
                "SELECT id, code, designation FROM structure.produits
                 WHERE type_produit='FRACTIONNE' AND supprime_le IS NULL AND produit_pere_id IS NULL
                 AND id <> :id ORDER BY designation", [':id' => $id]
            ),
        ]);
    }

    public function detail(): void
    {
        $this->requireDroit('STRUCT_LISTES');
        $id      = (int)$this->get('id');
        $produit = $this->model->detail($id);
        if (!$produit) { $this->flash('danger', 'Produit introuvable.'); $this->redirect(url('produit', 'index')); }

        $this->render('structure/produit/detail', [
            'title'   => 'Produit – ' . $produit['designation'],
            'produit' => $produit,
            'fils_disponibles' => $this->db->fetchAll(
                "SELECT id, code, designation FROM structure.produits
                 WHERE supprime_le IS NULL AND id <> :id AND produit_pere_id IS NULL
                 ORDER BY designation", [':id' => $id]
            ),
        ]);
    }

    public function ajouterRegle(): void
    {
        $this->requireDroit('STRUCT_PRODUIT_CRE');
        $pereId = (int)$this->post('pere_id');
        $filsId = (int)$this->post('fils_id');
        $qte    = (float)$this->post('quantite_fils');
        try {
            $this->model->ajouterRegle($pereId, $filsId, $qte);
            $this->flash('success', 'Règle de fractionnement ajoutée.');
        } catch (\Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect(url('produit', 'detail', ['id' => $pereId]));
    }

    public function supprimerRegle(): void
    {
        $this->requireDroit('STRUCT_PRODUIT_CRE');
        $regleId = (int)$this->get('regle_id');
        $pereId  = (int)$this->get('pere_id');
        $this->model->supprimerRegle($regleId);
        $this->flash('success', 'Règle supprimée.');
        $this->redirect(url('produit', 'detail', ['id' => $pereId]));
    }

    public function fractionner(): void
    {
        $this->requireDroit('STRUCT_PRODUIT_CRE');
        $id = (int)$this->get('id');
        if ($this->isPost()) {
            try {
                $qte       = (float)$this->post('quantite_pere');
                $resultats = $this->model->fractionner($id, $qte, $this->currentUserId());
                $msg = 'Fractionnement effectué : ';
                $msg .= implode(', ', array_map(
                    fn($r) => fmtNum($r['quantite']) . ' ' . $r['fils_code'],
                    $resultats
                ));
                $this->flash('success', $msg);
            } catch (\Throwable $e) {
                $this->flash('danger', $e->getMessage());
            }
        }
        $this->redirect(url('produit', 'detail', ['id' => $id]));
    }

    public function supprimer(): void
    {
        $this->requireDroit('AUDIT_DELETE');
        try {
            $this->model->softDelete((int)$this->get('id'), $this->currentUserId());
            $this->flash('success', 'Produit supprimé (corbeille).');
        } catch (\Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect(url('produit', 'index'));
    }

    public function parFamille(): void
    {
        $this->requireDroit('STRUCT_LISTES');
        $familleId = (int)$this->get('famille_id');
        $famille   = $this->db->fetchOne(
            "SELECT * FROM structure.familles_produits WHERE id = :id", [':id' => $familleId]
        );
        if (!$famille) { $this->flash('danger', 'Famille introuvable.'); $this->redirect(url('familleproduit', 'index')); }
        $produits  = $this->model->parFamille($familleId);

        $this->render('structure/produit/par_famille', [
            'title'    => 'Produits – ' . $famille['libelle'],
            'famille'  => $famille,
            'produits' => $produits,
        ]);
    }

    public function stock(): void
    {
        $this->requireDroit('STRUCT_LISTES');
        $this->render('structure/produit/stock', [
            'title'   => 'Tableau de bord – Stock',
            'produits'=> $this->model->tableauBordStock(),
        ]);
    }

    public function imprimerListe(): void
    {
        $this->requireDroit('STRUCT_LISTES');
        $familleId = (int)$this->get('famille_id', 0);
        $famille   = $familleId ? $this->db->fetchOne(
            "SELECT * FROM structure.familles_produits WHERE id = :id", [':id' => $familleId]
        ) : null;
        $produits  = $familleId
            ? $this->model->parFamille($familleId)
            : $this->db->fetchAll("SELECT * FROM structure.v_produits_par_famille");

        $this->render('structure/produit/print_liste', [
            'produits' => $produits,
            'famille'  => $famille,
        ], 'print');
    }
}
