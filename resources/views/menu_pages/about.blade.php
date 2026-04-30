<x-header>
</x-header>

<main class="tests-page">
	<x-path-bar title="About" route="main.about">
	</x-path-bar>

	<section class="tests-hero">
		<div class="container tests-hero-grid">
			<div class="tests-hero-copy">
				<span class="tests-kicker">Scholars.Academy</span>
				<h1>About Scholars.Academy</h1>
				<p>
					Scholars.Academy is built on a simple belief: meaningful educational futures require better discovery, stronger guidance, and visible trust. This section explains our mission, methodology, editorial principles, partnership approach, and contact pathways.
				</p>

				<div class="tests-cta-group">
					<a href="{{ route('main.soon') }}" class="tests-btn tests-btn-primary">Read Our Mission</a>
					<a href="{{ route('main.soon') }}" class="tests-btn tests-btn-outline">See Methodology</a>
					<a href="{{ route('main.soon') }}" class="tests-btn tests-btn-ghost">Contact Us</a>
				</div>

				<p class="tests-microcopy">A platform with purpose, not just presence.</p>
			</div>
		</div>
	</section>
</main>

<x-footer>
</x-footer>
