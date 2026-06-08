<?php
/**
 * Fonctions utilitaires globales – Module A
 */

// -----------------------------------------------------------------------
// Sécurité / Nettoyage
// -----------------------------------------------------------------------

/**
 * Échappe une chaîne pour l'affichage HTML.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Nettoie une saisie utilisateur (trim + strip_tags).
 */
function clean(mixed $value): string
{
    return trim(strip_tags((string) $value));
}

// -----------------------------------------------------------------------
// Formatage
// -----------------------------------------------------------------------

/**
 * Formate un montant en FCFA (XAF).
 */
function money(mixed $amount): string
{
    return number_format((float) $amount, 0, ',', ' ') . ' F';
}

/**
 * Formate une date PostgreSQL → JJ/MM/AAAA.
 */
function fmtDate(?string $date): string
{
    if (empty($date)) return '–';
    $d = new DateTime($date);
    return $d->format('d/m/Y');
}

/**
 * Formate un nombre décimal.
 */
function fmtNum(mixed $n, int $dec = 3): string
{
    return number_format((float) $n, $dec, ',', ' ');
}

// -----------------------------------------------------------------------
// URL
// -----------------------------------------------------------------------

function url(string $controller, string $action = 'index', array $params = []): string
{
    $qs = http_build_query(array_merge(
        ['controller' => $controller, 'action' => $action],
        $params
    ));
    return BASE_URL . '/index.php?' . $qs;
}

// -----------------------------------------------------------------------
// Flash message
// -----------------------------------------------------------------------

function flash_pop(): ?array
{
    if (session_status() === PHP_SESSION_NONE) session_start();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// -----------------------------------------------------------------------
// Pagination HTML
// -----------------------------------------------------------------------

function pagination(array $meta, string $controller, string $action, array $extra = []): string
{
    if ($meta['last_page'] <= 1) return '';

    $html  = '<nav><ul class="pagination pagination-sm mb-0">';
    $cur   = $meta['current_page'];
    $last  = $meta['last_page'];

    $prev = $cur > 1    ? url($controller, $action, array_merge($extra, ['page' => $cur - 1])) : '#';
    $next = $cur < $last ? url($controller, $action, array_merge($extra, ['page' => $cur + 1])) : '#';

    $html .= '<li class="page-item' . ($cur === 1 ? ' disabled' : '') . '">'
           . '<a class="page-link" href="' . $prev . '">‹</a></li>';

    for ($i = max(1, $cur - 2); $i <= min($last, $cur + 2); $i++) {
        $active = $i === $cur ? ' active' : '';
        $link   = url($controller, $action, array_merge($extra, ['page' => $i]));
        $html  .= "<li class=\"page-item$active\"><a class=\"page-link\" href=\"$link\">$i</a></li>";
    }

    $html .= '<li class="page-item' . ($cur === $last ? ' disabled' : '') . '">'
           . '<a class="page-link" href="' . $next . '">›</a></li>';
    $html .= '</ul></nav>';

    return $html;
}

// -----------------------------------------------------------------------
// Badge statut
// -----------------------------------------------------------------------

function statutBadge(string $statut): string
{
    $map = [
        'BROUILLON'     => 'secondary',
        'CONFIRME'      => 'primary',
        'RECU_PARTIEL'  => 'warning',
        'RECU_TOTAL'    => 'success',
        'EN_COURS'      => 'info',
        'VALIDE'        => 'success',
        'ANNULE'        => 'danger',
        'NON_REGLE'     => 'danger',
        'PARTIEL'       => 'warning',
        'REGLE'         => 'success',
        'COMMANDE'      => 'primary',
        'DON'           => 'info',
        'AJUSTEMENT'    => 'warning',
    ];
    $color = $map[$statut] ?? 'secondary';
    return "<span class=\"badge bg-$color\">" . e($statut) . "</span>";
}
