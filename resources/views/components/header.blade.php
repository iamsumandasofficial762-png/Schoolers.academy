<!DOCTYPE html>
<html lang="en">
	
<!-- Mirrored from themazine.com/html/remakri/ by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 08 Apr 2026 09:01:31 GMT -->
<head>
	<meta charset="UTF-8">
	<!-- For IE -->
	<meta http-equiv="X-UA-Compatible" content="IE=edge">

	<!-- For Resposive Device -->
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<title>Scholers Academy - Education, Course, e-Learning and Events HTML Template</title>

	<!-- Favicon -->
	<link rel="icon" type="image/png" sizes="56x56" href="{{ asset('assets/images/fav-icon/icon.png') }}">

	<!-- Main style sheet -->
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
	<!-- responsive style sheet -->
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/responsive.css') }}">
	<!-- Font-awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>

	<!--[if lt IE 9]>
		<script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
		<script src="{{ asset('vendor/html5shiv.js') }}"></script>
		<script src="{{ asset('vendor/respond.js') }}"></script>
	<![endif]-->
</head>

<body>
	<div class="main-page-wrapper">

		<!-- Loading Transition -->
		<div id="loader-wrapper">
			<div id="loader"></div>
		</div>

		<!-- Header -->
		<header class="header-wrapper">
			<div class="top-header bg-one">
				<div class="container">
					<div class="row">
						<div class="col-sm-5 col-xs-12 left-list">
							<!-- Logo -->
							<div class="logo float-left">
								<a href="{{ route('main.index') }}">
									<img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo" style="height: 60px;">
									
								</a>
								<span style="color: #F5D76E;">Discover Your Direction. Shape Your Future.</span>
							</div>
						</div>

						<div class="col-sm-7 col-xs-12 right-list text-right">
							<ul>
								<li><a href="{{ route('main.soon') }}">For Learners </a></li>
								<li style="color: #fff;">|</li>
								<li><a href="{{ route('main.soon') }}">For Parents</a></li>
								<li style="color: #fff;">|</li>
								<li><a href="{{ route('main.soon') }}">For Institutions</a></li>
								<li style="color: #fff;">|</li>
								<li><a href="{{ route('main.soon') }}">Sign In</a></li>
								<li style="color: #fff;">|</li>
								<li><a href="{{ route('main.soon') }}">Contact</a></li>
								<!-- <li>
									<ul class="social-icon">
										<li><a href="{{ route('main.soon') }}" class="tran3s"><i class="fab fa-facebook-f"></i></a></li>
										<li><a href="{{ route('main.soon') }}" class="tran3s"><i class="fab fa-twitter"></i></a></li>
										<li><a href="{{ route('main.soon') }}" class="tran3s"><i class="fab fa-skype"></i></a></li>
										<li><a href="{{ route('main.soon') }}" class="tran3s"><i class="fab fa-pinterest"></i></a></li>
										<li><a href="{{ route('main.soon') }}" class="tran3s"><i class="fab fa-google-plus"></i></a></li>
									</ul>
								</li> -->
							</ul>
						</div>
					</div>
				</div>
			</div>

			<div class="theme-menu-wrapper">
				<div class="container-fluid">
					<div class="main-content-wrapper clearfix">

						

						<!-- Menu -->
						<nav class="theme-main-menu navbar float-right" id="mega-menu-wrapper">
							<div class="navbar-header">
								<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse-1">
									<span class="sr-only">Toggle navigation</span>
									<span class="icon-bar"></span>
									<span class="icon-bar"></span>
									<span class="icon-bar"></span>
								</button>
							</div>

							<div class="collapse navbar-collapse" id="navbar-collapse-1">
								<ul class="nav">
									<li class="dropdown-holder {{ request()->routeIs('main.index') ? 'active' : '' }}">
										<a href="{{ route('main.index') }}">Home</a>
									</li>

									<li class="dropdown-holder {{ request()->routeIs('main.discover') ? 'active' : '' }}">
										<a href="{{ route('main.discover') }}">Discover</a>
										<ul class="sub-menu">
											<li><a href="{{ route('main.soon') }}">Schools</a></li>
											<li><a href="{{ route('main.soon') }}">Universities</a></li>
											<li><a href="{{ route('main.soon') }}">Programs</a></li>
											<li><a href="{{ route('main.soon') }}">Compare</a></li>
											<li><a href="{{ route('main.soon') }}">City Pages</a></li>
											<li><a href="{{ route('main.soon') }}">Future Domains</a></li>
										</ul>
									</li>

									<li class="dropdown-holder {{ request()->routeIs('main.news') ? 'active' : '' }}">
										<a href="{{ route('main.news') }}">News</a>
										<ul class="sub-menu">
											<li><a href="{{ route('main.soon') }}">K12 News</a></li>
											<li><a href="{{ route('main.soon') }}">University News</a></li>
											<li><a href="{{ route('main.soon') }}">Policy News</a></li>
											<li><a href="{{ route('main.soon') }}">International Education</a></li>
											<!-- <li class="dropdown-holder">
												<a href="shop.html">Shop</a>
												<ul class="second-sub-menu">
													<li><a href="shop-single.html">Shop Details</a></li>
												</ul>
											</li> -->
										</ul>
									</li>

									<li class="dropdown-holder {{ request()->routeIs('main.views') ? 'active' : '' }}">
										<a href="{{ route('main.views') }}">Views</a>
										<ul class="sub-menu">
											<li><a href="{{ route('main.soon') }}">Expert Opinions</a></li>
											<li><a href="{{ route('main.soon') }}">Columns</a></li>
											<li><a href="{{ route('main.soon') }}">Letters</a></li>
											<li><a href="{{ route('main.soon') }}">Debates</a></li>
										</ul>
									</li>

									<li class="dropdown-holder {{ request()->routeIs('main.interviews') ? 'active' : '' }}">
										<a href="{{ route('main.interviews') }}">Interviews</a>
										<ul class="sub-menu">
											<li><a href="{{ route('main.soon') }}">Leaders</a></li>
											<li><a href="{{ route('main.soon') }}">Founders</a></li>
											<li><a href="{{ route('main.soon') }}">Innovators</a></li>
											<li><a href="{{ route('main.soon') }}">Policymakers</a></li>
										</ul>
									</li>

									<li class="dropdown-holder {{ request()->routeIs('main.reviews') ? 'active' : '' }}">
										<a href="{{ route('main.reviews') }}">Reviews</a>
										<ul class="sub-menu">
											<li><a href="{{ route('main.soon') }}">School Reviews</a></li>
											<li><a href="{{ route('main.soon') }}">University Reviews</a></li>
											<li><a href="{{ route('main.soon') }}">University Reviews</a></li>
											<li><a href="{{ route('main.soon') }}">Initiative Reviews</a></li>
										</ul>
									</li>

									<li class="dropdown-holder {{ request()->routeIs('main.perviews') ? 'active' : '' }}">
										<a href="{{ route('main.perviews') }}">Perviews</a>
										<ul class="sub-menu">
											<li><a href="{{ route('main.soon') }}">Policy Explainers</a></li>
											<li><a href="{{ route('main.soon') }}">Reform Scans</a></li>
											<li><a href="{{ route('main.soon') }}">Future Education Interpretations</a></li>
										</ul>
									</li>

									<li class="dropdown-holder {{ request()->routeIs('main.tests') ? 'active' : '' }}">
										<a href="{{ route('main.tests') }}">Tests</a>
										<ul class="sub-menu">
											<li><a href="{{ route('main.soon') }}">Beginners’ Test</a></li>
											<li><a href="{{ route('main.soon') }}">SoSTET</a></li>
											<li><a href="{{ route('main.soon') }}">GESET</a></li>
											<li><a href="{{ route('main.soon') }}">ITET / ITEC</a></li>
											<li><a href="{{ route('main.soon') }}">FCET</a></li>
											<li><a href="{{ route('main.soon') }}">MDET</a></li>
											<li><a href="{{ route('main.soon') }}">BMET</a></li>
										</ul>
									</li>
									<li class="dropdown-holder {{ request()->routeIs('main.events') ? 'active' : '' }}">
										<a href="{{ route('main.events') }}">Events</a>
										<ul class="sub-menu">
											<li><a href="{{ route('main.soon') }}">ALEM</a></li>
											<li><a href="{{ route('main.soon') }}">Awards</a></li>
											<li><a href="{{ route('main.soon') }}">Talent Contests</a></li>
											<li><a href="{{ route('main.soon') }}">Hackathons</a></li>
											<li><a href="{{ route('main.soon') }}">University Meets</a></li>
											<li><a href="{{ route('main.soon') }}">APR</a></li>
											<li><a href="{{ route('main.soon') }}">AsenTalks</a></li>
										</ul>
									</li>
									<li class="dropdown-holder {{ request()->routeIs('main.councils') ? 'active' : '' }}">
										<a href="{{ route('main.councils') }}">Councils</a>
										<ul class="sub-menu">
											<li><a href="{{ route('main.soon') }}">GESEC Worldwide</a></li>
											<li><a href="{{ route('main.soon') }}">ITEC Worldwide</a></li>
											<li><a href="{{ route('main.soon') }}">SoSTEC Worldwide</a></li>
											<li><a href="{{ route('main.soon') }}">FCEC Worldwide</a></li>
											<li><a href="{{ route('main.soon') }}">MDEC Worldwide</a></li>
											<li><a href="{{ route('main.soon') }}">BMEC Worldwide</a></li>
										</ul>
									</li>
									<li class="dropdown-holder {{ request()->routeIs('main.services') ? 'active' : '' }}">
										<a href="{{ route('main.services') }}">Services</a>
										<ul class="sub-menu">
											<li><a href="{{ route('main.soon') }}">BYDB</a></li>
											<li><a href="{{ route('main.soon') }}">Premium Listings</a></li>
											<li><a href="{{ route('main.soon') }}">Institutional Intelligence</a></li>
											<li><a href="{{ route('main.soon') }}">Reports</a></li>
											<li><a href="{{ route('main.soon') }}">Publications</a></li>
										</ul>
									</li>
									<li class="dropdown-holder {{ request()->routeIs('main.about') ? 'active' : '' }}">
										<a href="{{ route('main.about') }}">About</a>
										<ul class="sub-menu">
											<li><a href="{{ route('main.soon') }}">Mission</a></li>
											<li><a href="{{ route('main.soon') }}">Methodology</a></li>
											<li><a href="{{ route('main.soon') }}">Editorial Policy</a></li>
											<li><a href="{{ route('main.soon') }}">Partnerships</a></li>
											<li><a href="{{ route('main.soon') }}">Contact</a></li>
										</ul>
									</li>
									<li class="dropdown-holder">
										<a href="">Account</a>
										<ul class="sub-menu">
											<li><a href="{{ route('main.soon') }}">Saved Institutions</a></li>
											<li><a href="{{ route('main.soon') }}">Test Registrations</a></li>
											<li><a href="{{ route('main.soon') }}">Event Tickets</a></li>
											<li><a href="{{ route('main.soon') }}">Newsletter Preferences</a></li>
										</ul>
									</li>

									<!-- <li><a href="contact.html">Contact</a></li>
									<li class="join-us">
										<a href="{{ route('main.soon') }}" class="theme-solid-button">Join Now</a>
									</li> -->
								</ul>
							</div>
						</nav>

					</div>
				</div>
			</div>
		</header>
