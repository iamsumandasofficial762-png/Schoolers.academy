<x-header>
</x-header>

<main class="tests-page">
	<x-path-bar>
    </x-path-bar>

	<section class="tests-hero">
		<div class="container tests-hero-grid">
			<div class="tests-hero-copy">
				<span class="tests-kicker">Scholars.Academy Assessments</span>
				<h1>Tests That Open Pathways</h1>
				<p>
					At Scholars.Academy, tests are meant to illuminate, not intimidate. They help learners discover strengths, assess fit, and move towards academic and professional pathways with greater clarity. Whether a learner is exploring broad interests or ready for a specialised domain, these assessments are designed to guide better decisions.
				</p>

				<div class="tests-cta-group">
					<a href="{{ route('main.soon') }}" class="tests-btn tests-btn-primary">Browse Tests</a>
					<a href="{{ route('main.soon') }}" class="tests-btn tests-btn-outline">Register Interest</a>
					<a href="{{ route('main.soon') }}" class="tests-btn tests-btn-ghost">Get Guidance</a>
				</div>

				<p class="tests-microcopy">A better future begins with the right questions.</p>
			</div>

			<div class="tests-hero-visual" aria-label="Assessment pathway visual">
				<img src="{{ asset('assets/images/home/slide-1.jpg') }}" alt="Learners exploring academic pathways">
				<div class="tests-score-panel">
					<span>Pathway Fit</span>
					<strong>Clarity</strong>
				</div>
			</div>
		</div>
	</section>

	<section class="tests-pathway-strip">
		<div class="container">
			<div class="tests-pathway-grid">
				<div class="tests-pathway-item">
					<i class="fas fa-search"></i>
					<h3>Discover Strengths</h3>
					<p>Reveal interests, aptitude, and readiness with learner-first assessment design.</p>
				</div>
				<div class="tests-pathway-item">
					<i class="fas fa-balance-scale"></i>
					<h3>Assess Fit</h3>
					<p>Connect performance signals with suitable academic and professional directions.</p>
				</div>
				<div class="tests-pathway-item">
					<i class="fas fa-route"></i>
					<h3>Move Forward</h3>
					<p>Use guidance-led results to make next steps feel informed and achievable.</p>
				</div>
			</div>
		</div>
	</section>
</main>

<x-footer>
</x-footer>
