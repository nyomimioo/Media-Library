<?php require BASE_PATH . '/view/layout/header.php'; 
require_once BASE_PATH . '/view/ItemView.php';
?>

<?php
/**
 * Fail-Safe Variable Initialization
 * If the controller fails to send these variables, they are set safely here
 * to prevent 'Undefined variable' warnings.
 */
if (!isset($search)) {
	$search = isset($_GET['s']) ? trim($_GET['s']) : null;
}

if (!isset($section)) {
	$section = isset($_GET['cat']) ? trim($_GET['cat']) : null;
}

if (!isset($pageTitle)) {
	$pageTitle = !empty($section) ? ucfirst($section) : "Catalog";
}

if (!isset($catalog) || !is_array($catalog)) {
	$catalog = [];
}

if (!isset($totalItems)) {
	// Backup: If totalItems isn't passed but catalog data exists, count the items directly
	$totalItems = count($catalog);
}
?>

<div class="section catalog page">
	<div class="wrapper">

		<h1>
			<?php
			$isSearching = !empty($search);
			$hasSection  = !empty($section);

			$title = $isSearching
				? 'Search results for "' . htmlspecialchars($search) . '"'
				: htmlspecialchars($pageTitle);

			if ($hasSection) {
				$title .= $isSearching
					? ' in ' . ucfirst($section)
					: " <a href='index.php?page=catalog'>Full Catalog</a> &gt; ";
			}

			echo $title;
			?>
		</h1>

		<?php if ($totalItems < 1): ?>

			<p>No items were found matching that search term.</p>

			<p>
				Search again or
				<a href="index.php?page=catalog">Browse the Full Catalog.</a>
			</p>

		<?php else: ?>

			<?php require BASE_PATH . '/view/partials/pagination.php'; ?>

			<ul class="catalog">
				<?php foreach ($catalog as $item): ?>
					<?= ItemView::render($item); ?>
				<?php endforeach; ?>
			</ul>

			<?php require BASE_PATH . '/view/partials/pagination.php'; ?>

		<?php endif; ?>

	</div>
</div>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>