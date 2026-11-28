<?php
/**
 * REUSABLE COLLECTION PAGE
 * Renders the E-Journals, Theses and Dissertation, and Research Repository
 * pages (hero, search, filters, sort, results list, pagination).
 *
 * Usage (from a file inside /pages):
 *     $collectionKey = 'ejournals';
 *     require __DIR__ . '/../shared-pages/collection-page.php';
 */

require __DIR__ . '/../data/collections.php';

if (!isset($collectionKey) || !isset($COLLECTIONS[$collectionKey])) {
    http_response_code(404);
    exit('Collection not found.');
}

$collection = $COLLECTIONS[$collectionKey];
$perPage    = 5;


/* ------------------------------------------------------------------
   READ AND VALIDATE REQUEST (search, filters, sort, page)
------------------------------------------------------------------ */

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Works with or without the mbstring extension
function text_lower($text)
{
    return function_exists('mb_strtolower') ? mb_strtolower($text, 'UTF-8') : strtolower($text);
}

function text_cut($text, $length)
{
    return function_exists('mb_substr') ? mb_substr($text, 0, $length, 'UTF-8') : substr($text, 0, $length);
}

$search = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$search = text_cut($search, 100);

$sortOptions = [
    'newest' => 'Newest First',
    'oldest' => 'Oldest First',
    'az'     => 'Title (A-Z)',
    'za'     => 'Title (Z-A)',
];
$sort = isset($_GET['sort'], $sortOptions[$_GET['sort']]) ? $_GET['sort'] : 'newest';

// Only keep checked values that really exist in each filter group
$selected = [];
foreach ($collection['filters'] as $group) {
    $values = isset($_GET[$group['param']]) && is_array($_GET[$group['param']])
        ? $_GET[$group['param']] : [];
    $selected[$group['param']] = array_values(array_intersect($group['options'], array_map('strval', $values)));
}


/* ------------------------------------------------------------------
   FILTER, SEARCH AND SORT
   Within one filter group the checked options are OR-ed;
   different groups are AND-ed.
------------------------------------------------------------------ */

function matches_group(array $record, array $group, array $checked)
{
    if (empty($checked)) {
        return true;
    }

    $value = (string) $record[$group['field']];

    foreach ($checked as $option) {

        if (($group['type'] ?? '') === 'year') {
            if ($option === 'Earlier' ? (int) $value < 2022 : $value === $option) {
                return true;
            }
            continue;
        }

        if ($option === 'Other') {
            // "Other" = anything that is not one of the named options
            $named = array_diff($group['options'], ['Other']);
            if (!in_array($value, $named, true)) {
                return true;
            }
            continue;
        }

        if ($value === $option) {
            return true;
        }
    }

    return false;
}

$results = array_values(array_filter($collection['records'], function ($record) use ($collection, $selected, $search) {

    if ($search !== '') {
        $haystack = text_lower($record['title'] . ' ' . $record['authors'] . ' ' . $record['year'] . ' ' . $record['type']);
        foreach (preg_split('/\s+/', text_lower($search)) as $word) {
            if ($word !== '' && strpos($haystack, $word) === false) {
                return false;
            }
        }
    }

    foreach ($collection['filters'] as $group) {
        if (!matches_group($record, $group, $selected[$group['param']])) {
            return false;
        }
    }

    return true;
}));

// PHP's sort is stable, so equal years keep their original order
usort($results, function ($a, $b) use ($sort) {
    switch ($sort) {
        case 'oldest': return $a['year'] <=> $b['year'];
        case 'az':     return strcasecmp($a['title'], $b['title']);
        case 'za':     return strcasecmp($b['title'], $a['title']);
        default:       return $b['year'] <=> $a['year'];
    }
});


/* ------------------------------------------------------------------
   PAGINATION
------------------------------------------------------------------ */

$total       = count($results);
$totalPages  = max(1, (int) ceil($total / $perPage));
$currentPage = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$currentPage = min(max($currentPage, 1), $totalPages);
$offset      = ($currentPage - 1) * $perPage;
$pageItems   = array_slice($results, $offset, $perPage);

// Build a URL that keeps the current search/filters/sort
function page_url($page)
{
    $query = $_GET;
    $query['page'] = $page;
    return '?' . http_build_query($query);
}

// Page numbers: 1 2 3 4 5 … 10
function pagination_items($current, $last)
{
    if ($last <= 5) {
        return range(1, $last);
    }
    if ($current <= 3) {
        return array_merge(range(1, 5), ['...', $last]);
    }
    if ($current >= $last - 2) {
        return array_merge([1, '...'], range($last - 4, $last));
    }
    return [1, '...', $current - 1, $current, $current + 1, '...', $last];
}

$hasActiveFilters = false;
foreach ($selected as $values) {
    if (!empty($values)) { $hasActiveFilters = true; break; }
}

// "Reset Filters" clears the checkboxes but keeps search and sort
$resetQuery = array_filter(['q' => $search, 'sort' => $sort !== 'newest' ? $sort : '']);
$resetUrl   = '?' . http_build_query($resetQuery);

$pageTitle = $collection['page_title'];
$activeNav = 'none';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | PUP E-Library</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/headerfooter.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/collection.css">
</head>

