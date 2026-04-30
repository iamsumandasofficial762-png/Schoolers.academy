<x-header>
</x-header>

<main class="tests-page">
	<x-path-bar title="News" route="main.news">
	</x-path-bar>

	<section class="tests-hero">
		<div class="container tests-hero-grid">
			<div class="tests-hero-copy">
				<span class="tests-kicker">Scholars.Academy News</span>
				<h1>News That Matters in Education</h1>
				<p>
					From schools and universities to policy and international shifts, this is where timely developments are tracked, explained, and connected to real learner and institutional impact.
				</p>

				<div class="tests-cta-group">
					<a href="{{ route('main.soon') }}" class="tests-btn tests-btn-primary">Read the Latest</a>
				</div>

				<p class="tests-microcopy">Stay informed. Stay ahead.</p>
			</div>
		</div>
	</section>
</main>

<x-footer>
</x-footer>
