<x-header>

</x-header>

			<!-- 
			=============================================
				THEME MAIN BANNER
			=============================================
			-->
			<div id="theme-main-banner" class="banner-one section-margin-bottom">
				<div data-src="{{ asset('assets/images/home/slide-1.jpg')}}">
					<div class="camera_caption">
						<div class="container">
							<h1 class="wow fadeInUp animated" data-wow-delay="0.2s">Where Talent Finds Direction</h1>

							<h5 class="wow fadeInUp animated hero-banner-content">Not every learner is meant for the same path. Scholars.Academy helps learners discover where aptitude, interest, and future potential truly meet through expert-led tests, trusted councils, educational discovery, and next-step guidance.</h5>
							
							<a href="{{ route('main.soon') }}" class="wow fadeInRight animated theme-line-button" data-wow-delay="0.4s">Take the First Step</a>
							<a href="{{ route('main.soon') }}" class="wow fadeInRight animated theme-line-button" data-wow-delay="0.4s">Find the Right Test</a>
							<a href="{{ route('main.soon') }}" class="wow fadeInRight animated theme-line-button" data-wow-delay="0.4s">Explore Your Path</a>

							<p class="wow fadeInUp animated hero-banner-text" data-wow-delay="0.4s">A platform for learners, institutions, educators, and future-makers.</p>
						</div> <!-- /.container -->
					</div> <!-- /.camera_caption -->
				</div>
				<div data-src="{{ asset('assets/images/home/slide-2.jpg')}}">
					<div class="camera_caption text-center">
						<div class="container">
							<h1 class="wow fadeInUp animated" data-wow-delay="0.2s">Where Talent Finds Direction</h1>

							<h5 class="wow fadeInUp animated hero-banner-content">Not every learner is meant for the same path. Scholars.Academy helps learners discover where aptitude, interest, and future potential truly meet through expert-led tests, trusted councils, educational discovery, and next-step guidance.</h5>
							
							<!-- <a href="{{ route('main.soon') }}" class="wow fadeInLeft animated theme-solid-button" data-wow-delay="0.4s">Take the First Step</a>
							<a href="{{ route('main.soon') }}" class="wow fadeInLeft animated theme-solid-button" data-wow-delay="0.4s">Find the Right Test</a> -->
							<!-- <a href="{{ route('main.soon') }}" class="wow fadeInLeft animated theme-solid-button" data-wow-delay="0.4s">Explore Your Path</a> -->

							<a href="{{ route('main.soon') }}" class="wow fadeInRight animated theme-line-button" data-wow-delay="0.4s">Take the First Step</a>
							<a href="{{ route('main.soon') }}" class="wow fadeInRight animated theme-line-button" data-wow-delay="0.4s">Find the Right Test</a>
							<a href="{{ route('main.soon') }}" class="wow fadeInRight animated theme-line-button" data-wow-delay="0.4s">Explore Your Path</a>

							<p class="wow fadeInUp animated hero-banner-text" data-wow-delay="0.4s">A platform for learners, institutions, educators, and future-makers.</p>
						</div> <!-- /.container -->
					</div> <!-- /.camera_caption -->
				</div>
			</div> <!-- /#theme-main-banner -->

			<!-- <div id="theme-main-banner" class="banner-one section-margin-bottom">
				<div data-src="{{ asset('assets/images/home/slide-1.jpg')}}">
					<div class="camera_caption">
						<div class="container">
							<h1 class="wow fadeInUp animated" data-wow-delay="0.2s">Where Talent Finds Direction</h1>

							<h5 class="wow fadeInUp animated hero-banner-content" style="color: #fff;">Not every learner is meant for the same path. Scholars.Academy helps learners discover where aptitude, interest, and future potential truly meet through expert-led tests, trusted councils, educational discovery, and next-step guidance.</h5>
							
							<a href="{{ route('main.soon') }}" class="wow fadeInLeft animated theme-solid-button" data-wow-delay="0.4s">Take the First Step</a>

							<a href="{{ route('main.soon') }}" class="wow fadeInLeft animated theme-solid-button" data-wow-delay="0.4s">Find the Right Test</a>

							<a href="{{ route('main.soon') }}" class="wow fadeInLeft animated theme-solid-button" data-wow-delay="0.4s">Explore Your Path</a>

							<p class="wow fadeInUp animated hero-banner-text" data-wow-delay="0.4s">A platform for learners, institutions, educators, and future-makers.</p>
						</div>
					</div>
				</div>
				<div data-src="{{ asset('assets/images/home/slide-2.jpg')}}">
					<div class="camera_caption text-center">
						<div class="container">
							<h1 class="wow fadeInUp animated" data-wow-delay="0.2s">Where Talent Finds Direction</h1>

							<h5 class="wow fadeInUp animated hero-banner-content" style="color: #fff;">Not every learner is meant for the same path. Scholars.Academy helps learners discover where aptitude, interest, and future potential truly meet through expert-led tests, trusted councils, educational discovery, and next-step guidance.</h5>
							
							<a href="{{ route('main.soon') }}" class="wow fadeInLeft animated theme-solid-button" data-wow-delay="0.4s">Take the First Step</a>

							<a href="{{ route('main.soon') }}" class="wow fadeInLeft animated theme-solid-button" data-wow-delay="0.4s">Find the Right Test</a>

							<a href="{{ route('main.soon') }}" class="wow fadeInLeft animated theme-solid-button" data-wow-delay="0.4s">Explore Your Path</a>
							
							<p class="wow fadeInUp animated hero-banner-text" data-wow-delay="0.4s">A platform for learners, institutions, educators, and future-makers.</p>
						</div>
					</div>
				</div>
			</div> /#theme-main-banner -->

		
			
			<!-- 
			=============================================
				FAST SEARCH BAR
			=============================================
			-->
			<div class="course-search-form shape-style">
				<div class="container">
					<div class="title">
						<h2>SEARCH YOUR NEXT <span>POSSIBILITY</span></h2>
						<p>Search first. Decide better.</p>
					</div> <!-- /.title -->
					<form action="{{ route('main.soon') }}" class="course-form">
						<input type="text" placeholder="Search schools, universities, programs, domains, tests, events, or cities" >
						<button>Search</button>
					</form>
					<div class="course-search-filters">
						<button type="button" class="course-search-filter" aria-pressed="false"><i class="fa fa-university" aria-hidden="true"></i>Institution Type</button>
						<button type="button" class="course-search-filter" aria-pressed="false"><i class="fa fa-map-marker" aria-hidden="true"></i>Location</button>
						<button type="button" class="course-search-filter" aria-pressed="false"><i class="fa fa-atom" aria-hidden="true"></i>Domain</button>
						<button type="button" class="course-search-filter" aria-pressed="false"><i class="fa fa-graduation-cap" aria-hidden="true"></i>Academic Level</button>
					</div>
				</div> <!-- /.container -->
			</div> <!-- /.course-search-form -->


			<!-- 
			=============================================
				Our Feature
			============================================== 
			-->
			<div class="our-feature section-margin-top">
				<div class="container">
					<div class="row">
						<div class="col-md-6 col-xs-12 float-right">
							<h2>Why Scholars.Academy?</h2>
							<div class="mark-text">Because the future should not be built on confusion. Because potential deserves informed guidance. Because the right direction can change an entire life. Scholars.Academy is designed to help learners move beyond guesswork and towards purpose through discovery, assessment, trust, and expert-backed pathways. </div>
							
						</div>
						<div class="col-md-6 col-xs-12"><img src="{{ asset('assets/images/home/shape1.png')}}" alt=""></div>
					</div> <!-- /.row -->
				</div> <!-- /.container -->
			</div> <!-- /.our-feature -->


			<!-- 
			=============================================
				WHY SCHOLARS.ACADEMY
			============================================== 
			-->
			<div class="our-feature-course-one section-margin-top">
				<div class="container">
					<div class="row">
						<div class="col-md-4 col-sm-6 col-xs-12">
							<div class="feature-block feature-card-bordered">
								<div class="wrapper">
									<div class="icon"><i class="flaticon-exam"></i></div>
									<h5><a href="{{route('main.soon')}}">Discover Better</a></h5>
									<p>Explore schools, universities, programs, and future domains with greater clarity.</p>
									<a href="{{ route('main.soon') }}" class="wow fadeInUp animated theme-solid-button theme-button home-cta-button">Know More</a>
								</div>
							</div> <!-- /.feature-block -->
						</div> <!-- /.col- -->
						<div class="col-md-4 col-sm-6 col-xs-12">
							<div class="feature-block feature-card-bordered">
								<div class="wrapper">
									<div class="icon"><i class="flaticon-book4"></i></div>
									<h5><a href="{{route('main.soon')}}">Choose with Insight</a></h5>
									<p>Use thoughtfully designed tests to understand aptitude, fit, and future readiness.</p>
									<a href="{{ route('main.soon') }}" class="wow fadeInUp animated theme-solid-button theme-button home-cta-button">Explore Tests</a>
								</div>
							</div> <!-- /.feature-block -->
						</div> <!-- /.col- -->
						<div class="col-md-4 hidden-sm col-xs-12">
							<div class="feature-block feature-card-bordered">
								<div class="wrapper">
									<div class="icon"><i class="flaticon-book3"></i></div>
									<h5><a href="{{route('main.soon')}}">Trust the Process</a></h5>
									<p>Rely on expert councils, methodology, and domain stewardship to guide serious decisions.</p>
									<a href="{{ route('main.soon') }}" class="wow fadeInUp animated theme-solid-button theme-button home-cta-button">Discover Councils</a>
								</div>
							</div> <!-- /.feature-block -->
						</div> <!-- /.col- -->
					</div> <!-- /.row -->
				</div> <!-- /.container -->
			</div> <!-- /.our-feature-course-one -->

			
			<!--
			=============================================
				FEATURED PATHWAYS
			==============================================
			-->
			<section class="featured-pathways section-margin-top">
				<div class="container">
					<div class="featured-pathways-title text-center">
						<h2>Take the Next Step</h2>
						<p>Choose a path to advance your future.</p>
					</div>
					<div class="row">
						<div class="col-md-3 col-sm-6 col-xs-12">
							<div class="pathway-card pathway-card-blue wow fadeInUp animated" data-wow-delay="0.1s">
								<h4>Attempt a Test</h4>
								<div class="pathway-visual">
									<div class="pathway-orb"></div>
									<div class="pathway-icon"><i class="fas fa-clipboard-check"></i></div>
								</div>
								<p>Discover where your strengths and interests align.</p>
								<a href="{{ route('main.soon') }}" class="theme-solid-button theme-button home-cta-button">View Tests</a>
							</div>
						</div>
						<div class="col-md-3 col-sm-6 col-xs-12">
							<div class="pathway-card pathway-card-orange wow fadeInUp animated" data-wow-delay="0.2s">
								<h4>Explore Institutions</h4>
								<div class="pathway-visual">
									<div class="pathway-orb"></div>
									<div class="pathway-icon"><i class="fas fa-university"></i></div>
								</div>
								<p>Find schools, universities, and programs that fit your future.</p>
								<a href="{{ route('main.soon') }}" class="theme-solid-button theme-button home-cta-button">Start Exploring</a>
							</div>
						</div>
						<div class="col-md-3 col-sm-6 col-xs-12">
							<div class="pathway-card pathway-card-teal wow fadeInUp animated" data-wow-delay="0.3s">
								<h4>Join an Event</h4>
								<div class="pathway-visual">
									<div class="pathway-orb"></div>
									<div class="pathway-icon"><i class="fas fa-calendar-alt"></i></div>
								</div>
								<p>Meet ideas, institutions, experts, and opportunities.</p>
								<a href="{{ route('main.soon') }}" class="theme-solid-button theme-button home-cta-button">View Events</a>
							</div>
						</div>
						<div class="col-md-3 col-sm-6 col-xs-12">
							<div class="pathway-card pathway-card-purple wow fadeInUp animated" data-wow-delay="0.4s">
								<h4>Book Guidance</h4>
								<div class="pathway-visual">
									<div class="pathway-orb"></div>
									<div class="pathway-icon"><i class="fas fa-comments"></i></div>
								</div>
								<p>Turn discovery into a more informed and confident decision.</p>
								<a href="{{ route('main.soon') }}" class="theme-solid-button theme-button home-cta-button">Get Guidance</a>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!--
			=============================================
				FEATURED TESTS
			==============================================
			-->
			<div class="our-courses section-margin-top">
				<div class="container">
					<div class="theme-title-one theme-title">
						<h2>Scholars.Academy Tests</h2>
						<div class="icon"><i class="flaticon-book2"></i></div>
						<p>The Scholars.Academy Tests are designed not as barriers, but as pathway-openers. They help learners understand aptitude, orientation, and readiness across broad and specialised domains.</p>
					</div> <!-- /.theme-title-one -->

					<div class="test-cards-carousel owl-carousel owl-theme">
						<div class="test-card-slide">
							<div class="single-course-block course-highlight-card course-highlight-card--compact">
								<div class="text-box">
									<div class="course-highlight-card__media">
										<span class="course-highlight-card__badge">Beginners' Test</span>
										<div class="course-highlight-card__visual">
											<div class="course-highlight-card__orb"></div>
											<div class="course-highlight-card__clipboard">
												<i class="fas fa-clipboard-check"></i>
											</div>
											<div class="course-highlight-card__search">
												<i class="fas fa-search"></i>
											</div>
										</div>
									</div>
									<div class="course-highlight-card__content">
										<h4>Your First Step Towards Clarity</h4>
										<p>For learners still exploring interests and needing broad academic direction.</p>
										<ul class="course-highlight-card__points">
											<li style="background-color: #fff;">Foundational strengths</li>
											<li style="background-color: #fff;">Emerging interests</li>
											<li style="background-color: #fff;">Academic orientation</li>
											<li style="background-color: #fff;">Future-learning readiness</li>
										</ul>
										<div class="course-highlight-card__actions">
											<a href="{{ route('main.soon') }}" class="theme-solid-button home-cta-button">Explore Beginners' Test</a>
											<span>Start smart. Start informed.</span>
										</div>
									</div>
								</div> <!-- /.text-box -->
							</div> <!-- /.single-course-block -->
						</div> <!-- /.test-card-slide -->
						<div class="test-card-slide">
							<div class="single-course-block course-highlight-card course-highlight-card--compact">
								<div class="text-box">
									<div class="course-highlight-card__media">
										<span class="course-highlight-card__badge">SoSTET</span>
										<div class="course-highlight-card__visual">
											<div class="course-highlight-card__orb"></div>
											<div class="course-highlight-card__clipboard">
												<i class="fas fa-clipboard-check"></i>
											</div>
											<div class="course-highlight-card__search">
												<i class="fas fa-search"></i>
											</div>
										</div>
									</div>
									<div class="course-highlight-card__content">
										<h4>Understand Society. Shape Change.</h4>
										<p>For learners interested in society, governance, policy, culture, development, and social transformation.</p>
										<ul class="course-highlight-card__points">
											<li style="background-color: #fff;">Society and institutions</li>
											<li style="background-color: #fff;">Policy and governance</li>
											<li style="background-color: #fff;">Culture and citizenship</li>
											<li style="background-color: #fff;">Development thinking</li>
										</ul>
										<div class="course-highlight-card__actions">
											<a href="{{ route('main.soon') }}" class="theme-solid-button home-cta-button">Explore SoSTET</a>
											<span>For thoughtful learners who want to shape the public good.</span>
										</div>
									</div>
								</div> <!-- /.text-box -->
							</div> <!-- /.single-course-block -->
						</div> <!-- /.test-card-slide -->
						<div class="test-card-slide">
							<div class="single-course-block course-highlight-card course-highlight-card--compact">
								<div class="text-box">
									<div class="course-highlight-card__media">
										<span class="course-highlight-card__badge">GESET</span>
										<div class="course-highlight-card__visual">
											<div class="course-highlight-card__orb"></div>
											<div class="course-highlight-card__clipboard">
												<i class="fas fa-clipboard-check"></i>
											</div>
											<div class="course-highlight-card__search">
												<i class="fas fa-search"></i>
											</div>
										</div>
									</div>
									<div class="course-highlight-card__content">
										<h4>For Those Who Care About the Planet and Its Future</h4>
										<p>For learners drawn to geography, ecology, climate literacy, sustainability, and environmental futures.</p>
										<ul class="course-highlight-card__points">
											<li style="background-color: #fff;">Climate literacy</li>
											<li style="background-color: #fff;">Ecological systems</li>
											<li style="background-color: #fff;">Sustainability thinking</li>
											<li style="background-color: #fff;">Spatial awareness</li>
										</ul>
										<div class="course-highlight-card__actions">
											<a href="{{ route('main.soon') }}" class="theme-solid-button home-cta-button">Explore GESET</a>
											<span>Discover a future linked to the Earth, responsibility, and resilience.</span>
										</div>
									</div>
								</div> <!-- /.text-box -->
							</div> <!-- /.single-course-block -->
						</div> <!-- /.test-card-slide -->
						<div class="test-card-slide">
							<div class="single-course-block course-highlight-card course-highlight-card--compact">
								<div class="text-box">
									<div class="course-highlight-card__media">
										<span class="course-highlight-card__badge">ITEC</span>
										<div class="course-highlight-card__visual">
											<div class="course-highlight-card__orb"></div>
											<div class="course-highlight-card__clipboard">
												<i class="fas fa-clipboard-check"></i>
											</div>
											<div class="course-highlight-card__search">
												<i class="fas fa-search"></i>
											</div>
										</div>
									</div>
									<div class="course-highlight-card__content">
										<h4>Think Digital. Build the Future.</h4>
										<p>For learners interested in computing, digital systems, innovation, and technology-driven pathways.</p>
										<ul class="course-highlight-card__points">
											<li style="background-color: #fff;">Digital logic</li>
											<li style="background-color: #fff;">Technology orientation</li>
											<li style="background-color: #fff;">Innovation mindset</li>
											<li style="background-color: #fff;">Applied tech potential</li>
										</ul>
										<div class="course-highlight-card__actions">
											<a href="{{ route('main.soon') }}" class="theme-solid-button home-cta-button">Explore ITEC</a>
											<span>For builders, problem-solvers, and digital-age thinkers.</span>
										</div>
									</div>
								</div> <!-- /.text-box -->
							</div> <!-- /.single-course-block -->
						</div> <!-- /.test-card-slide -->
						<div class="test-card-slide">
							<div class="single-course-block course-highlight-card course-highlight-card--compact">
								<div class="text-box">
									<div class="course-highlight-card__media">
										<span class="course-highlight-card__badge">FCET</span>
										<div class="course-highlight-card__visual">
											<div class="course-highlight-card__orb"></div>
											<div class="course-highlight-card__clipboard">
												<i class="fas fa-clipboard-check"></i>
											</div>
											<div class="course-highlight-card__search">
												<i class="fas fa-search"></i>
											</div>
										</div>
									</div>
									<div class="course-highlight-card__content">
										<h4>Truth. Evidence. Justice.</h4>
										<p>For learners interested in forensic science, criminology, investigation, and justice-linked education.</p>
										<ul class="course-highlight-card__points">
											<li style="background-color: #fff;">Investigative thinking</li>
											<li style="background-color: #fff;">Criminology orientation</li>
											<li style="background-color: #fff;">Forensic inquiry</li>
											<li style="background-color: #fff;">Justice-linked studies</li>
										</ul>
										<div class="course-highlight-card__actions">
											<a href="{{ route('main.soon') }}" class="theme-solid-button home-cta-button">Explore FCET</a>
											<span>For minds that seek rigor, evidence, and meaning.</span>
										</div>
									</div>
								</div> <!-- /.text-box -->
							</div> <!-- /.single-course-block -->
						</div> <!-- /.test-card-slide -->
						<div class="test-card-slide">
							<div class="single-course-block course-highlight-card course-highlight-card--compact">
								<div class="text-box">
									<div class="course-highlight-card__media">
										<span class="course-highlight-card__badge">MDET</span>
										<div class="course-highlight-card__visual">
											<div class="course-highlight-card__orb"></div>
											<div class="course-highlight-card__clipboard">
												<i class="fas fa-clipboard-check"></i>
											</div>
											<div class="course-highlight-card__search">
												<i class="fas fa-search"></i>
											</div>
										</div>
									</div>
									<div class="course-highlight-card__content">
										<h4>Ideas. Stories. Design. Direction.</h4>
										<p>For learners interested in media, communication, creativity, storytelling, design, and cultural expression.</p>
										<ul class="course-highlight-card__points">
											<li style="background-color: #fff;">Creative thinking</li>
											<li style="background-color: #fff;">Storytelling</li>
											<li style="background-color: #fff;">Communication aptitude</li>
											<li style="background-color: #fff;">Design sensibility</li>
										</ul>
										<div class="course-highlight-card__actions">
											<a href="{{ route('main.soon') }}" class="theme-solid-button home-cta-button">Explore MDET</a>
											<span>Creative futures deserve credible pathways.</span>
										</div>
									</div>
								</div> <!-- /.text-box -->
							</div> <!-- /.single-course-block -->
						</div> <!-- /.test-card-slide -->
						<div class="test-card-slide">
							<div class="single-course-block course-highlight-card course-highlight-card--compact">
								<div class="text-box">
									<div class="course-highlight-card__media">
										<span class="course-highlight-card__badge">BMET</span>
										<div class="course-highlight-card__visual">
											<div class="course-highlight-card__orb"></div>
											<div class="course-highlight-card__clipboard">
												<i class="fas fa-clipboard-check"></i>
											</div>
											<div class="course-highlight-card__search">
												<i class="fas fa-search"></i>
											</div>
										</div>
									</div>
									<div class="course-highlight-card__content">
										<h4>Turn Ambition into Informed Ambition.</h4>
										<p>For learners exploring business, management, enterprise, leadership, and commerce-linked futures.</p>
										<ul class="course-highlight-card__points">
											<li style="background-color: #fff;">Managerial thinking</li>
											<li style="background-color: #fff;">Business orientation</li>
											<li style="background-color: #fff;">Enterprise potential</li>
											<li style="background-color: #fff;">Leadership readiness</li>
										</ul>
										<div class="course-highlight-card__actions">
											<a href="{{ route('main.soon') }}" class="theme-solid-button home-cta-button">Explore BMET</a>
											<span>For future leaders, founders, and responsible decision-makers.</span>
										</div>
									</div>
								</div> <!-- /.text-box -->
							</div> <!-- /.single-course-block -->
						</div> <!-- /.test-card-slide -->
					</div> <!-- /.test-cards-carousel -->
				</div> <!-- /.container -->
			</div> <!-- /.our-courses -->
			
			<!-- <div class="our-courses section-margin-top">
				<div class="container">
					<div class="theme-title-one theme-title">
						<h2>Scholars.Academy Tests</h2>
						<div class="icon"><i class="flaticon-book2"></i></div>
						<p>The Scholars.Academy Tests are designed not as barriers, but as pathway-openers. They help learners understand aptitude, orientation, and readiness across broad and specialised domains.</p>
					</div>

					<div class="row">
						<div class="col-md-4 col-sm-6 col-xs-12">
							<div class="single-course-block">
								<div class="image"><img src="{{ asset('assets/images/course/1.jpg')}}" alt=""></div>
								<div class="text-box">
									<h5><i class="flaticon-device"></i><a href="course-details.html">Education CT coaching</a></h5>
									<p>We are experts in helping organisations leverage coaching to drive engagement, performance and </p>
									<ul class="clearfix">
										<li><i class="flaticon-book"></i></li>
										<li><img src="{{ asset('assets/images/course/4.jpg')}}" alt=""></li>
										<li>$75</li>
									</ul>
									<h6>Saruta Janifao</h6>
									<a href="course-details.html" class="wow fadeInUp animated theme-line-button" data-wow-delay="0.1s">Join Now</a>
								</div>
							</div>
						</div>
						<div class="col-md-4 col-sm-6 col-xs-12">
							<div class="single-course-block">
								<div class="image"><img src="{{ asset('assets/images/course/2.jpg')}}" alt=""></div>
								<div class="text-box">
									<h5><i class="flaticon-bulb"></i><a href="course-details.html">Students help refugees</a></h5>
									<p>We are experts in helping organisations leverage coaching to drive engagement, performance and </p>
									<ul class="clearfix">
										<li><i class="flaticon-hat"></i></li>
										<li><img src="{{ asset('assets/images/course/5.jpg')}}" alt=""></li>
										<li>$65</li>
									</ul>
									<h6>Mahfuz Riad</h6>
									<a href="course-details.html" class="wow fadeInUp animated theme-line-button" data-wow-delay="0.1s">Join Now</a>
								</div> 
							</div>
						</div>
						<div class="col-md-4 hidden-sm col-xs-12">
							<div class="single-course-block">
								<div class="image"><img src="{{ asset('assets/images/course/3.jpg')}}" alt=""></div>
								<div class="text-box">
									<h5><i class="flaticon-book2"></i><a href="course-details.html">Coaching for CA Exam</a></h5>
									<p>We are experts in helping organisations leverage coaching to drive engagement, performance and </p>
									<ul class="clearfix">
										<li><i class="flaticon-flash"></i></li>
										<li><img src="{{ asset('assets/images/course/6.jpg')}}" alt=""></li>
										<li>Free</li>
									</ul>
									<h6>Je Faria</h6>
									<a href="course-details.html" class="wow fadeInUp animated theme-line-button" data-wow-delay="0.1s">Join Now</a>
								</div> 
							</div> 
						</div>
					</div>
					<div class="text-center show-more"><a href="course-v1.html" class="wow fadeInUp animated theme-solid-button theme-button">Show More Courses</a></div>
				</div>
			</div> -->

			<!-- 
			=============================================
				Short Banner
			============================================== 
			-->
			<div class="short-banner">
				<div class="container">
					<div class="main-bg-wrapper">
						<div class="opacity clearfix">
							<h4 class="float-left">To Boost Science Learning, Start Early 4 Ways to Explore Science <br> with Your Child</h4>
							<a href="{{ route('main.soon') }}" class="float-right theme-line-button theme-button home-cta-button">Start Now !</a>
						</div> <!-- /.opacity -->
					</div> <!-- /.main-bg-wrapper -->
				</div> <!-- /.container -->
			</div> <!-- /.short-banner -->
			


			<!-- 
			=============================================
				COUNCILS OVERVIEW
			============================================== 
			-->
			<div class="our-gallery section-margin-top">
				<div class="theme-title-one theme-title">
					<h2>Scholars.Academy Councils</h2>
					<div class="icon"><i class="flaticon-book2"></i></div>
					<p>If the Tests help learners discover direction, the Councils help the platform remain rooted in expertise. These councils bring together academic insight, domain stewardship, thought leadership, and standards-oriented thinking. </p>
				</div> <!-- /.theme-title-one -->
				<div class="gallery-wrapper box-layout council-card-grid">
					<div class="row">
						<div class="col-md-3 col-xs-6">
							<div class="gallery-image-wrapper">
								<div class="image">
									<img src="{{ asset('assets/images/gallery/1.jpg')}}" alt="">
									<div class="opacity"><a data-fancybox="project" href="{{ asset('assets/images/gallery/1.jpg')}}" class="zoom-view" title="We’ve done lot’s of work, Let’s Check"><i class="fa fa-search" aria-hidden="true"></i></a></div>
								</div>
							</div> <!-- /.gallery-image-wrapper -->
						</div> <!-- /.col- -->
						<div class="col-md-3 col-xs-6">
							<div class="gallery-image-wrapper">
								<div class="image">
									<img src="{{ asset('assets/images/gallery/2.jpg')}}" alt="">
									<div class="opacity"><a data-fancybox="project" href="{{ asset('assets/images/gallery/2.jpg')}}" class="zoom-view" title="We’ve done lot’s of work, Let’s Check"><i class="fa fa-search" aria-hidden="true"></i></a></div>
								</div>
							</div> <!-- /.gallery-image-wrapper -->
						</div> <!-- /.col- -->
						<div class="col-md-3 col-xs-6">
							<div class="gallery-image-wrapper">
								<div class="image">
									<img src="{{ asset('assets/images/gallery/3.jpg')}}" alt="">
									<div class="opacity"><a data-fancybox="project" href="{{ asset('assets/images/gallery/3.jpg')}}" class="zoom-view" title="We’ve done lot’s of work, Let’s Check"><i class="fa fa-search" aria-hidden="true"></i></a></div>
								</div>
							</div> <!-- /.gallery-image-wrapper -->
						</div> <!-- /.col- -->
						<div class="col-md-3 col-xs-6">
							<div class="gallery-image-wrapper">
								<div class="image">
									<img src="{{ asset('assets/images/gallery/4.jpg')}}" alt="">
									<div class="opacity"><a data-fancybox="project" href="{{ asset('assets/images/gallery/4.jpg')}}" class="zoom-view" title="We’ve done lot’s of work, Let’s Check"><i class="fa fa-search" aria-hidden="true"></i></a></div>
								</div>
							</div> <!-- /.gallery-image-wrapper -->
						</div> <!-- /.col- -->
					</div> <!-- /.row -->
					<div class="row council-card-grid-row">
						<div class="col-md-4 col-sm-6 col-xs-12">
							<article class="council-card wow fadeInUp animated" data-wow-delay="0.1s">
								<div class="council-card__media">
									<img src="{{ asset('assets/images/gallery/1.jpg')}}" alt="GESEC Worldwide">
								</div>
								<div class="council-card__body">
									<h3>GESEC Worldwide</h3>
									<p class="council-card__subtitle">Geography, Environment and Sustainability Education Council</p>
									<p class="council-card__description">Supporting expert engagement and thought leadership in sustainability, ecology, geography, and environmental futures.</p>
									<a href="{{ route('main.soon') }}" class="theme-solid-button theme-button home-cta-button">Explore GESEC Worldwide</a>
								</div>
								<div class="council-card__footer">Helping shape a more sustainable educational future.</div>
							</article>
						</div>
						<div class="col-md-4 col-sm-6 col-xs-12">
							<article class="council-card wow fadeInUp animated" data-wow-delay="0.2s">
								<div class="council-card__media">
									<img src="{{ asset('assets/images/gallery/2.jpg')}}" alt="ITEC Worldwide">
								</div>
								<div class="council-card__body">
									<h3>ITEC Worldwide</h3>
									<p class="council-card__subtitle">Innovation, Technology and Emerging Computing Education Council</p>
									<p class="council-card__description">Advancing expert stewardship for digital learning, innovation culture, emerging tools, and technology-driven academic futures.</p>
									<a href="{{ route('main.soon') }}" class="theme-solid-button theme-button home-cta-button">Explore ITEC Worldwide</a>
								</div>
								<div class="council-card__footer">Guiding credible pathways in the age of technology.</div>
							</article>
						</div>
						<div class="col-md-4 col-sm-6 col-xs-12">
							<article class="council-card wow fadeInUp animated" data-wow-delay="0.3s">
								<div class="council-card__media">
									<img src="{{ asset('assets/images/gallery/3.jpg')}}" alt="SoSTEC Worldwide">
								</div>
								<div class="council-card__body">
									<h3>SoSTEC Worldwide</h3>
									<p class="council-card__subtitle">Social Studies, Society and Transformation Education Council</p>
									<p class="council-card__description">Enabling thoughtful guidance across citizenship, institutions, policy awareness, public reasoning, and social change education.</p>
									<a href="{{ route('main.soon') }}" class="theme-solid-button theme-button home-cta-button">Explore SoSTEC Worldwide</a>
								</div>
								<div class="council-card__footer">Strengthening public-minded learning and social understanding.</div>
							</article>
						</div>
					</div>
					<div class="view-more-class">
						<a href="{{ route('main.soon') }}" class="wow fadeInUp animated theme-solid-button theme-button home-cta-button">View all..</a> 	
					</div>
				</div> <!-- /.gallery-wrapper -->
			</div> <!-- /.our-gallery -->



			<!-- 
			=============================================
				Course Request section
			============================================== 
			-->
			<!-- <div class="course-request-section section-margin-top">
				<div class="container">
					<div class="row">
						<div class="col-md-6 col-xs-12">
							<div class="course-request-text">
								<div class="top-title">
									<h3>The Best Online Courses</h3>
									<h2>Feed Curious Minds</h2>
									<p>Snappy High Performance Best courses behavior change and accelerates education results The High Performance SellingTM solution addresses the tougher and more competitive course environment created by customers demanding more value, speed and control of the process.</p>
								</div>
								<div class="course-feature-list">
									<ul>
										<li>
											<h5><i class="flaticon-exam"></i> Learning app featuring</h5>
											<p>Applying a client-focused approach to develop and expand client relationships, leverage internal resources, and increase your sales results High Performance SellingTM Skills Diagnostic</p>
										</li>
										<li>
											<h5><i class="flaticon-hat"></i> Featuring educational book</h5>
											<p>Applying a client-focused approach to develop and expand client relationships, leverage internal resources, and increase your sales results High Performance SellingTM Skills Diagnostic</p>
										</li>
									</ul>
									<div class="free-course-banner">
										<h3>2 week Free Course</h3>
										<p>You can put any important content here. We possess within us two minds.</p>
										<a href="course-v2.html">Free Courses <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
									</div> 
								</div>
							</div> 
						</div>
						<div class="col-md-6 col-xs-12">
							<div class="theme-form-style-one">
								<h3>Request for a free  Education Class</h3>
								<form action="#">
									<div class="single-input">
										<label>Your full name</label>
										<input type="text" placeholder="Type name">
									</div> 
									<div class="single-input">
										<label>Your email address</label>
										<input type="email" placeholder="Type email">
									</div> 
									<div class="single-input">
										<label>What discuss topic</label>
										<select class="selectpicker">
											<option>Education Advice</option>
											<option>Material</option>
											<option>Electronics </option>
											<option>Industry</option>
										</select>
									</div>
									<div class="single-input">
										<label>Short your personal message</label>
										<textarea placeholder="Type email"></textarea>
									</div> 
									<input type="submit" value="Get request" class="theme-solid-button theme-button home-cta-button">
								</form>
							</div>
						</div>
				</div>
			</div>  -->


			<!-- 
			=============================================
				NEWS + REVIEWS + EVENTS BLOCK
			============================================== 
			-->
			<div class="blog-grid section-margin-top">
				<div class="container">
					<div class="theme-title-one theme-title">
						<h2>What’s New, What Matters, What’s Next</h2>
						<div class="icon"><i class="flaticon-book2"></i></div>
						<!-- <p>Change higher education financing your future, you can rely on the our team to deliver a personal <br> environment tailored specifically for you</p> -->
					</div> <!-- /.theme-title-one -->

					<div class="row">
						<div class="col-md-4 col-xs-6">
							<div class="single-blog-grid hover-effect-one">
								<div class="image">
									<img src="{{ asset('assets/images/blog/1.jpg')}}" alt="">
									<div class="title">
										<h5><a href="{{ route('main.soon')}}">Latest News</a></h5>
										<div class="number"><i class="far fa-newspaper" style="font-size: 60px;"></i></div>
									</div>
								</div> <!-- /.image -->
								<div class="text">
									<h5><a href="{{ route('main.soon')}}">Latest News</a><span><a href="{{ route('main.soon')}}">Read News</a></span></h5>
									<p>Stay updated with fresh developments in K12, higher education, policy, and global learning.</p>
								</div> <!-- /.text -->
							</div> <!-- /.single-blog-grid -->
						</div> <!-- /.col- -->
						<div class="col-md-4 col-xs-6">
							<div class="single-blog-grid hover-effect-one">
								<div class="image">
									<img src="{{ asset('assets/images/blog/2.jpg')}}" alt="">
									<div class="title">
										<h5><a href="{{ route('main.soon')}}">Featured Reviews</a></h5>
										<div class="number"><i class="fas fa-star" style="font-size: 60px;"></i></div>
									</div>
								</div> <!-- /.image -->
								<div class="text">
									<h5><a href="{{ route('main.soon')}}">Featured Reviews</a> <span><a href="{{ route('main.soon')}}">Explore Reviews</a></span></h5>
									<p>Find trusted reviews of institutions, programs, and initiatives that deserve serious attention.</p>
								</div> <!-- /.text -->
							</div> <!-- /.single-blog-grid -->
						</div> <!-- /.col- -->
						<div class="col-md-4 col-xs-6">
							<div class="single-blog-grid hover-effect-one">
								<div class="image">
									<img src="{{ asset('assets/images/blog/3.jpg')}}" alt="">
									<div class="title">
										<h5><a href="{{ route('main.soon')}}">Upcoming Events</a></h5>
										<div class="number"><i class="far fa-calendar-alt" style="font-size: 60px;"></i></div>
									</div>
								</div> <!-- /.image -->
								<div class="text">
									<h5><a href="{{ route('main.soon')}}">5 Lessons for Greening </a> <span><a href="{{ route('main.soon')}}">View Events</a></span></h5>
									<p>Join conversations, showcases, meetings, and public platforms shaping education futures.</p>
								</div> <!-- /.text -->
							</div> <!-- /.single-blog-grid -->
						</div> <!-- /.col- -->
						
					</div> <!-- /.row -->
				</div> <!-- /.container -->
			</div> <!-- /.blog-grid -->


			<!-- 
			=============================================
				Newsletter Banner
			============================================== 
			-->
			<div class="newsletter-banner">
				<div class="container">
					<h5 class="float-left">Sign up for Subscribe Newsletter</h5>
					<form action="{{ route('main.soon') }}" class="float-right">
						<input type="email" placeholder="Your Email">
						<button class="theme-solid-button theme-button home-cta-button">Submit</button>
					</form>
				</div> 
			</div>

			<!-- 
			=============================================
				JOIN / PARTICIPATE
			============================================== 
			-->

			<section class="join-section">
				<div class="container">
					
					<!-- LEFT CONTENT -->
					<div class="content">
						<h5 class="section-subtitle">Be Part of</h5>
						<h2 class="section-title">Scholars<span>.</span>Academy</h2>

						<p class="section-text">
							Whether you are a learner, educator, institution, academic leader, expert, or future-focused partner,
							Scholars.Academy invites you to become part of a platform that values discovery, direction, credibility, and growth.
						</p>

						<div class="cta-group">
							<a href="{{ route('main.soon') }}" class="cta gold">
								<i class="fa fa-user"></i>
								Register Your Interest
							</a>

							<a href="{{ route('main.soon') }}" class="cta gold">
								<i class="fa fa-handshake"></i>
								Partner With Us
							</a>

							<a href="{{ route('main.soon') }}" class="cta gold">
								<i class="fa fa-university"></i>
								Join as an Institution
							</a>

							<a href="{{ route('main.soon') }}" class="cta gold">
								<i class="fa fa-user-tie"></i>
								Connect as an Expert
							</a>
						</div>

						<div class="microcopy">
							<span><i class="fas fa-star"></i></span>
							Not just a platform. <strong>A movement towards better-fit futures.</strong>
						</div>
					</div>

					<!-- RIGHT IMAGE -->
					<div class="image">
						<img src="{{ asset('assets/images/home/join-participet.png')}}" alt="Scholars Academy">
					</div>

				</div>
			</section>

			<!-- 
			=============================================
				TRUST ANCHORS
			============================================== 
			-->

			<section class="trust-section">
				<div class="container">					
					<h2 class="section-title">Built on Trust, Not Noise</h2>

					<div class="trust-content">
					
					<!-- Left Content -->
					<div class="trust-left">
						<p class="trust-text">
							Every important educational decision deserves a stronger foundation. 
							That is why <strong>Scholars.Academy</strong> is designed around visible trust anchors, 
							domain expertise, and action-oriented guidance. This reflects the portal 
							blueprint’s emphasis on visible methodology, standards, and next-step utility.
						</p>

						<a href="{{ route('main.soon') }}" class="cta-btn">
							See How It Works →
						</a>

						<p class="microcopy">
							<i class="fas fa-lock"></i> Trust should never be hidden.
						</p>
					</div>

					<!-- Right Cards -->
					<div class="trust-cards">

						<div class="card">
							<div class="icon"><i class="fas fa-user-friends"></i></div>
							<h4>Expert Councils</h4>
							<p>Decisions shaped by educators, researchers, and industry leaders.</p>
						</div>

						<div class="card">
							<div class="icon"><i class="fas fa-file-alt"></i></div>
							<h4>Methodology</h4>
							<p>Clear, research-backed processes that ensure relevance and accuracy.</p>
						</div>

						<div class="card">
							<div class="icon"><i class="fas fa-shield-alt"></i></div>
							<h4>Editorial Standards</h4>
							<p>Rigorous review, fact-checking, and quality controls in every step.</p>
						</div>

						<div class="card">
							<div class="icon"><i class="fas fa-university"></i></div>
							<h4>Partner Institutions</h4>
							<p>Collaborations with trusted universities and organizations.</p>
						</div>

						<div class="card">
							<div class="icon"><i class="fas fa-map-pin"></i></div>
							<h4>Transparent Pathways</h4>
							<p>Clear guidance on options, requirements, and next steps.</p>
						</div>

					</div>

					</div>
				</div>
			</section>

			<!-- 
			=============================================
				FINAL CTA BAND
			============================================== 
			-->

			<section class="hero">
				<div class="container">
					
					<!-- LEFT CONTENT -->
					<div class="hero-left">
						<h1>
							YOUR FUTURE <br>
							DESERVES <span>MORE</span><br>
							THAN <span>GUESSWORK</span>
						</h1>

						<p class="hero-text">
							Scholars.Academy is where aspiration meets informed possibility.
							Explore the tests. Discover the councils. Step into a future shaped
							by clarity, confidence, and purpose.
						</p>

						<div class="hero-buttons">
							<a href="{{ route('main.soon') }}" class="btn primary">Start Exploring →</a>
							<a href="{{ route('main.soon') }}" class="btn secondary">Contact Us</a>
						</div>

						<p class="micro">
							★ Discover more. Choose better. <span>Go further.</span>
						</p>
					</div>

					<!-- RIGHT IMAGE -->
					<div class="hero-right">
						<img src="{{ asset('assets/images/home/final-sec.png')}}" alt="Future Pathways">
					</div>

				</div>
			</section>
<x-footer>

</x-footer>
