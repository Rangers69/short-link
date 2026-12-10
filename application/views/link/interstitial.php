<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<title>Lanjut ke tujuan - Bitlytic</title>
	<style>
		* { box-sizing: border-box; }
		body { font-family: "Plus Jakarta Sans", system-ui, sans-serif; background: #f8fafc; color: #0f172a; margin: 0; padding: 24px 16px; }
		main { max-width: 440px; margin: 4vh auto; }
		.brand { text-align: center; font-weight: 800; color: #7c3aed; margin-bottom: 16px; }
		.card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 24px; margin-bottom: 16px; box-shadow: 0 8px 24px rgba(15,23,42,.05); }
		h1 { font-size: 1.15rem; margin: 0 0 8px; }
		.url { word-break: break-all; color: #64748b; font-size: .85rem; margin: 0 0 20px; }
		.btn { display: block; text-align: center; padding: 14px; border-radius: 12px; text-decoration: none; font-weight: 700; }
		.go { border: 2px solid #7c3aed; color: #7c3aed; }
		.label { display: inline-block; font-size: .7rem; font-weight: 700; background: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 99px; }
		.category { color: #64748b; font-size: .8rem; margin: 16px 0 4px; }
		.name { font-size: 1.1rem; font-weight: 700; margin: 0 0 20px; word-break: break-word; }
		.photo { width: 100%; max-height: 220px; object-fit: contain; margin-top: 16px; }
		.product { background: #7c3aed; color: #fff; }
		.note { font-size: .75rem; color: #94a3b8; text-align: center; margin: 12px 0 0; }
		a:focus-visible { outline: 3px solid #f59e0b; outline-offset: 2px; }
	</style>
</head>
<body>
	<main>
		<div class="brand">Bitlytic</div>

		<section class="card">
			<h1>Link tujuan Anda sudah siap</h1>
			<p class="url"><?= html_escape($destination) ?></p>
			<a class="btn go" href="<?= html_escape($destination) ?>" rel="noreferrer">Lanjut ke tujuan &rarr;</a>
		</section>

		<section class="card">
			<span class="label">Iklan &middot; Link affiliate</span>
			<?php if (!empty($product['image'])): ?>
				<img class="photo" src="<?= html_escape($product['image']) ?>" alt="" referrerpolicy="no-referrer" onerror="this.remove()">
			<?php endif; ?>
			<p class="category"><?= html_escape($product['note']) ?></p>
			<p class="name"><?= html_escape($product['name']) ?></p>
			<a class="btn product" href="<?= html_escape($product['href']) ?>" rel="sponsored nofollow">Lihat produk di Shopee</a>
			<p class="note">Rekomendasi dari <?= html_escape($product['owner']) ?>, yang bisa mendapat komisi jika Anda membeli.</p>
		</section>
	</main>
</body>
</html>
