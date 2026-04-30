<x-header>
</x-header>

<main class="tests-page">
	<x-path-bar title="Discover" route="main.discover">
	</x-path-bar>

	<section class="tests-hero">
		<div class="container tests-hero-grid">
			<div class="tests-hero-copy">
				<span class="tests-kicker">Scholars.Academy Discover</span>
				<h1>Discover Better-Fit Pathways</h1>
				<p>
					Search and explore schools, universities, programs, city pages, and future-facing domains. The Discover section is built to help learners and families move from browsing to informed comparison and confident next steps. This follows the portal's action-first architecture of discover, compare, decide, apply, and participate.
				</p>

				<div class="tests-cta-group">
					<a href="{{ route('main.soon') }}" class="tests-btn tests-btn-primary">Explore Institutions</a>
					<a href="{{ route('main.soon') }}" class="tests-btn tests-btn-outline">Compare Options</a>
					<a href="{{ route('main.soon') }}" class="tests-btn tests-btn-ghost">Discover Future Domains</a>
				</div>

				<p class="tests-microcopy">Find what fits, not just what is popular.</p>
			</div>
		</div>
	</section>
</main>

<x-footer>
</x-footer>
