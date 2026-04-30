<x-header>

</x-header>
<x-path-bar title="coming soon" route="main.soon">
	</x-path-bar>
<section class="coming-soon-page">
    <div class="coming-soon-overlay">
        <div class="container">
            <div class="coming-soon-content text-center">
                <span class="coming-soon-label">Launching Soon</span>
                <h1>Something New Is On The Way</h1>
                <p>
                    We are preparing a fresh learning experience with smarter resources, clearer guidance,
                    and a better way to explore courses, updates, and student support.
                </p>

                <div class="coming-soon-actions">
                    <a href="/" class="theme-solid-button">Back To Home</a>
                    <a href="#notify-form" class="theme-line-button">Notify Me</a>
                </div>

                <div class="coming-soon-grid">
                    <div class="coming-soon-card">
                        <h5>New Courses</h5>
                        <p>Updated programs and learning paths designed for modern students.</p>
                    </div>
                    <div class="coming-soon-card">
                        <h5>Better Support</h5>
                        <p>Cleaner access to guidance, updates, and essential academic information.</p>
                    </div>
                    <div class="coming-soon-card">
                        <h5>Fresh Experience</h5>
                        <p>A simpler and more focused platform built for learners, parents, and institutions.</p>
                    </div>
                </div>

                <form id="notify-form" class="coming-soon-form" action="#" method="post">
                    <input type="email" name="email" placeholder="Enter your email for updates">
                    <button type="submit" class="theme-solid-button">Get Notified</button>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
    .coming-soon-page {
        background: linear-gradient(rgba(13, 12, 36, 0.82), rgba(13, 12, 36, 0.92)),
            url('{{ asset('assets/images/home/slide-1.jpg') }}') center center / cover no-repeat;
        min-height: 100vh;
        margin-bottom: 0;
    }

    .coming-soon-overlay {
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 120px 0 100px;
    }

    .coming-soon-content {
        max-width: 920px;
        margin: 0 auto;
        color: #fff;
    }

    .coming-soon-label {
        display: inline-block;
        margin-bottom: 24px;
        padding: 10px 18px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 999px;
        letter-spacing: 1.6px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        background: rgba(255, 255, 255, 0.08);
    }

    .coming-soon-content h1 {
        color: #fff;
        font-size: 58px;
        line-height: 1.15;
        margin-bottom: 22px;
        text-transform: none;
    }

    .coming-soon-content p {
        max-width: 720px;
        margin: 0 auto;
        font-size: 20px;
        line-height: 1.9;
        color: rgba(255, 255, 255, 0.82);
    }

    .coming-soon-actions {
        margin: 40px 0 55px;
    }

    .coming-soon-actions a {
        margin: 10px 10px 0;
    }

    .coming-soon-grid {
        display: flex;
        gap: 24px;
        justify-content: center;
        margin-bottom: 45px;
        flex-wrap: wrap;
    }

    .coming-soon-card {
        width: 290px;
        padding: 28px 24px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(6px);
    }

    .coming-soon-card h5 {
        color: #fff;
        margin-bottom: 12px;
        font-size: 22px;
    }

    .coming-soon-card p {
        font-size: 16px;
        line-height: 1.8;
    }

    .coming-soon-form {
        display: flex;
        gap: 14px;
        max-width: 640px;
        margin: 0 auto;
        padding: 10px;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .coming-soon-form input {
        flex: 1;
        height: 56px;
        border: none;
        border-radius: 12px;
        padding: 0 20px;
        color: #151515;
        background: #fff;
    }

    .coming-soon-form button {
        border: none;
    }

    @media (max-width: 991px) {
        .coming-soon-content h1 {
            font-size: 44px;
        }

        .coming-soon-content p {
            font-size: 18px;
        }
    }

    @media (max-width: 767px) {
        .coming-soon-overlay {
            padding: 100px 0 80px;
        }

        .coming-soon-content h1 {
            font-size: 34px;
        }

        .coming-soon-content p {
            font-size: 16px;
            line-height: 1.8;
        }

        .coming-soon-form {
            flex-direction: column;
        }

        .coming-soon-form button,
        .coming-soon-form input {
            width: 100%;
        }
    }
</style>

<x-footer>

</x-footer>
