<x-header>
</x-header>

<main class="tests-page">
	<x-path-bar title="Events" route="main.events">
	</x-path-bar>

	<section class="tests-hero">
		<div class="container tests-hero-grid">
			<div class="tests-hero-copy">
				<span class="tests-kicker">Scholars.Academy Events</span>
				<h1>Events That Bring the Ecosystem to Life</h1>
				<p>
					From ALEM and AsenTalks to roundtables, hackathons, university meets, and awards, the Events section connects learning, networking, visibility, and action. The uploaded strategic documents position events as a major public-engagement and trust-building engine.
				</p>

				<div class="tests-cta-group">
					<a href="{{ route('main.soon') }}" class="tests-btn tests-btn-primary">View Upcoming Events</a>
					<a href="{{ route('main.soon') }}" class="tests-btn tests-btn-outline">Register to Attend</a>
					<a href="{{ route('main.soon') }}" class="tests-btn tests-btn-ghost">Partner as Sponsor</a>
				</div>

				<p class="tests-microcopy">Where ideas, institutions, and people meet in real time.</p>
			</div>
		</div>
	</section>
</main>

<x-footer>
</x-footer>