<body>

    <!-- Header -->
    <?php include __DIR__ . '/header.php'; ?>


    <!-- Page Banner -->
    <section class="lib-banner">
        <div class="lib-banner-overlay"></div>

        <div class="lib-banner-content">
            <div class="lib-banner-icon">
                <i class="bi bi-book"></i>
            </div>

            <div class="lib-banner-text">
                <h1><?= e($pageTitle) ?></h1>
                <p><?= e($collection['description']) ?></p>
            </div>
        </div>
    </section>


    <main class="lib-main">

        <form method="get" id="libraryForm" class="lib-form" action="">

            <!-- Back + Search -->
            <div class="lib-toolbar">

                <a href="../index.php" class="lib-back">
                    <i class="bi bi-chevron-left"></i> Back
                </a>

                <div class="lib-search">
                    <i class="bi bi-search lib-search-icon"></i>

                    <input type="search"
                           name="q"
                           value="<?= e($search) ?>"
                           placeholder="<?= e($collection['placeholder']) ?>"
                           aria-label="Search <?= e($collection['noun']) ?>"
                           maxlength="100">

                    <button type="submit" aria-label="Search">
                        <i class="bi bi-search"></i>
                    </button>
                </div>

            </div>


            <div class="lib-layout">

                <!-- Filter Sidebar -->
                <aside class="lib-filters" aria-label="Filter results">

                    <h2 class="lib-filters-title">
                        <i class="bi bi-funnel"></i> Filter Results
                    </h2>

                    <?php foreach ($collection['filters'] as $group): ?>
                        <fieldset class="lib-filter-group">
                            <legend><?= e($group['label']) ?></legend>

                            <?php foreach ($group['options'] as $i => $option):
                                $id = $group['param'] . '-' . $i; ?>
                                <div class="lib-check">
                                    <input type="checkbox"
                                           id="<?= e($id) ?>"
                                           name="<?= e($group['param']) ?>[]"
                                           value="<?= e($option) ?>"
                                           <?= in_array($option, $selected[$group['param']], true) ? 'checked' : '' ?>>
                                    <label for="<?= e($id) ?>"><?= e($option) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </fieldset>
                    <?php endforeach; ?>

                    <a href="<?= e($resetUrl) ?>" class="lib-reset">
                        <i class="bi bi-arrow-repeat"></i> Reset Filters
                    </a>

                    <noscript>
                        <button type="submit" class="lib-apply">Apply Filters</button>
                    </noscript>

                </aside>


                <!-- Results -->
                <section class="lib-results" aria-live="polite">

                    <div class="lib-sort">
                        <label for="sort">Sort by:</label>

                        <div class="lib-select">
                            <select name="sort" id="sort">
                                <?php foreach ($sortOptions as $value => $label): ?>
                                    <option value="<?= e($value) ?>" <?= $sort === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                    </div>


                    <?php if ($total === 0): ?>

                        <div class="lib-empty">
                            <i class="bi bi-journal-x"></i>
                            <h3>No <?= e($collection['noun']) ?> found</h3>
                            <p>Try a different keyword or remove some filters.</p>
                            <a href="<?= e($search !== '' ? '?' : $resetUrl) ?>" class="lib-empty-link">Clear search and filters</a>
                        </div>

                    <?php else: ?>

                        <div class="lib-list">
                            <?php foreach ($pageItems as $item): ?>
                                <article class="lib-item">

                                    <div class="lib-item-icon">
                                        <i class="bi bi-book"></i>
                                    </div>

                                    <div class="lib-item-body">
                                        <h3 title="<?= e($item['title']) ?>"><?= e($item['title']) ?></h3>

                                        <p class="lib-item-meta">
                                            <?= e($item['authors']) ?>
                                            <span class="lib-dot">&bull;</span>
                                            <?= e($item['year']) ?>
                                        </p>

                                        <span class="lib-badge"><?= e($item['type']) ?></span>
                                    </div>

                                    <a href="#"
                                       class="lib-view"
                                       aria-label="View <?= e($item['title']) ?>">
                                        View <i class="bi bi-box-arrow-up-right"></i>
                                    </a>

                                </article>
                            <?php endforeach; ?>
                        </div>


                        <?php if ($totalPages > 1): ?>
                            <nav class="lib-pagination" aria-label="Pagination">

                                <?php if ($currentPage > 1): ?>
                                    <a href="<?= e(page_url($currentPage - 1)) ?>" class="lib-page" aria-label="Previous page"><i class="bi bi-chevron-left"></i></a>
                                <?php else: ?>
                                    <span class="lib-page is-disabled" aria-hidden="true"><i class="bi bi-chevron-left"></i></span>
                                <?php endif; ?>

                                <?php foreach (pagination_items($currentPage, $totalPages) as $p): ?>
                                    <?php if ($p === '...'): ?>
                                        <span class="lib-page is-gap">&hellip;</span>
                                    <?php elseif ($p === $currentPage): ?>
                                        <span class="lib-page is-active" aria-current="page"><?= $p ?></span>
                                    <?php else: ?>
                                        <a href="<?= e(page_url($p)) ?>" class="lib-page"><?= $p ?></a>
                                    <?php endif; ?>
                                <?php endforeach; ?>

                                <?php if ($currentPage < $totalPages): ?>
                                    <a href="<?= e(page_url($currentPage + 1)) ?>" class="lib-page" aria-label="Next page"><i class="bi bi-chevron-right"></i></a>
                                <?php else: ?>
                                    <span class="lib-page is-disabled" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                                <?php endif; ?>

                            </nav>
                        <?php endif; ?>

                        <p class="lib-count">
                            Showing <?= $offset + 1 ?>-<?= $offset + count($pageItems) ?>
                            of <?= $total ?> <?= e($collection['noun']) ?>
                        </p>

                    <?php endif; ?>

                </section>

            </div>

        </form>

    </main>


    <!-- Footer -->
    <?php include __DIR__ . '/footer.php'; ?>


    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script src="../assets/js/library.js"></script>

</body>
</html>
